<?php

namespace App\Http\Requests;

use App\Models\Deal;
use Illuminate\Foundation\Http\FormRequest;
class DealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return ['title' => \App\Support\Constants::VALIDATION_RULES['SOMETIMES_REQUIRED_STRING_MAX_255_69b6db65'], 'stage' => \App\Support\Constants::VALIDATION_RULES['SOMETIMES_REQUIRED_IN__ef30fe53'] . implode(',', array_keys(Deal::stages())), 'contract_price' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'assignment_fee' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'earnest_money' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'inspection_period_days' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_415b0c2b'], 'listing_commission_pct' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_MAX_100_2bc6bb34'], 'buyer_commission_pct' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_MAX_100_2bc6bb34'], 'total_commission' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_cd2f5084'], 'brokerage_split_pct' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_NUMERIC_MIN_0_MAX_100_2bc6bb34'], 'mls_number' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_30_2fed26e2'], 'listing_date' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], 'days_on_market' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_MIN_0_415b0c2b'], 'contract_date' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], 'closing_date' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], 'due_diligence_end_date' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6'], \App\Support\Constants::ENUM_NOTES => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46']];
    }
}
