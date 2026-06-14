<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * FonteeService — WhatsApp notification via Fonnte API
 *
 * Docs: https://fonnte.com/api
 * Dummy key in dev, replace FONTEE_API_KEY in .env when registered.
 */
class FonteeService
{
    protected string $apiKey;
    protected string $senderNumber;
    protected string $baseUrl;
    protected bool   $enabled;

    public function __construct()
    {
        $this->apiKey        = config('services.fontee.api_key', '');
        $this->senderNumber  = config('services.fontee.sender_number', '');
        $this->baseUrl       = config('services.fontee.base_url', 'https://api.fonnte.com');
        $this->enabled       = !empty($this->apiKey) && $this->apiKey !== 'dummy_fontee_api_key_replace_when_registered';
    }

    // ─── Core Send ────────────────────────────────────────────────

    /**
     * Send a WhatsApp message to a given phone number.
     *
     * @param  string  $to      Destination number (e.g. 6281234567890)
     * @param  string  $message Message text (supports basic markdown)
     * @return array{success: bool, message: string, raw?: array}
     */
    public function send(string $to, string $message): array
    {
        if (!$this->enabled) {
            Log::info('[Fontee DUMMY] WA message would be sent', [
                'to'      => $to,
                'message' => $message,
            ]);
            return ['success' => true, 'message' => 'Dummy mode — WA not sent (Fontee key not configured)'];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->apiKey,
            ])->post("{$this->baseUrl}/send", [
                'target'  => $to,
                'message' => $message,
                'delay'   => '2',
                'countryCode' => '62',
            ]);

            $body = $response->json();

            if ($response->ok() && ($body['status'] ?? false)) {
                return ['success' => true, 'message' => 'WA message sent', 'raw' => $body];
            }

            Log::error('[Fontee] Send failed', ['response' => $body, 'status' => $response->status()]);
            return ['success' => false, 'message' => $body['reason'] ?? 'Failed to send WA message', 'raw' => $body];

        } catch (\Exception $e) {
            Log::error('[Fontee] Exception: ' . $e->getMessage());
            return ['success' => false, 'message' => 'WA service unavailable: ' . $e->getMessage()];
        }
    }

    // ─── Message Templates ────────────────────────────────────────

    public function sendOtp(string $phone, string $otpCode, string $purpose = 'checkout'): array
    {
        $purposeLabel = $purpose === 'login' ? 'login to view your booking history' : 'verify your booking';
        $message = "✨ *Putra Tour Organizer*\n\n"
                 . "Your OTP code to {$purposeLabel}:\n\n"
                 . "*{$otpCode}*\n\n"
                 . "⏱ Valid for 10 minutes.\n"
                 . "_Do not share this code with anyone._";

        return $this->send($phone, $message);
    }

    public function sendBookingConfirmation(
        string $phone,
        string $customerName,
        string $orderCode,
        string $trackingPin,
        string $packageName,
        string $travelDate,
        int    $totalAmount
    ): array {
        $amount  = 'IDR ' . number_format($totalAmount, 0, ',', '.');
        $message = "✨ *Putra Tour Organizer*\n\n"
                 . "Hi *{$customerName}*! 🎉\n\n"
                 . "Your booking has been received.\n\n"
                 . "📋 *Order:* {$orderCode}\n"
                 . "🌴 *Package:* {$packageName}\n"
                 . "📅 *Date:* {$travelDate}\n"
                 . "💰 *Total:* {$amount}\n\n"
                 . "🔑 *Tracking PIN:* `{$trackingPin}`\n"
                 . "_Save this PIN to track your order anytime._\n\n"
                 . "Our team will contact you soon. Thank you! 🙏";

        return $this->send($phone, $message);
    }

    public function sendPaymentConfirmation(
        string $phone,
        string $customerName,
        string $orderCode,
        int    $paidAmount,
        string $paymentType
    ): array {
        $amount = 'IDR ' . number_format($paidAmount, 0, ',', '.');
        $label  = $paymentType === 'dp' ? 'Down Payment' : 'Full Payment';
        $message = "✅ *Payment Received — Putra Tour Organizer*\n\n"
                 . "Hi *{$customerName}*!\n\n"
                 . "📋 *Order:* {$orderCode}\n"
                 . "💳 *{$label}:* {$amount}\n\n"
                 . "Your payment has been confirmed. We'll prepare everything for your trip! ✨\n\n"
                 . "Thank you for choosing Putra Tour Organizer 🙏";

        return $this->send($phone, $message);
    }

    public function sendTripReminder(
        string $phone,
        string $customerName,
        string $packageName,
        string $travelDate,
        string $hotelName,
        int    $daysLeft
    ): array {
        $message = "🌅 *Trip Reminder — Putra Tour Organizer*\n\n"
                 . "Hi *{$customerName}*! Your trip is in *{$daysLeft} day(s)*!\n\n"
                 . "🌴 *Package:* {$packageName}\n"
                 . "📅 *Date:* {$travelDate}\n"
                 . "🏨 *Hotel/Villa:* {$hotelName}\n\n"
                 . "Please prepare everything. Our driver will contact you on the day. 🚘\n\n"
                 . "See you soon! ✨";

        return $this->send($phone, $message);
    }

    // ─── Status Check ─────────────────────────────────────────────

    /**
     * Check Fontee API / WhatsApp device connection status.
     */
    public function checkStatus(): array
    {
        if (!$this->enabled) {
            return [
                'connected' => false,
                'message'   => 'Fontee API key not configured (dummy mode)',
                'device'    => null,
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->apiKey,
            ])->get("{$this->baseUrl}/device");

            if ($response->ok()) {
                $body = $response->json();
                return [
                    'connected' => ($body['status'] ?? false) === true,
                    'message'   => $body['message'] ?? 'OK',
                    'device'    => $body['data'] ?? null,
                ];
            }

            return ['connected' => false, 'message' => 'API returned ' . $response->status(), 'device' => null];

        } catch (\Exception $e) {
            return ['connected' => false, 'message' => $e->getMessage(), 'device' => null];
        }
    }
}
