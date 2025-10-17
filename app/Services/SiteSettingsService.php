<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SiteSettingsService
{
    /**
     * Get site name
     */
    public static function getSiteName()
    {
        return Setting::get('site_name', 'Boztech Epazar');
    }

    /**
     * Get site URL
     */
    public static function getSiteUrl()
    {
        return Setting::get('site_url', 'http://localhost:8000');
    }

    /**
     * Get site description
     */
    public static function getSiteDescription()
    {
        return Setting::get('site_description', 'Türkiye\'nin en büyük B2B e-ticaret platformu. Binlerce satıcı, milyonlarca ürün ile işletmenizi büyütün.');
    }

    /**
     * Get admin email
     */
    public static function getAdminEmail()
    {
        return Setting::get('admin_email', 'admin@boztech.com');
    }

    /**
     * Get currency
     */
    public static function getCurrency()
    {
        return Setting::get('currency', 'TRY');
    }

    /**
     * Get tax rate
     */
    public static function getTaxRate()
    {
        return Setting::get('tax_rate', 18);
    }

    /**
     * Get shipping cost
     */
    public static function getShippingCost()
    {
        return Setting::get('shipping_cost', 25);
    }

    /**
     * Get free shipping limit
     */
    public static function getFreeShippingLimit()
    {
        return Setting::get('free_shipping_limit', 150);
    }

    /**
     * Check if maintenance mode is enabled
     */
    public static function isMaintenanceMode()
    {
        return Setting::get('maintenance_mode', false);
    }

    /**
     * Check if registration is enabled
     */
    public static function isRegistrationEnabled()
    {
        return Setting::get('registration_enabled', true);
    }

    /**
     * Check if email verification is enabled
     */
    public static function isEmailVerificationEnabled()
    {
        return Setting::get('email_verification', true);
    }

    /**
     * Get all settings for a specific group
     */
    public static function getGroup($group)
    {
        return Setting::getGroup($group);
    }

    /**
     * Get all general settings
     */
    public static function getGeneralSettings()
    {
        return self::getGroup('general');
    }

    /**
     * Get all financial settings
     */
    public static function getFinancialSettings()
    {
        return self::getGroup('financial');
    }

    /**
     * Get all system settings
     */
    public static function getSystemSettings()
    {
        return self::getGroup('system');
    }
}
