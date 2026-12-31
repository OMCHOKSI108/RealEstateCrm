<?php

namespace App\Support;

foreach (json_decode(file_get_contents(dirname(__DIR__, 3).'/shared-constants/constants.json'), true, 512, JSON_THROW_ON_ERROR) as $key => $value) {
    defined(__NAMESPACE__.'\\'.$key) || define(__NAMESPACE__.'\\'.$key, $value);
}

final class Constants
{
    use DomainValues;
    use SchemaDomainValues;
    public const DATA_MAPS = DATA_MAPS;
    public const TRANSACTION_CHECKLIST_STATUSES = TRANSACTION_CHECKLIST_STATUSES;
    public const TRANSACTION_CHECKLIST_DEFAULT_ITEMS = TRANSACTION_CHECKLIST_DEFAULT_ITEMS;
    public const OPEN_HOUSE_STATUSES = OPEN_HOUSE_STATUSES;
    public const DEAL_OFFER_STATUSES = DEAL_OFFER_STATUSES;
    public const DEAL_OFFER_FINANCING_TYPES = DEAL_OFFER_FINANCING_TYPES;
    public const GOAL_METRICS = GOAL_METRICS;
    public const GOAL_METRIC_LABELS = GOAL_METRIC_LABELS;
    public const GOAL_PERIODS = GOAL_PERIODS;
    public const DEAL_STAGES = DEAL_STAGES;
    public const SAVED_VIEW_ENTITY_TYPES = SAVED_VIEW_ENTITY_TYPES;
    public const SHOWING_STATUSES = SHOWING_STATUSES;
    public const SHOWING_OUTCOMES = SHOWING_OUTCOMES;
    public const CAMPAIGN_TYPES = CAMPAIGN_TYPES;
    public const CAMPAIGN_STATUSES = CAMPAIGN_STATUSES;
    public const DOCUMENT_TEMPLATE_TYPES = DOCUMENT_TEMPLATE_TYPES;
    public const INSTALLER_SERVICE_PLACEHOLDER_APP_KEY = INSTALLER_SERVICE_PLACEHOLDER_APP_KEY;
    public const DASHBOARD_WIDGET_SERVICE_WIDGETS = DASHBOARD_WIDGET_SERVICE_WIDGETS;
    public const BUSINESS_MODE_SERVICE_MODES = BUSINESS_MODE_SERVICE_MODES;
    public const BUSINESS_MODE_SERVICE_WHOLESALE_STAGES = BUSINESS_MODE_SERVICE_WHOLESALE_STAGES;
    public const BUSINESS_MODE_SERVICE_REALESTATE_STAGES = BUSINESS_MODE_SERVICE_REALESTATE_STAGES;
    public const BUSINESS_MODE_SERVICE_WHOLESALE_LEAD_STATUSES = BUSINESS_MODE_SERVICE_WHOLESALE_LEAD_STATUSES;
    public const BUSINESS_MODE_SERVICE_REALESTATE_LEAD_STATUSES = BUSINESS_MODE_SERVICE_REALESTATE_LEAD_STATUSES;
    public const BUSINESS_MODE_SERVICE_WHOLESALE_DISTRESS_MARKERS = BUSINESS_MODE_SERVICE_WHOLESALE_DISTRESS_MARKERS;
    public const BUSINESS_MODE_SERVICE_WHOLESALE_LEAD_SOURCES = BUSINESS_MODE_SERVICE_WHOLESALE_LEAD_SOURCES;
    public const BUSINESS_MODE_SERVICE_REALESTATE_LEAD_SOURCES = BUSINESS_MODE_SERVICE_REALESTATE_LEAD_SOURCES;
    public const BUSINESS_MODE_SERVICE_WHOLESALE_ROLES = BUSINESS_MODE_SERVICE_WHOLESALE_ROLES;
    public const BUSINESS_MODE_SERVICE_REALESTATE_ROLES = BUSINESS_MODE_SERVICE_REALESTATE_ROLES;
    public const API_RATE_LIMIT = API_RATE_LIMIT;
    public const HTTP_AJAX_HEADER = HTTP_AJAX_HEADER;
    public const HTTP_AJAX_VALUE = HTTP_AJAX_VALUE;
    public const ZIP_TIMEZONE_MAP = ZIP_TIMEZONE_MAP;
    public const VALIDATION_RULES = VALIDATION_RULES;
    public const QUERY_LIMITS = QUERY_LIMITS;
    public static function get(string $key): mixed
    {
        $segments = explode('.', $key);
        $name = self::class.'::'.array_shift($segments);
        if (!defined($name)) {
            throw new \InvalidArgumentException('Unknown shared constant: '.$key);
        }
        $value = constant($name);
        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                throw new \InvalidArgumentException('Unknown shared constant: '.$key);
            }
            $value = $value[$segment];
        }
        return $value;
    }
}
