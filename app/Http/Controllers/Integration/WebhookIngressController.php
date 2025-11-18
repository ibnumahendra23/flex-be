<?php

namespace App\Http\Controllers\Integration;

use App\Http\Controllers\Controller;
use App\Http\Requests\Webhook\WordpressLeadWebhookRequest;
use App\Mail\Webhook\LeadWebhookNotification;
use App\Models\Company;
use App\Models\Lead;
use App\Models\LeadAddress;
use App\Models\PipelineCard;
use App\Models\Webhook;
use App\Models\WebhookLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class WebhookIngressController extends Controller
{
    public function handleWordpressLead(WordpressLeadWebhookRequest $request, Company $company): JsonResponse
    {
        $payload = $request->validated();
        $originDomain = $this->extractDomain(
            $request->headers->get('origin') ?? $request->headers->get('referer')
        );

        $webhook = Webhook::where('company_id', $company->id)
            ->where('event', 'wordpress.form_submitted')
            ->first();

        if (!$webhook || !$webhook->is_active) {
            $this->logWebhook($webhook, $company->id, $payload, $originDomain, 'failed', Response::HTTP_FORBIDDEN, 'Webhook inactive or not configured');
            return response()->json([
                'success' => false,
                'message' => 'Webhook inactive or not configured.',
            ], Response::HTTP_FORBIDDEN);
        }

        $secretHeader = $request->header('X-Flexavi-Webhook-Secret');
        if (!$secretHeader || !hash_equals($webhook->secret_token, $secretHeader)) {
            $this->logWebhook($webhook, $company->id, $payload, $originDomain, 'failed', Response::HTTP_UNAUTHORIZED, 'Invalid secret token');
            return response()->json([
                'success' => false,
                'message' => 'Invalid webhook signature.',
            ], Response::HTTP_UNAUTHORIZED);
        }

        if (!$this->isDomainAllowed($webhook, $originDomain)) {
            $this->logWebhook($webhook, $company->id, $payload, $originDomain, 'failed', Response::HTTP_FORBIDDEN, 'Origin not allowed');
            return response()->json([
                'success' => false,
                'message' => 'Origin not allowed.',
            ], Response::HTTP_FORBIDDEN);
        }

        try {
            $lead = $this->createLeadFromPayload($company, $payload);
            $this->notifyCompany($company, $lead, $payload['message'] ?? null);

            $this->logWebhook($webhook, $company->id, $payload, $originDomain, 'success', Response::HTTP_CREATED, 'Lead created');

            return response()->json([
                'success' => true,
                'message' => 'Lead successfully created.',
                'result' => [
                    'lead_id' => $lead->id,
                ],
            ], Response::HTTP_CREATED);
        } catch (\Throwable $th) {
            report($th);
            $this->logWebhook($webhook, $company->id, $payload, $originDomain, 'failed', Response::HTTP_INTERNAL_SERVER_ERROR, $th->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to create lead.',
                'errors' => [$th->getMessage()],
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    protected function createLeadFromPayload(Company $company, array $payload): Lead
    {
        $lead = Lead::where('email', $payload['email'])->orWhere('phone', $payload['phone'])->first();
        if ($lead) {
            return $lead;
        }

        return DB::transaction(function () use ($company, $payload) {
            $lead = Lead::create([
                'company_id' => $company->id,
                'name' => $payload['name'],
                'email' => $payload['email'],
                'phone' => $payload['phone'] ?? null,
                'status' => 'new_lead',
                'source' => 'wordpress.webhook',
            ]);

            if (!empty($payload['address'])) {
                LeadAddress::create([
                    'lead_id' => $lead->id,
                    'street' => $payload['address']['street'] ?? '',
                    'postal_code' => $payload['address']['postal_code'] ?? '',
                    'house_number' => $payload['address']['house_number'] ?? '',
                    'house_number_addition' => $payload['address']['house_number_addition'] ?? null,
                    'city' => $payload['address']['city'] ?? '',
                    'province' => $payload['address']['province'] ?? null,
                ]);
            }

            $card = PipelineCard::where('company_id', $company->id)
                ->where('category', 'new_lead')
                ->first();

            if ($card) {
                $lead->pipelines()->create([
                    'company_id' => $company->id,
                    'pipeline_card_id' => $card->id,
                ]);
            }

            return $lead->fresh(['address']);
        });
    }

    protected function notifyCompany(Company $company, Lead $lead, ?string $message): void
    {
        $recipient = $company->email;
        if (!$recipient) {
            $owner = $company->users()->wherePivot('is_owner', true)->first();
            $recipient = $owner?->email;
        }

        if ($recipient) {
            Mail::to($recipient)->queue(new LeadWebhookNotification($company, $lead, $message));
        }
    }

    protected function logWebhook(?Webhook $webhook, string $companyId, array $payload, ?string $origin, string $status, int $code, ?string $message): void
    {
        WebhookLog::create([
            'webhook_id' => $webhook?->id,
            'company_id' => $companyId,
            'event' => $webhook?->event ?? 'wordpress.form_submitted',
            'origin_domain' => $origin,
            'status' => $status,
            'http_code' => $code,
            'request_payload' => $payload,
            'response_body' => $status === 'success' ? $message : null,
            'error_message' => $status === 'failed' ? $message : null,
        ]);

        if ($webhook && $status === 'success') {
            $webhook->update(['last_triggered_at' => now()]);
        }
    }

    protected function isDomainAllowed(Webhook $webhook, ?string $originDomain): bool
    {
        $allowed = $webhook->allowed_domains ?? [];
        if (empty($allowed)) {
            return true;
        }

        if (!$originDomain) {
            return false;
        }

        $originDomain = $this->sanitizeDomain($originDomain);

        return collect($allowed)->map(fn($domain) => $this->sanitizeDomain($domain))
            ->contains(fn($domain) => Str::is($domain, $originDomain));
    }

    protected function extractDomain(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        $host = parse_url($url, PHP_URL_HOST);
        if (!$host && str_contains($url, '/')) {
            $segments = explode('/', $url);
            $host = $segments[0];
        }

        return $host ?: $url;
    }

    protected function sanitizeDomain(string $domain): string
    {
        $domain = strtolower(trim($domain));
        $domain = preg_replace('#https?://#', '', $domain);
        return rtrim($domain, '/');
    }
}
