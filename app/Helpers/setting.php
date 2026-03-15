<?php

if (!function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        try {
            $store = app('anlutro\LaravelSettings\SettingStore');
            return $store->get($key, $default);
        } catch (\Exception $e) {
            // Fallback: try reading from database directly
            try {
                $setting = \Illuminate\Support\Facades\DB::table('settings')
                    ->where('key', $key)
                    ->first();
                return $setting ? $setting->value : $default;
            } catch (\Exception $e) {
                return $default;
            }
        }
    }
}
