<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Msg91Service
{
    protected string $authKey;
    protected string $senderId;
    protected string $baseUrl = 'https://control.msg91.com/api/v5';

    public function __construct()
    {
        $this->authKey = config('services.msg91.auth_key', setting('msg91AuthKey', ''));
        $this->senderId = config('services.msg91.sender_id', setting('msg91SenderId', 'DLVAPP'));
    }

    /**
     * Send OTP via MSG91
     */
    public function sendOtp(string $phone, ?string $templateId = null): array
    {
        try {
            $templateId = $templateId ?? config('services.msg91.otp_template_id', setting('msg91OtpTemplateId', ''));

            $response = Http::withHeaders([
                'authkey' => $this->authKey,
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/otp", [
                'template_id' => $templateId,
                'mobile' => $this->formatPhone($phone),
                'otp_length' => 6,
            ]);

            return [
                'success' => $response->successful(),
                'message' => $response->json('message', 'OTP sent'),
                'type' => $response->json('type'),
            ];
        } catch (\Exception $e) {
            Log::error('MSG91 OTP Error: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Verify OTP via MSG91
     */
    public function verifyOtp(string $phone, string $otp): array
    {
        try {
            $response = Http::withHeaders([
                'authkey' => $this->authKey,
            ])->get("{$this->baseUrl}/otp/verify", [
                'mobile' => $this->formatPhone($phone),
                'otp' => $otp,
            ]);

            return [
                'success' => $response->json('type') === 'success',
                'message' => $response->json('message', 'Verification complete'),
            ];
        } catch (\Exception $e) {
            Log::error('MSG91 Verify Error: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Send transactional SMS via Flow API
     */
    public function sendSms(string $phone, string $templateId, array $variables = []): array
    {
        try {
            $response = Http::withHeaders([
                'authkey' => $this->authKey,
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/flow/", [
                'template_id' => $templateId,
                'sender' => $this->senderId,
                'recipients' => [
                    array_merge(
                        ['mobiles' => $this->formatPhone($phone)],
                        $variables
                    )
                ],
            ]);

            return [
                'success' => $response->successful(),
                'message' => $response->json('message', 'SMS sent'),
            ];
        } catch (\Exception $e) {
            Log::error('MSG91 SMS Error: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Send order status SMS notification
     */
    public function sendOrderStatusSms(string $phone, string $orderCode, string $status, string $vendorName): array
    {
        $templateId = config('services.msg91.order_status_template_id', setting('msg91OrderStatusTemplateId', ''));

        return $this->sendSms($phone, $templateId, [
            'order_id' => $orderCode,
            'status' => $status,
            'vendor' => $vendorName,
        ]);
    }

    /**
     * Format phone number to include India country code
     */
    private function formatPhone(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // 10-digit Indian mobile number
        if (strlen($phone) === 10) {
            return '91' . $phone;
        }

        // Already has country code
        if (str_starts_with($phone, '91') && strlen($phone) === 12) {
            return $phone;
        }

        return $phone;
    }
}
