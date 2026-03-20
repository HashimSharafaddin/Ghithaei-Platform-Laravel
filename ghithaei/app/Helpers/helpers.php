<?php

use App\Helpers\TranslateHelper;

if (!function_exists('translate')) {

    function translate(string $key, array $replace = [], ?string $locale = null): string
    {
        return TranslateHelper::translate($key, $replace, $locale);
    }
}

if (!function_exists('setting')) {
    /**
     * Get a system setting value by key.
     *
     * @param string $key
     * @param string $default
     * @return string
     */
    function setting(string $key, string $default = ''): string
    {
        $value = \App\Models\SystemSetting::where('setting_key', $key)->value('setting_value');
        return $value !== null ? (string) $value : $default;
    }
}




