<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;

trait FirebaseDBTrait
{
    use FirebaseAuthTrait;

    private function getFirestoreBaseUrl(): string
    {
        $projectId = setting('projectId', '');
        return "https://firestore.googleapis.com/v1/projects/{$projectId}/databases/(default)/documents";
    }

    private function getFirestoreApiKey(): string
    {
        return setting('apiKey', '');
    }

    public function saveToFCDB($order)
    {
        try {
            $baseUrl = $this->getFirestoreBaseUrl();
            $apiKey = $this->getFirestoreApiKey();

            $pickupData = [
                'lat' => $order->type == "regular" ? $order->vendor->latitude : $order->pickup_location->latitude,
                'long' => $order->type == "regular" ? $order->vendor->longitude : $order->pickup_location->longitude,
                'address' => $order->type == "regular" ? $order->vendor->address : $order->pickup_location->address,
                'city' => $order->type == "regular" ? "" : $order->pickup_location->city,
            ];

            $dropoffData = [
                'lat' => $order->type == "regular" ? $order->delivery_address->latitude : $order->dropoff_location->latitude,
                'long' => $order->type == "regular" ? $order->delivery_address->longitude : $order->dropoff_location->longitude,
                'address' => $order->type == "regular" ? $order->delivery_address->address : $order->dropoff_location->address,
                'city' => $order->type == "regular" ? "" : $order->dropoff_location->city,
            ];

            $fields = [
                'pickup' => ['mapValue' => ['fields' => $this->toFirestoreFields($pickupData)]],
                'dropoff' => ['mapValue' => ['fields' => $this->toFirestoreFields($dropoffData)]],
                'amount' => ['stringValue' => (string) $order->delivery_fee],
                'vendor_id' => ['integerValue' => (string) $order->vendor_id],
                'is_parcel' => ['booleanValue' => $order->type != "regular"],
                'id' => ['integerValue' => (string) $order->id],
                'range' => ['integerValue' => (string) $order->vendor->delivery_range],
            ];

            if ($order->type != "regular") {
                $fields['package_type'] = ['stringValue' => $order->package_type->name];
            }

            Http::post("{$baseUrl}/newOrders?documentId={$order->code}&key={$apiKey}", [
                'fields' => $fields,
            ]);
        } catch (\Exception $ex) {
            logger("Error", [$ex]);
        }
    }

    public function deleteFromFCDB($order)
    {
        try {
            $baseUrl = $this->getFirestoreBaseUrl();
            $apiKey = $this->getFirestoreApiKey();

            Http::delete("{$baseUrl}/newOrders/{$order->code}?key={$apiKey}");
        } catch (\Exception $ex) {
            logger("Error", [$ex]);
        }
    }

    private function toFirestoreFields(array $data): array
    {
        $fields = [];
        foreach ($data as $key => $value) {
            if (is_int($value) || is_float($value)) {
                $fields[$key] = ['doubleValue' => $value];
            } elseif (is_bool($value)) {
                $fields[$key] = ['booleanValue' => $value];
            } else {
                $fields[$key] = ['stringValue' => (string) $value];
            }
        }
        return $fields;
    }
}
