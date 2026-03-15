<?php

namespace App\Services;

class GstService
{
    // Tamil Nadu state code for GST
    const TN_STATE_CODE = '33';

    // GST rates for different categories
    const RATES = [
        'food_restaurant' => 5.0,       // Restaurant food (5% without ITC)
        'food_ac_restaurant' => 5.0,     // AC restaurant food
        'food_packaged' => 12.0,         // Packaged food items
        'grocery_essential' => 0.0,      // Essential groceries (0%)
        'grocery_branded' => 5.0,        // Branded grocery items
        'pharmacy_essential' => 5.0,     // Essential medicines
        'pharmacy_general' => 12.0,      // General medicines
        'courier_service' => 18.0,       // Courier/delivery service
    ];

    /**
     * Calculate GST breakdown for an order
     * For intra-state (within Tamil Nadu): CGST + SGST
     * For inter-state: IGST
     */
    public static function calculate(float $amount, string $category = 'food_restaurant', bool $isInterState = false): array
    {
        $rate = self::RATES[$category] ?? 5.0;
        $gstAmount = round($amount * ($rate / 100), 2);

        if ($isInterState) {
            return [
                'cgst' => 0,
                'sgst' => 0,
                'igst' => $gstAmount,
                'total_gst' => $gstAmount,
                'rate' => $rate,
            ];
        }

        // Intra-state: split equally between CGST and SGST
        $halfGst = round($gstAmount / 2, 2);
        return [
            'cgst' => $halfGst,
            'sgst' => $gstAmount - $halfGst,
            'igst' => 0,
            'total_gst' => $gstAmount,
            'rate' => $rate,
        ];
    }

    /**
     * Validate GSTIN format
     * Format: 2 digit state code + PAN (10 chars) + 1 entity number + Z + check digit
     */
    public static function validateGstin(string $gstin): bool
    {
        return (bool) preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/', $gstin);
    }

    /**
     * Validate FSSAI license number (14 digits)
     */
    public static function validateFssai(string $fssai): bool
    {
        return (bool) preg_match('/^[0-9]{14}$/', $fssai);
    }

    /**
     * Validate PAN number (ABCDE1234F format)
     */
    public static function validatePan(string $pan): bool
    {
        return (bool) preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/', $pan);
    }

    /**
     * Get state name from GSTIN state code
     */
    public static function getStateFromGstin(string $gstin): string
    {
        $stateCodes = [
            '33' => 'Tamil Nadu',
            '29' => 'Karnataka',
            '32' => 'Kerala',
            '37' => 'Andhra Pradesh',
            '36' => 'Telangana',
            '34' => 'Puducherry',
            '27' => 'Maharashtra',
            '07' => 'Delhi',
            '09' => 'Uttar Pradesh',
            '19' => 'West Bengal',
        ];

        $code = substr($gstin, 0, 2);
        return $stateCodes[$code] ?? 'Unknown';
    }

    /**
     * Check if transaction is inter-state based on vendor and customer GSTIN
     */
    public static function isInterState(string $vendorGstin, ?string $deliveryStateCode = null): bool
    {
        $vendorState = substr($vendorGstin, 0, 2);
        $deliveryState = $deliveryStateCode ?? self::TN_STATE_CODE;
        return $vendorState !== $deliveryState;
    }
}
