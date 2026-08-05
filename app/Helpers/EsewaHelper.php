<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;

class EsewaHelper
{
    /**
     * Format amount to 2 decimal places string — must match exactly what is sent in the form.
     */
    public static function formatAmount($amount): string
    {
        return number_format((float) $amount, 2, '.', '');
    }

    /**
     * Generate HMAC-SHA256 signature.
     * total_amount MUST be formatted as "7055.00" (2 decimal places).
     */
    public static function generateSignature(string $totalAmount, string $transactionUuid, string $productCode): string
    {
        $message = "total_amount={$totalAmount},transaction_uuid={$transactionUuid},product_code={$productCode}";
        return base64_encode(hash_hmac('sha256', $message, config('services.esewa.secret_key'), true));
    }

    /**
     * Verify signature from eSewa callback response data.
     * eSewa v2 returns 'signed_field_names' in response payload specifying exact fields used for signature.
     */
    public static function verifySignature(array $decoded): bool
    {
        if (empty($decoded['signature'])) {
            return false;
        }

        $secretKey = config('services.esewa.secret_key');

        // 1. Primary eSewa v2 verification using response 'signed_field_names'
        if (!empty($decoded['signed_field_names'])) {
            $fields = explode(',', $decoded['signed_field_names']);
            $messageParts = [];
            foreach ($fields as $field) {
                $field = trim($field);
                $value = $decoded[$field] ?? '';
                $messageParts[] = "{$field}={$value}";
            }
            $message = implode(',', $messageParts);
            $expectedSignature = base64_encode(hash_hmac('sha256', $message, $secretKey, true));

            if (hash_equals($expectedSignature, $decoded['signature'])) {
                return true;
            }
        }

        // 2. Fallback verification using request format (3 fields)
        if (!empty($decoded['total_amount']) && !empty($decoded['transaction_uuid']) && !empty($decoded['product_code'])) {
            // Raw total_amount as received in response
            $expected1 = self::generateSignature($decoded['total_amount'], $decoded['transaction_uuid'], $decoded['product_code']);
            if (hash_equals($expected1, $decoded['signature'])) {
                return true;
            }

            // Clean total_amount without commas
            $cleanAmount = str_replace(',', '', $decoded['total_amount']);
            $expected2 = self::generateSignature($cleanAmount, $decoded['transaction_uuid'], $decoded['product_code']);
            if (hash_equals($expected2, $decoded['signature'])) {
                return true;
            }

            // Formatted total_amount (2 decimals)
            $formattedAmount = self::formatAmount($cleanAmount);
            $expected3 = self::generateSignature($formattedAmount, $decoded['transaction_uuid'], $decoded['product_code']);
            if (hash_equals($expected3, $decoded['signature'])) {
                return true;
            }
        }

        \Log::warning('eSewa signature verification failed', [
            'decoded' => $decoded,
        ]);

        return false;
    }

    /**
     * Server-side verification: call eSewa status API to confirm payment.
     */
    public static function verifyPaymentWithServer(string $transactionUuid, string $totalAmount): bool
    {
        $productCode = config('services.esewa.product_code');
        $statusUrl   = config('services.esewa.status_url');

        try {
            $response = Http::get($statusUrl, [
                'product_code'    => $productCode,
                'total_amount'    => $totalAmount,
                'transaction_uuid' => $transactionUuid,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return isset($data['status']) && strtoupper($data['status']) === 'COMPLETE';
            }
        } catch (\Exception $e) {
            \Log::error('eSewa server verification failed: ' . $e->getMessage());
        }

        return false;
    }
}
