<?php

namespace App\Helpers;

use App\Models\Tenant;
class TenantFormatHelper
{
    use \App\Helpers\Concerns\TenantFormatHelper\Tenant;
    use \App\Helpers\Concerns\TenantFormatHelper\SetTenant;
    use \App\Helpers\Concerns\TenantFormatHelper\ForgetTenant;
    use \App\Helpers\Concerns\TenantFormatHelper\Currency;
    use \App\Helpers\Concerns\TenantFormatHelper\CurrencySymbol;
    use \App\Helpers\Concerns\TenantFormatHelper\CurrencyCode;
    use \App\Helpers\Concerns\TenantFormatHelper\Area;
    use \App\Helpers\Concerns\TenantFormatHelper\AreaUnit;
    use \App\Helpers\Concerns\TenantFormatHelper\AreaLabel;
    use \App\Helpers\Concerns\TenantFormatHelper\LotSize;
    use \App\Helpers\Concerns\TenantFormatHelper\LotSizeLabel;
    use \App\Helpers\Concerns\TenantFormatHelper\Date;
    use \App\Helpers\Concerns\TenantFormatHelper\StateLabel;
    use \App\Helpers\Concerns\TenantFormatHelper\PostalCodeLabel;
    use \App\Helpers\Concerns\TenantFormatHelper\StateMaxLength;
    use \App\Helpers\Concerns\TenantFormatHelper\PostalCodeMaxLength;
    use \App\Helpers\Concerns\TenantFormatHelper\JsLocale;
    use \App\Helpers\Concerns\TenantFormatHelper\IsUS;
    use \App\Helpers\Concerns\TenantFormatHelper\ComplianceLawName;
    use \App\Helpers\Concerns\TenantFormatHelper\Currencies;
    use \App\Helpers\Concerns\TenantFormatHelper\DialingCode;
    use \App\Helpers\Concerns\TenantFormatHelper\Countries;
    use \App\Helpers\Concerns\TenantFormatHelper\Timezones;
    protected static ?\App\Models\Tenant $cachedTenant = null;
    /**
     * Currency symbol map.
     */
    protected static array $currencySymbols = \App\Support\Constants::DATA_MAPS['APP_HELPERS_TENANTFORMATHELPER_CURRENCYSYMBOLS'];
    /**
     * Currencies that typically use 0 decimal places.
     */
    protected static array $zeroDecimalCurrencies = \App\Support\Constants::DATA_MAPS['APP_HELPERS_TENANTFORMATHELPER_ZERODECIMALCURRENCIES'];
    /**
     * JS locale map for toLocaleString().
     */
    protected static array $countryLocaleMap = \App\Support\Constants::DATA_MAPS['APP_HELPERS_TENANTFORMATHELPER_COUNTRYLOCALEMAP'];
    /**
     * Get all supported countries for the settings dropdown.
     */
    /**
     * International dialing codes, keyed to the same ISO codes as countries().
     */
    protected static array $dialingCodes = \App\Support\Constants::DATA_MAPS['APP_HELPERS_TENANTFORMATHELPER_DIALINGCODES'];
}
