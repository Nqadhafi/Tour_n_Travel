<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\OtpVerification;
use App\Services\FonteeService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

class OtpController extends Controller
{
    public function __construct(protected FonteeService $fontee)
    {
    }

    // ─────────────────────────────────────────────────────────────────
    // POST /api/public/otp/send
    // Body: { phone, purpose: 'checkout'|'login' }
    // ─────────────────────────────────────────────────────────────────
    public function send(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone'   => ['required', 'string', 'regex:/^[0-9]{9,15}$/'],
            'purpose' => ['required', 'in:checkout,login'],
        ]);

        $phone   = $this->normalizePhone($data['phone']);
        $purpose = $data['purpose'];

        // ─── Rate limiting (5 OTPs per phone per 10 minutes) ──────────
        $key = "otp-send:{$phone}";
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return response()->json([
                'success' => false,
                'message' => "Too many OTP requests. Please wait {$seconds} seconds.",
            ], 429);
        }
        RateLimiter::hit($key, 600); // 10 minutes window

        // ─── Invalidate any existing unused OTPs for this phone+purpose
        OtpVerification::where('phone', $phone)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->delete();

        // ─── Generate and store OTP ───────────────────────────────────
        $otpCode = OtpVerification::generateOtpCode();
        $expiry  = now()->addMinutes((int) config('booking.otp_expiry_minutes', 10));

        OtpVerification::create([
            'phone'      => $phone,
            'otp_code'   => $otpCode,
            'purpose'    => $purpose,
            'expires_at' => $expiry,
        ]);

        // ─── Send via Fontee ──────────────────────────────────────────
        $result = $this->fontee->sendOtp($phone, $otpCode, $purpose);

        // In local/dev, expose the OTP in response for testing
        $debugOtp = app()->isLocal() ? $otpCode : null;

        return response()->json([
            'success'   => true,
            'message'   => 'OTP sent to your WhatsApp number.',
            'expires_in'=> 600, // seconds
            'debug_otp' => $debugOtp, // null in production
            'wa_status' => $result,
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // POST /api/public/otp/verify
    // Body: { phone, otp_code, purpose }
    // Response (login):    { token, customer }
    // Response (checkout): { verified: true, phone }
    // ─────────────────────────────────────────────────────────────────
    public function verify(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone'    => ['required', 'string', 'regex:/^[0-9]{9,15}$/'],
            'otp_code' => ['required', 'string', 'size:6'],
            'purpose'  => ['required', 'in:checkout,login'],
        ]);

        $phone   = $this->normalizePhone($data['phone']);
        $purpose = $data['purpose'];

        // ─── Rate limit for verify attempts (10/10min) ────────────────
        $key = "otp-verify:{$phone}";
        if (RateLimiter::tooManyAttempts($key, 10)) {
            return response()->json([
                'success' => false,
                'message' => 'Too many verification attempts. Please request a new OTP.',
            ], 429);
        }
        RateLimiter::hit($key, 600);

        // ─── Find the latest OTP record ───────────────────────────────
        $otp = OtpVerification::where('phone', $phone)
            ->where('purpose', $purpose)
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if (!$otp || !$otp->isValid($data['otp_code'])) {
            return response()->json([
                'success' => false,
                'message' => $otp?->isExpired()
                    ? 'OTP has expired. Please request a new one.'
                    : 'Invalid OTP code.',
            ], 422);
        }

        // ─── Mark OTP as verified ─────────────────────────────────────
        $otp->update(['verified_at' => now()]);
        RateLimiter::clear($key);

        // ─── Purpose: LOGIN → issue Sanctum token ─────────────────────
        if ($purpose === 'login') {
            return DB::transaction(function () use ($phone, $otp) {

                // Find or create customer by phone
                $customer = Customer::firstOrCreate(
                    ['phone' => $phone],
                    ['name' => 'Guest', 'wa_verified_at' => now()]
                );

                // Update verified timestamp if not set
                if (!$customer->wa_verified_at) {
                    $customer->update(['wa_verified_at' => now()]);
                }

                // Revoke existing tokens for this customer (single-session)
                $customer->tokens()->delete();

                // Issue new Sanctum token (expires in 24h)
                $tokenResult = $customer->createToken('wa-login', ['customer'], now()->addHours(24));

                return response()->json([
                    'success' => true,
                    'purpose' => 'login',
                    'message' => 'WhatsApp verified. Logged in successfully.',
                    'token'   => $tokenResult->plainTextToken,
                    'expires_at' => now()->addHours(24)->toISOString(),
                    'customer' => [
                        'id'          => $customer->id,
                        'name'        => $customer->name,
                        'phone'       => $customer->phone,
                        'email'       => $customer->email,
                        'nationality' => $customer->nationality,
                    ],
                ]);
            });
        }

        // ─── Purpose: CHECKOUT → just confirm WA is verified ──────────
        return response()->json([
            'success'  => true,
            'purpose'  => 'checkout',
            'message'  => 'WhatsApp verified. You may proceed with checkout.',
            'verified' => true,
            'phone'    => $phone,
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // POST /api/public/otp/resend
    // Same as send, but validates a cooldown period
    // ─────────────────────────────────────────────────────────────────
    public function resend(Request $request): JsonResponse
    {
        // Simply delegate to send — rate limiter handles cooldown
        return $this->send($request);
    }

    // ─────────────────────────────────────────────────────────────────
    // Normalize phone: ensure it starts with 62 (Indonesian format)
    // ─────────────────────────────────────────────────────────────────
    protected function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);

        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (!str_starts_with($phone, '62')) {
            $phone = '62' . $phone;
        }

        return $phone;
    }
}
