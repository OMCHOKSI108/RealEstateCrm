<?php

namespace App\Services\Concerns\BusinessModeService;

trait GetDefaultChecklistItems
{
    // ─── Transaction Checklist Defaults ─────────────────────
    public static function getDefaultChecklistItems(): array
    {
        return [[\App\Support\Constants::ENUM_ITEM_KEY => \App\Support\Constants::ENUM_EARNEST_MONEY_DEPOSIT, \App\Support\Constants::ENUM_LABEL => __('Earnest Money Deposit'), \App\Support\Constants::ENUM_SORT_ORDER => 1], [\App\Support\Constants::ENUM_ITEM_KEY => \App\Support\Constants::ENUM_INSPECTION, \App\Support\Constants::ENUM_LABEL => __('Home Inspection'), \App\Support\Constants::ENUM_SORT_ORDER => 2], [\App\Support\Constants::ENUM_ITEM_KEY => \App\Support\Constants::ENUM_APPRAISAL, \App\Support\Constants::ENUM_LABEL => __('Appraisal'), \App\Support\Constants::ENUM_SORT_ORDER => 3], [\App\Support\Constants::ENUM_ITEM_KEY => \App\Support\Constants::ENUM_FINANCING, \App\Support\Constants::ENUM_LABEL => __('Financing Contingency'), \App\Support\Constants::ENUM_SORT_ORDER => 4], [\App\Support\Constants::ENUM_ITEM_KEY => \App\Support\Constants::ENUM_TITLE_SEARCH, \App\Support\Constants::ENUM_LABEL => __('Title Search & Insurance'), \App\Support\Constants::ENUM_SORT_ORDER => 5], [\App\Support\Constants::ENUM_ITEM_KEY => \App\Support\Constants::ENUM_SURVEY, \App\Support\Constants::ENUM_LABEL => __('Property Survey'), \App\Support\Constants::ENUM_SORT_ORDER => 6], [\App\Support\Constants::ENUM_ITEM_KEY => \App\Support\Constants::ENUM_HOA_DOCS, \App\Support\Constants::ENUM_LABEL => __('HOA Documents Review'), \App\Support\Constants::ENUM_SORT_ORDER => 7], [\App\Support\Constants::ENUM_ITEM_KEY => \App\Support\Constants::ENUM_HOME_WARRANTY, \App\Support\Constants::ENUM_LABEL => __('Home Warranty'), \App\Support\Constants::ENUM_SORT_ORDER => 8], [\App\Support\Constants::ENUM_ITEM_KEY => \App\Support\Constants::ENUM_FINAL_WALKTHROUGH, \App\Support\Constants::ENUM_LABEL => __('Final Walkthrough'), \App\Support\Constants::ENUM_SORT_ORDER => 9]];
    }
}
