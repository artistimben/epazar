<?php

namespace App\View\Composers;

use App\Services\SiteSettingsService;
use Illuminate\View\View;

class SiteSettingsComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $view->with([
            'siteName' => SiteSettingsService::getSiteName(),
            'siteUrl' => SiteSettingsService::getSiteUrl(),
            'siteDescription' => SiteSettingsService::getSiteDescription(),
            'adminEmail' => SiteSettingsService::getAdminEmail(),
            'currency' => SiteSettingsService::getCurrency(),
            'taxRate' => SiteSettingsService::getTaxRate(),
            'shippingCost' => SiteSettingsService::getShippingCost(),
            'freeShippingLimit' => SiteSettingsService::getFreeShippingLimit(),
            'isMaintenanceMode' => SiteSettingsService::isMaintenanceMode(),
            'isRegistrationEnabled' => SiteSettingsService::isRegistrationEnabled(),
            'isEmailVerificationEnabled' => SiteSettingsService::isEmailVerificationEnabled(),
        ]);
    }
}
