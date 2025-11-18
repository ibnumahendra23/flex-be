<?php

namespace App\Http\Controllers\Integration;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Integration\WebhookLogResource;
use App\Models\WebhookLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebhookLogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $company = auth()->user()->mainCompany();
        $perPage = $request->input('per_page', 10);

        $query = WebhookLog::where('company_id', $company->id)->with('webhook');

        if ($webhookId = $request->input('webhook_id')) {
            $query->where('webhook_id', $webhookId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $logs = $query->orderByDesc('created_at')->paginate($perPage);

        return ResponseHelper::success(
            paginate_with_resource(WebhookLogResource::class, $logs),
            'Webhook logs retrieved.'
        );
    }
}
