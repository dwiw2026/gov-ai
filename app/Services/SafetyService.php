<?php

namespace App\Services;

class SafetyService
{
    /**
     * Detect and mask Personally Identifiable Information (PII)
     * e.g., NIK (16 digits), KK (16 digits), Bank Accounts, Phone Numbers, Passwords
     */
    public function detectAndMaskPii(string $text): array
    {
        $piiFound = [];
        $maskedText = $text;

        // 1. NIK / KK Detection (16 digits pattern)
        if (preg_match_all('/\b\d{16}\b/', $text, $matches)) {
            $piiFound[] = 'NIK/KK';
            foreach ($matches[0] as $match) {
                $masked = substr($match, 0, 4) . '************';
                $maskedText = str_replace($match, $masked, $maskedText);
            }
        }

        // 2. Phone Number Detection (e.g., 08xx-xxxx-xxxx or +628xxxxxxxxxx)
        if (preg_match_all('/(\+62|62|0)8[1-9][0-9]{6,10}/', $text, $matches)) {
            $piiFound[] = 'Nomor Telepon';
            foreach ($matches[0] as $match) {
                $masked = substr($match, 0, 4) . '****' . substr($match, -2);
                $maskedText = str_replace($match, $masked, $maskedText);
            }
        }

        // 3. Bank Account / Credit Card Detection (10 to 19 digits)
        if (preg_match_all('/\b(rekening|rek|mandiri|bca|bri|bni)\s*:\s*(\d{8,18})\b/i', $text, $matches)) {
            $piiFound[] = 'Nomor Rekening';
            foreach ($matches[2] as $match) {
                $masked = substr($match, 0, 3) . '******' . substr($match, -2);
                $maskedText = str_replace($match, $masked, $maskedText);
            }
        }

        // 4. Password / OTP Detection
        if (preg_match_all('/\b(password|kata sandi|otp|pin)\s*:\s*(\S+)\b/i', $text, $matches)) {
            $piiFound[] = 'Password/OTP';
            foreach ($matches[2] as $match) {
                $maskedText = str_replace($match, '******', $maskedText);
            }
        }

        return [
            'has_pii' => ! empty($piiFound),
            'pii_types' => array_unique($piiFound),
            'masked_text' => $maskedText,
        ];
    }

    /**
     * Validate Hermes JSON output structure
     */
    public function validateJsonSchema(mixed $data): bool
    {
        if (! is_array($data)) {
            return false;
        }

        $requiredKeys = ['category', 'subcategory', 'priority', 'confidence', 'summary'];
        foreach ($requiredKeys as $key) {
            if (! array_key_exists($key, $data)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Evaluate AI Confidence Threshold
     * >= 0.85 (85%) => AUTO_ROUTE
     * 0.65 - 0.84   => HUMAN_REVIEW
     * < 0.65        => NEEDS_CLARIFICATION
     */
    public function evaluateConfidence(float $confidence): string
    {
        // Convert to percentage scale if passed in 0.0 - 1.0 scale
        if ($confidence <= 1.0) {
            $confidence = $confidence * 100;
        }

        if ($confidence >= 85.0) {
            return 'AUTO_ROUTE';
        }

        if ($confidence >= 65.0) {
            return 'HUMAN_REVIEW';
        }

        return 'NEEDS_CLARIFICATION';
    }

    /**
     * Check if report requires Emergency Escalation
     */
    public function isEmergency(array $aiData, string $rawText): bool
    {
        if (! empty($aiData['is_emergency']) && $aiData['is_emergency'] === true) {
            return true;
        }

        if (isset($aiData['priority']) && strtolower($aiData['priority']) === 'critical') {
            return true;
        }

        $emergencyKeywords = ['kebakaran', 'meledak', 'kebanjiran hebat', 'korban jiwa', 'darurat', 'tenggelam', 'pohon tumbang timpa rumah'];
        foreach ($emergencyKeywords as $kw) {
            if (stripos($rawText, $kw) !== false) {
                return true;
            }
        }

        return false;
    }
}
