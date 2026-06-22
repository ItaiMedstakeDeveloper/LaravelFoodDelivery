<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Driver;
use Twilio\Rest\Client as TwilioClient;

class WhatsAppService
{
    protected $provider;
    protected $watiToken;
    protected $watiEndpoint;
    protected $apiToken;
    protected $instanceId;
    protected $apiBaseUrl;
    protected $webhookVerifyToken;
    protected $enabled;
    protected $defaultCountryCode;

    // Twilio credentials
    protected $twilioSid;
    protected $twilioAuthToken;
    protected $twilioWhatsAppFrom;

    public function __construct()
    {
        $this->provider = strtolower((string) config('whatsapp.provider', 'twilio'));
        $this->enabled = (bool) config('whatsapp.enabled');
        $this->watiToken = config('whatsapp.wati_token');
        $this->watiEndpoint = rtrim((string) config('whatsapp.wati_endpoint', ''), '/');
        $this->apiToken = config('whatsapp.api_token');
        $this->instanceId = config('whatsapp.instance_id');
        $this->apiBaseUrl = rtrim(config('whatsapp.api_base_url', 'https://waapi.app/api/v1'), '/');
        $this->webhookVerifyToken = config('whatsapp.webhook_verify_token');
        $this->defaultCountryCode = config('whatsapp.default_country_code', '263');

        // Twilio
        $this->twilioSid = config('whatsapp.twilio_sid');
        $this->twilioAuthToken = config('whatsapp.twilio_auth_token');
        $this->twilioWhatsAppFrom = config('whatsapp.twilio_whatsapp_from');
    }

    /**
     * Use WHATSAPP_INSTANCE_ID from .env, or auto-pick the only WaAPI instance.
     */
    private function resolveInstanceId(): ?string
    {
        if (!empty($this->instanceId)) {
            return null;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiToken,
                'Accept' => 'application/json',
            ])->get("{$this->apiBaseUrl}/instances");

            if (!$response->successful()) {
                return 'WaAPI instance ID missing. Set WHATSAPP_INSTANCE_ID in .env (run: php artisan whatsapp:instances)';
            }

            $instances = $response->json('instances') ?? $response->json('data.instances') ?? [];

            if (count($instances) === 1) {
                $this->instanceId = (string) ($instances[0]['id'] ?? '');
                if ($this->instanceId !== '') {
                    Log::info('WaAPI: using auto-detected instance ID ' . $this->instanceId);
                    return null;
                }
            }

            if (count($instances) > 1) {
                $ids = collect($instances)->pluck('id')->filter()->implode(', ');
                return "Multiple WaAPI instances ({$ids}). Set WHATSAPP_INSTANCE_ID in .env — run: php artisan whatsapp:instances";
            }

            return 'No WaAPI instances found. Create one at https://waapi.app/ then set WHATSAPP_INSTANCE_ID in .env';
        } catch (\Exception $e) {
            Log::error('WaAPI instance lookup failed: ' . $e->getMessage());
            return 'WaAPI instance ID missing. Set WHATSAPP_INSTANCE_ID in .env (run: php artisan whatsapp:instances)';
        }
    }

    /**
     * Send order assignment request to driver via WhatsApp
     */
    public function sendOrderAssignmentRequest(Order $order, Driver $driver)
    {
        if (!$this->enabled) {
            return ['success' => false, 'message' => 'WhatsApp is disabled. Set WHATSAPP_ENABLED=true in .env'];
        }

        $driverPhoneNumber = $driver->phone_number ?? $driver->phone;

        if (!$driverPhoneNumber) {
            return ['success' => false, 'message' => 'Driver phone number not found in database'];
        }

        $normalizedStored = $this->normalizeForStorage($driverPhoneNumber);
        if ($normalizedStored !== $driverPhoneNumber) {
            $driver->phone_number = $normalizedStored;
            try {
                $driver->save();
            } catch (\Exception $e) {
                Log::warning('Failed to update driver phone format: ' . $e->getMessage());
            }
        }

        // --- Twilio provider ---
        if ($this->provider === 'twilio') {
            return $this->sendTwilioAssignment($normalizedStored, $order, $driver);
        }

        // --- WATI provider ---
        if ($this->provider === 'wati') {
            return $this->sendWatiInteractiveAssignment($normalizedStored, $order, $driver);
        }

        // --- WaAPI provider ---
        if (empty($this->apiToken)) {
            return ['success' => false, 'message' => 'WhatsApp API token missing. Set WHATSAPP_API_TOKEN in .env'];
        }

        $instanceError = $this->resolveInstanceId();
        if ($instanceError !== null) {
            return ['success' => false, 'message' => $instanceError];
        }

        $chatId = $this->formatChatId($normalizedStored);
        $message = $this->buildOrderMessage($order);

        return $this->sendWaApiTextMessage($chatId, $message, $order->id, $driver->id);
    }

    // =========================================================================
    // TWILIO PROVIDER
    // =========================================================================

    /**
     * Send order assignment to driver via Twilio WhatsApp
     */
    private function sendTwilioAssignment($driverPhoneNumber, Order $order, Driver $driver)
    {
        if (empty($this->twilioSid) || empty($this->twilioAuthToken)) {
            return ['success' => false, 'message' => 'Twilio credentials missing. Set TWILIO_SID and TWILIO_AUTH_TOKEN in .env'];
        }

        if (empty($this->twilioWhatsAppFrom)) {
            return ['success' => false, 'message' => 'Twilio WhatsApp sender number missing. Set TWILIO_WHATSAPP_FROM in .env'];
        }

        $waNumber = $this->formatPhoneNumber($driverPhoneNumber);
        $message = $this->buildDetailedOrderMessage($order);

        /*
        $waNumber = ltrim($waNumber, '+');
$waNumber = preg_replace('/\D+/', '', $waNumber);

$fromNumber = $this->twilioWhatsAppFrom; // whatsapp:+14155238886
$toNumber = "whatsapp:+{$waNumber}";

$twilioMessage = $twilio->messages->create(
    $toNumber,
    [
        'from' => $fromNumber,
        'body' => $message,
    ]
);
        */


        try {
            $twilio = new TwilioClient($this->twilioSid, $this->twilioAuthToken);

            $fromNumber = 'whatsapp:+' . ltrim($this->twilioWhatsAppFrom, '+');
            $toNumber = 'whatsapp:+' . $waNumber;

            $twilioMessage = $twilio->messages->create(
                $toNumber,
                [
                    'from' => $fromNumber,
                    'body' => $message,
                ]
            );

            $messageId = $twilioMessage->sid ?? null;

            $this->storePendingAssignment($order->id, $driver->id, $messageId);

            Log::info("Twilio WhatsApp sent to {$toNumber} for order #{$order->id}", [
                'messageSid' => $messageId,
            ]);

            return ['success' => true, 'message' => 'WhatsApp message sent via Twilio'];

        } catch (\Exception $e) {
            Log::error('Twilio WhatsApp Error: ' . $e->getMessage(), [
                'driver_phone' => $waNumber,
                'order_id' => $order->id,
            ]);
            return ['success' => false, 'message' => 'Error sending Twilio WhatsApp: ' . $e->getMessage()];
        }
    }

    /**
     * Send a simple text message via Twilio WhatsApp
     */
    private function sendTwilioSimpleMessage($phoneNumber, $message): void
    {
        try {
            $twilio = new TwilioClient($this->twilioSid, $this->twilioAuthToken);

            $fromNumber = 'whatsapp:+' . ltrim($this->twilioWhatsAppFrom, '+');
            $toNumber = 'whatsapp:+' . $this->formatPhoneNumber($phoneNumber);

            $twilio->messages->create($toNumber, [
                'from' => $fromNumber,
                'body' => $message,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Failed to send Twilio message: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // WATI PROVIDER
    // =========================================================================

    private function sendWatiInteractiveAssignment($driverPhoneNumber, Order $order, Driver $driver)
    {
        if (empty($this->watiToken)) {
            return ['success' => false, 'message' => 'WATI token missing. Set WATI_TOKEN in .env'];
        }

        if (empty($this->watiEndpoint)) {
            return ['success' => false, 'message' => 'WATI endpoint missing. Set WATI_ENDPOINT in .env'];
        }

        $waNumber = $this->formatPhoneNumber($driverPhoneNumber);
        $messageBody = $this->buildDetailedOrderMessage($order);

        try {
            $url = "{$this->watiEndpoint}/sendInteractiveButtonsMessage";

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->watiToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($url . '?whatsappNumber=' . $waNumber, [
                'header' => [
                    'type' => 'Text',
                    'text' => 'New Order Assignment',
                ],
                'body' => $messageBody,
                'footer' => 'Tap ACCEPT or REJECT.',
                'buttons' => [
                    ['text' => 'ACCEPT'],
                    ['text' => 'REJECT'],
                ],
            ]);

            if ($response->successful() || $response->status() === 201) {
                $body = $response->json() ?? [];
                $messageId = $body['id']
                    ?? $body['messageId']
                    ?? $body['id']
                    ?? null;

                $this->storePendingAssignment($order->id, $driver->id, is_string($messageId) ? $messageId : null);

                return ['success' => true, 'message' => 'WhatsApp message sent'];
            }

            $error = $response->json() ?? $response->body();
            Log::error('WATI send failed', [
                'status' => $response->status(),
                'whatsappNumber' => $waNumber,
                'response' => $error,
            ]);

            return [
                'success' => false,
                'message' => 'Failed to send WhatsApp message (HTTP ' . $response->status() . ')',
                'error' => $error,
            ];
        } catch (\Exception $e) {
            Log::error('WhatsApp Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Error sending message: ' . $e->getMessage()];
        }
    }

    // =========================================================================
    // WAAPI PROVIDER
    // =========================================================================

    /**
     * Send text via WaAPI — POST /instances/{id}/client/action/send-message
     * @see https://waapi.readme.io/reference/send-text-message-to-chat
     */
    private function sendWaApiTextMessage($chatId, $message, $orderId, $driverId)
    {
        $instanceError = $this->resolveInstanceId();
        if ($instanceError !== null) {
            return ['success' => false, 'message' => $instanceError];
        }

        try {
            $messageBody = $message . "\n\n";
            $messageBody .= "Reply with:\n";
            $messageBody .= "• ACCEPT to accept this order\n";
            $messageBody .= "• DENY to decline this order";

            $url = "{$this->apiBaseUrl}/instances/{$this->instanceId}/client/action/send-message";

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post($url, [
                'chatId' => $chatId,
                'message' => $messageBody,
            ]);

            if ($response->successful() || $response->status() === 201) {
                $body = $response->json() ?? [];
                $messageId = $body['data']['id']['_serialized']
                    ?? $body['data']['id']
                    ?? $body['id']
                    ?? null;

                $this->storePendingAssignment($orderId, $driverId, is_string($messageId) ? $messageId : null);

                return ['success' => true, 'message' => 'WhatsApp message sent'];
            }

            $error = $response->json() ?? $response->body();
            Log::error('WaAPI send failed', [
                'status' => $response->status(),
                'chatId' => $chatId,
                'response' => $error,
            ]);

            return [
                'success' => false,
                'message' => 'Failed to send WhatsApp message (HTTP ' . $response->status() . ')',
                'error' => $error,
            ];
        } catch (\Exception $e) {
            Log::error('WhatsApp Error: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Error sending message: ' . $e->getMessage()];
        }
    }

    private function sendWaApiSimpleMessage($chatId, $message): void
    {
        $instanceError = $this->resolveInstanceId();
        if ($instanceError !== null) {
            return;
        }

        try {
            Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiToken,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post("{$this->apiBaseUrl}/instances/{$this->instanceId}/client/action/send-message", [
                'chatId' => $chatId,
                'message' => $message,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Failed to send WaAPI message: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // MESSAGE BUILDERS
    // =========================================================================

    /**
     * Build a detailed order message with full order info and item details.
     * Used by all providers.
     */
    private function buildDetailedOrderMessage(Order $order)
    {
        $customerName = $order->name ?? ($order->user->name ?? 'N/A');
        $total = $order->total_amount ?? $order->amount ?? 0;
        $currency = config('whatsapp.currency', '$');

        // Load order items with product and restaurant (client) info
        $orderItems = OrderItem::with(['product.client'])
            ->where('order_id', $order->id)
            ->get();

        $message = "🚗 *NEW ORDER ASSIGNMENT*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━\n\n";

        // -- Order Information --
        $message .= "📋 *ORDER INFORMATION*\n";
        $message .= "• *Order ID:* #{$order->id}\n";
        $message .= "• *Invoice:* " . ($order->invoice_no ?? 'N/A') . "\n";
        $message .= "• *Order Date:* " . ($order->order_date ?? 'N/A') . "\n";
        $message .= "• *Payment:* " . ($order->payment_method ?? $order->payment_type ?? 'N/A') . "\n";
        $message .= "• *Status:* " . ucfirst($order->status ?? 'N/A') . "\n\n";

        // -- Customer Information --
        $message .= "👤 *CUSTOMER DETAILS*\n";
        $message .= "• *Name:* {$customerName}\n";
        $message .= "• *Phone:* " . ($order->phone ?? 'N/A') . "\n";
        $message .= "• *Email:* " . ($order->email ?? 'N/A') . "\n";
        $message .= "• *Address:* " . ($order->address ?? 'N/A') . "\n";
        if ($order->street_address) {
            $message .= "• *Street:* {$order->street_address}\n";
        }
        if ($order->area) {
            $message .= "• *Area:* {$order->area}\n";
        }
        if ($order->instructions) {
            $message .= "• *Instructions:* {$order->instructions}\n";
        }
        $message .= "\n";

        // -- Order Items --
        $message .= "🍽️ *ORDER ITEMS*\n";
        $message .= "─────────────────────\n";

        $itemTotal = 0;
        foreach ($orderItems as $index => $item) {
            $num = $index + 1;
            $productName = $item->product->name ?? 'Unknown Item';
            $restaurantName = $item->product->client->name ?? 'Unknown Restaurant';
            $qty = $item->qty;
            $price = $item->price;
            $lineTotal = $price * $qty;
            $itemTotal += $lineTotal;

            $message .= "\n{$num}. *{$productName}*\n";
            $message .= "   Restaurant: {$restaurantName}\n";
            $message .= "   Qty: {$qty} × {$currency}" . number_format($price, 2) . " = {$currency}" . number_format($lineTotal, 2) . "\n";
        }

        $message .= "\n─────────────────────\n";
        $message .= "💰 *TOTAL: {$currency}" . number_format($total, 2) . "*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━━\n\n";

        // -- Accept / Reject --
        $message .= "📱 *Reply with:*\n";
        $message .= "• *ACCEPT* — to accept this delivery\n";
        $message .= "• *REJECT* — to decline this delivery\n";

        return $message;
    }

    /**
     * Legacy simple message builder (kept for backward compatibility)
     */
    private function buildOrderMessage(Order $order)
    {
        return $this->buildDetailedOrderMessage($order);
    }

    // =========================================================================
    // PHONE NUMBER HELPERS
    // =========================================================================

    /**
     * WaAPI chat ID: full international number + @c.us (e.g. 263771255748@c.us)
     */
    private function formatChatId($phoneNumber)
    {
        return $this->formatPhoneNumber($phoneNumber) . '@c.us';
    }

    /**
     * Digits only with country code (no + or leading 0 after code)
     */
    private function formatPhoneNumber($phoneNumber)
    {
        $digits = preg_replace('/[^0-9]/', '', $phoneNumber);

        if (strlen($digits) < 9) {
            return $digits;
        }

        $countryCode = preg_replace('/[^0-9]/', '', $this->defaultCountryCode);

        if (str_starts_with($digits, $countryCode)) {
            $local = substr($digits, strlen($countryCode));
            if (str_starts_with($local, '0')) {
                $local = ltrim($local, '0');
            }
            return $countryCode . $local;
        }

        if (str_starts_with($digits, '0')) {
            $digits = ltrim($digits, '0');
        }

        return $countryCode . $digits;
    }

    private function normalizeForStorage($phone)
    {
        $digits = preg_replace('/[^0-9]/', '', $phone);
        if (empty($digits)) {
            return $phone;
        }

        return '+' . $digits;
    }

    // =========================================================================
    // PENDING ASSIGNMENT STORAGE
    // =========================================================================

    private function storePendingAssignment($orderId, $driverId, $messageId = null)
    {
        $exists = DB::table('driver_order_assignments')
            ->where('order_id', $orderId)
            ->where('driver_id', $driverId)
            ->exists();

        $data = [
            'status' => 'pending',
            'message_id' => $messageId,
            'updated_at' => now(),
        ];

        if ($exists) {
            DB::table('driver_order_assignments')
                ->where('order_id', $orderId)
                ->where('driver_id', $driverId)
                ->update($data);
        } else {
            DB::table('driver_order_assignments')->insert(array_merge($data, [
                'order_id' => $orderId,
                'driver_id' => $driverId,
                'created_at' => now(),
            ]));
        }
    }

    // =========================================================================
    // WEBHOOK HANDLING
    // =========================================================================

    public function handleWebhook($data)
    {
        try {
            $this->processMessageResponse($data);

            return true;
        } catch (\Exception $e) {
            Log::error('Webhook processing error: ' . $e->getMessage());
            return false;
        }
    }

    private function processMessageResponse($data)
    {
        $body = null;
        $phone = null;

        // Twilio webhook payload
        if (!empty($data['MessageSid']) || !empty($data['SmsSid'])) {
            $from = $data['From'] ?? null; // e.g. whatsapp:+263771234567
            if ($from) {
                $phone = preg_replace('/[^0-9]/', '', str_replace('whatsapp:', '', $from));
            }
            $body = $data['Body'] ?? null;
        }

        // WATI webhook payload
        if (!$phone && !empty($data['waId'])) {
            $phone = preg_replace('/[^0-9]/', '', (string) $data['waId']);
            $body = $data['buttonReply']['text']
                ?? $data['interactiveButtonReply']['title']
                ?? $data['text']
                ?? null;
        }

        // WaAPI webhook payload
        if (!$phone || !$body) {
            $messageData = $data['data']['message'] ?? null;
            if ($messageData && !($messageData['fromMe'] ?? false)) {
                $body = $messageData['body'] ?? $messageData['_data']['body'] ?? null;
                $from = $messageData['from'] ?? $messageData['_data']['from'] ?? null;
                if ($from) {
                    $phone = str_replace(['@c.us', '@s.whatsapp.net'], '', $from);
                }
            }
        }

        if (!$phone || !$body) {
            return;
        }

        $upperMessage = strtoupper(trim((string) $body));

        if (strpos($upperMessage, 'ACCEPT') !== false || strpos($upperMessage, 'YES') !== false) {
            $this->handleDriverAcceptFromWebhook($phone);
        } elseif (strpos($upperMessage, 'DENY') !== false || strpos($upperMessage, 'NO') !== false || strpos($upperMessage, 'REJECT') !== false) {
            $this->handleDriverDenyFromWebhook($phone);
        }
    }

    private function handleDriverAcceptFromWebhook($phone)
    {
        $driver = Driver::where('phone_number', 'LIKE', '%' . substr($phone, -9) . '%')
            ->orWhere('phone', 'LIKE', '%' . substr($phone, -9) . '%')
            ->first();

        if (!$driver) {
            Log::warning("No driver found for phone ending in " . substr($phone, -9));
            return;
        }

        $assignment = DB::table('driver_order_assignments')
            ->where('driver_id', $driver->id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$assignment) {
            return;
        }

        $order = Order::find($assignment->order_id);

        if ($order && !$order->driver_id) {
            $order->update([
                'driver_id' => $driver->id,
                'status' => 'active',
            ]);

            DB::table('driver_order_assignments')
                ->where('id', $assignment->id)
                ->update(['status' => 'accepted', 'accepted_at' => now()]);

            $this->sendDriverConfirmation($driver, "✅ Order #{$order->id} confirmed. Please proceed to pickup.");

            Log::info("Order {$order->id} assigned to driver {$driver->id}");
        }
    }

    private function handleDriverDenyFromWebhook($phone)
    {
        $driver = Driver::where('phone_number', 'LIKE', '%' . substr($phone, -9) . '%')
            ->orWhere('phone', 'LIKE', '%' . substr($phone, -9) . '%')
            ->first();

        if (!$driver) {
            return;
        }

        $assignment = DB::table('driver_order_assignments')
            ->where('driver_id', $driver->id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$assignment) {
            return;
        }

        DB::table('driver_order_assignments')
            ->where('id', $assignment->id)
            ->update(['status' => 'denied', 'denied_at' => now()]);

        $order = Order::find($assignment->order_id);

        // Send rejection confirmation to driver
        $this->sendDriverConfirmation($driver, "❌ Order #{$assignment->order_id} rejected. Thank you.");

        if ($order && !$order->driver_id) {
            $nextDriver = $this->getNextAvailableDriver($order->id);
            if ($nextDriver) {
                $this->sendOrderAssignmentRequest($order, $nextDriver);
            }
        }

        Log::info("Order {$assignment->order_id} denied by driver {$driver->id}");
    }

    private function sendDriverConfirmation(Driver $driver, string $message): void
    {
        $phoneNumber = $driver->phone_number ?? $driver->phone;
        if (!$phoneNumber) {
            return;
        }

        try {
            // Twilio provider
            if ($this->provider === 'twilio' && !empty($this->twilioSid) && !empty($this->twilioAuthToken)) {
                $this->sendTwilioSimpleMessage($phoneNumber, $message);
                return;
            }

            // WATI provider
            if ($this->provider === 'wati' && !empty($this->watiToken) && !empty($this->watiEndpoint)) {
                $waNumber = $this->formatPhoneNumber($phoneNumber);
                Http::withHeaders([
                    'Authorization' => 'Bearer ' . $this->watiToken,
                    'Accept' => 'application/json',
                ])->asForm()->post("{$this->watiEndpoint}/sendSessionMessage/{$waNumber}", [
                    'messageText' => $message,
                ]);
                return;
            }

            // WaAPI provider
            if ($this->provider !== 'wati' && $this->provider !== 'twilio') {
                $this->sendWaApiSimpleMessage($this->formatChatId($phoneNumber), $message);
            }
        } catch (\Throwable $e) {
            Log::warning('Failed to send driver confirmation: ' . $e->getMessage());
        }
    }

    private function getNextAvailableDriver($orderId)
    {
        $usedDriverIds = DB::table('driver_order_assignments')
            ->where('order_id', $orderId)
            ->pluck('driver_id')
            ->toArray();

        return Driver::where('status', 'active')
            ->whereNotIn('id', $usedDriverIds)
            ->first();
    }

    public function verifyWebhookToken($token)
    {
        return $token === $this->webhookVerifyToken;
    }
}
