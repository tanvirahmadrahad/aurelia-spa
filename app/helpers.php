<?php

use App\Models\SiteSetting;

if (! function_exists('site_setting')) {
    /**
     * Get a site setting with an optional fallback.
     */
    function site_setting(string $key, ?string $default = null): ?string
    {
        try {
            return SiteSetting::get($key, $default);
        } catch (Throwable) {
            return $default;
        }
    }
}
