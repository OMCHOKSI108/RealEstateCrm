<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use App\Core\BaseModel as Model;
class DocumentTemplate extends \App\Core\BaseModel
{
    public const TYPES = \App\Support\Constants::DOCUMENT_TEMPLATE_TYPES;
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_DOCUMENTTEMPLATE_FILLABLE'];
    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_DOCUMENTTEMPLATE_CASTS'];
    }
    protected static function booted(): void
    {
        static::addGlobalScope(new \App\Models\Scopes\TenantScope());
    }
    public function generatedDocuments()
    {
        return $this->hasMany(\App\Models\GeneratedDocument::class, 'template_id');
    }
    /**
     * Get translated type labels.
     */
    public static function typeLabels(): array
    {
        return array_map(fn($label) => __($label), self::TYPES);
    }
    /**
     * Get translated label for a single type.
     */
    public static function typeLabel(string $type): string
    {
        return __(self::TYPES[$type] ?? ucwords(str_replace('_', ' ', $type)));
    }
    /**
     * All supported merge fields grouped by category.
     */
    public static function getAvailableMergeFields(): array
    {
        $isRE = \App\Services\BusinessModeService::isRealEstate();
        $contactLabel = $isRE ? __('Client') : __('Seller');
        $dealFields = ['deal.title' => __('Deal Title'), 'deal.stage' => __('Deal Stage'), 'deal.contract_price' => __('Contract Price'), 'deal.earnest_money' => __('Earnest Money'), 'deal.contract_date' => __('Contract Date'), 'deal.closing_date' => __('Closing Date'), 'deal.notes' => __('Deal Notes')];
        if ($isRE) {
            $dealFields['deal.total_commission'] = __('Total Commission');
            $dealFields['deal.listing_commission_pct'] = __('Listing Commission %');
            $dealFields['deal.buyer_commission_pct'] = __('Buyer Commission %');
            $dealFields['deal.mls_number'] = __('MLS Number');
        } else {
            $dealFields['deal.assignment_fee'] = __('Assignment Fee');
            $dealFields['deal.estimated_close_date'] = __('Estimated Close Date');
        }
        return [__('Deal') => $dealFields, $isRE ? __('Lead / Client') : __('Lead / Seller') => ['lead.first_name' => __("{$contactLabel} First Name"), 'lead.last_name' => __("{$contactLabel} Last Name"), 'lead.full_name' => __("{$contactLabel} Full Name"), 'lead.phone' => __("{$contactLabel} Phone"), 'lead.email' => __("{$contactLabel} Email")], __('Property') => ['property.address' => __('Property Address'), 'property.city' => __('City'), 'property.state' => __('State'), 'property.zip_code' => __('Zip Code'), 'property.full_address' => __('Full Address'), 'property.property_type' => __('Property Type'), 'property.bedrooms' => __('Bedrooms'), 'property.bathrooms' => __('Bathrooms'), 'property.square_footage' => __('Square Footage'), 'property.year_built' => __('Year Built'), 'property.lot_size' => __('Lot Size'), 'property.estimated_value' => __('Estimated Value'), ...$isRE ? ['property.list_price' => __('List Price'), 'property.listing_status' => __('Listing Status'), 'property.listed_at' => __('Listed Date'), 'property.sold_at' => __('Sold Date'), 'property.sold_price' => __('Sold Price'), 'property.mls_number' => __('MLS Number')] : ['property.after_repair_value' => __('After Repair Value (ARV)'), 'property.repair_estimate' => __('Repair Estimate'), 'property.our_offer' => __('Our Offer'), 'property.distress_markers' => __('Distress Markers')]], $isRE ? __('Client') : __('Buyer') => ['buyer.first_name' => __($isRE ? 'Client First Name' : 'Buyer First Name'), 'buyer.last_name' => __($isRE ? 'Client Last Name' : 'Buyer Last Name'), 'buyer.company' => __($isRE ? 'Client Company' : 'Buyer Company'), 'buyer.phone' => __($isRE ? 'Client Phone' : 'Buyer Phone'), 'buyer.email' => __($isRE ? 'Client Email' : 'Buyer Email')], __('Company') => ['company.name' => __('Company Name'), 'company.email' => __('Company Email'), 'company.phone' => __('Company Phone')], __('Dates') => ['today' => __('Today (short)'), 'today_long' => __('Today (long format)')]];
    }
    /**
     * Get starter templates with realistic content.
     */
    public static function getStarterTemplates(): array
    {
        return require base_path('app/Content/Templates/index.php');
    }
}
