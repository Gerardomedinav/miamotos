<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AgentQueryLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class YCloudWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $secret = (string) config('services.ycloud.webhook_secret', '');
        if ($secret !== '') {
            $provided = (string) ($request->header('X-Webhook-Token') ?: $request->header('X-YCloud-Signature', ''));
            if ($provided === '' || ! hash_equals($secret, $provided)) {
                return response()->json(['message' => 'Invalid webhook signature.'], 401);
            }
        }

        $payload = $request->all();
        $messageText = (string) data_get($payload, 'whatsappInboundMessage.text.body', data_get($payload, 'text', ''));
        $fromPhone = (string) data_get($payload, 'whatsappInboundMessage.from', data_get($payload, 'from', ''));

        Log::info('YCloud webhook received', [
            'type' => data_get($payload, 'type', 'unknown'),
            'from' => $fromPhone,
        ]);

        if ($messageText !== '') {
            AgentQueryLog::create([
                'query' => mb_substr(trim($messageText), 0, 160),
                'results_count' => 0,
                'out_of_stock_hit' => false,
                'source' => 'ycloud_webhook',
                'customer_phone' => $fromPhone !== '' ? mb_substr($fromPhone, 0, 40) : null,
                'payload' => [
                    'event_type' => data_get($payload, 'type', 'inbound'),
                ],
            ]);
        }

        return response()->json(['status' => 'accepted'], 200);
    }
}
