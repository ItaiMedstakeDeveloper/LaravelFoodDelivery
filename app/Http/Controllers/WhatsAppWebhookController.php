<?php

namespace App\Http\Controllers;

use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class WhatsAppWebhookController extends Controller
{
    protected $whatsAppService;

    public function __construct(WhatsAppService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    /**
     * Optional GET verify (e.g. manual health check with ?token=)
     */
    public function verify(Request $request)
    {
        $token = $request->query('hub_verify_token') ?? $request->query('token');
        $challenge = $request->query('hub_challenge', 'ok');

        if ($token && $this->whatsAppService->verifyWebhookToken($token)) {
            return response($challenge, 200);
        }

        return response('Forbidden', 403);
    }

    /**
     * Supports WATI + WaAPI webhooks.
     */
    public function handle(Request $request)
    {
        $input = $request->all();

        if (!$this->isValidWebhook($input)) {
            return response()->json(['status' => 'ignored'], 200);
        }

        try {
            $this->whatsAppService->handleWebhook($input);

            return response()->json(['status' => 'ok'], 200);
        } catch (\Exception $e) {
            \Log::error('WhatsApp Webhook Error: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['status' => 'error'], 500);
        }
    }

    private function isValidWebhook(array $data): bool
    {
        $isWaApi = isset($data['event'], $data['instanceId']);
        $isWati = isset($data['eventType']) || isset($data['waId']) || isset($data['buttonReply']) || isset($data['interactiveButtonReply']);
        $isTwilio = isset($data['MessageSid']) || isset($data['SmsSid']) || isset($data['SmsMessageSid']);

        return $isWaApi || $isWati || $isTwilio;
    }
}

