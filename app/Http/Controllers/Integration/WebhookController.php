<?php

namespace App\Http\Controllers\Integration;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Integration\StoreWebhookRequest;
use App\Http\Requests\Integration\UpdateWebhookRequest;
use App\Http\Resources\Integration\WebhookResource;
use App\Models\Webhook;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WebhookController extends Controller
{
    protected function company()
    {
        return auth()->user()->mainCompany();
    }

    public function index(Request $request): JsonResponse
    {
        $company = $this->company();
        $webhooks = Webhook::where('company_id', $company->id)->orderBy('created_at')->get();

        return ResponseHelper::success(
            WebhookResource::collection($webhooks),
            'Webhook list retrieved.'
        );
    }

    public function store(StoreWebhookRequest $request): JsonResponse
    {
        $company = $this->company();
        $payload = $this->preparePayload($request->validated());

        $existing = Webhook::where('company_id', $company->id)
            ->where('event', $payload['event'])
            ->first();

        $secret = $payload['secret_token']
            ?? ($existing?->secret_token)
            ?? Str::random(48);

        $data = array_merge($payload, [
            'company_id' => $company->id,
            'secret_token' => $secret,
            'created_by' => $existing?->created_by ?? auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        if ($existing) {
            $existing->update($data);
            $webhook = $existing;
        } else {
            $webhook = Webhook::create($data);
        }

        return ResponseHelper::success(
            new WebhookResource($webhook->fresh()),
            'Webhook saved.'
        );
    }

    public function update(UpdateWebhookRequest $request, Webhook $webhook): JsonResponse
    {
        $this->authorizeWebhook($webhook);
        $payload = $this->preparePayload($request->validated());

        $webhook->fill($payload);
        $webhook->updated_by = auth()->id();
        $webhook->save();

        return ResponseHelper::success(
            new WebhookResource($webhook->fresh()),
            'Webhook updated.'
        );
    }

    public function destroy(Webhook $webhook): JsonResponse
    {
        $this->authorizeWebhook($webhook);
        $webhook->delete();

        return ResponseHelper::success(null, 'Webhook removed.');
    }

    public function regenerateSecret(Webhook $webhook): JsonResponse
    {
        $this->authorizeWebhook($webhook);
        $webhook->update([
            'secret_token' => Str::random(48),
            'updated_by' => auth()->id(),
        ]);

        return ResponseHelper::success(
            new WebhookResource($webhook->fresh()),
            'Secret regenerated.'
        );
    }

    protected function authorizeWebhook(Webhook $webhook): void
    {
        abort_if($webhook->company_id !== $this->company()->id, 403, 'Webhook not accessible.');
    }

    protected function preparePayload(array $payload): array
    {
        if (isset($payload['allowed_domains'])) {
            $payload['allowed_domains'] = collect($payload['allowed_domains'])
                ->filter()
                ->map(fn ($domain) => $this->sanitizeDomain($domain))
                ->filter()
                ->values()
                ->all();
        }

        return $payload;
    }

    protected function sanitizeDomain(string $domain): string
    {
        $domain = trim(strtolower($domain));
        $domain = preg_replace('#https?://#', '', $domain);
        $domain = rtrim($domain, '/');
        return $domain;
    }
}
