<?php

namespace App\Services\Concerns\DocumentMergeService;

trait BuildMergeData
{
    /**
     * Build the complete merge data map.
     */
    protected function buildMergeData(\App\Models\Deal $deal, $lead, $property, $buyer, $tenant): array
    {
        $data = [];
        // Deal fields (shared)
        $data['deal.title'] = $deal->title ?? '';
        $data['deal.stage'] = $deal->stage ? \App\Models\Deal::stageLabel($deal->stage, $tenant) : '';
        $data['deal.contract_price'] = $this->formatCurrency($deal->contract_price);
        $data['deal.earnest_money'] = $this->formatCurrency($deal->earnest_money);
        $data['deal.estimated_close_date'] = $this->formatDate($deal->closing_date);
        $data['deal.contract_date'] = $this->formatDate($deal->contract_date);
        $data['deal.closing_date'] = $this->formatDate($deal->closing_date);
        $data['deal.notes'] = $deal->notes ?? '';
        // Deal fields (RE)
        $data['deal.total_commission'] = $this->formatCurrency($deal->total_commission);
        $data['deal.listing_commission_pct'] = $deal->listing_commission_pct !== null ? $deal->listing_commission_pct . '%' : '';
        $data['deal.buyer_commission_pct'] = $deal->buyer_commission_pct !== null ? $deal->buyer_commission_pct . '%' : '';
        $data['deal.mls_number'] = $deal->mls_number ?? '';
        $data['deal.listing_date'] = $this->formatDate($deal->listing_date);
        // Deal fields (wholesale)
        $data['deal.assignment_fee'] = $this->formatCurrency($deal->assignment_fee);
        // Lead / Seller fields
        $data['lead.first_name'] = $lead->first_name ?? '';
        $data['lead.last_name'] = $lead->last_name ?? '';
        $data['lead.full_name'] = $lead?->full_name ?? '';
        $data['lead.phone'] = $lead->phone ?? '';
        $data['lead.email'] = $lead->email ?? '';
        // Property fields
        $data['property.address'] = $property->address ?? '';
        $data['property.city'] = $property->city ?? '';
        $data['property.state'] = $property->state ?? '';
        $data['property.zip_code'] = $property->zip_code ?? '';
        $data['property.full_address'] = $property?->full_address ?? '';
        $data['property.property_type'] = $property ? __(ucwords(str_replace('_', ' ', $property->property_type ?? ''))) : '';
        $data['property.bedrooms'] = (string) ($property->bedrooms ?? '');
        $data['property.bathrooms'] = (string) ($property->bathrooms ?? '');
        $data['property.square_footage'] = $property?->square_footage ? number_format($property->square_footage) : '';
        $data['property.year_built'] = (string) ($property->year_built ?? '');
        $data['property.lot_size'] = $property?->lot_size ? \Fmt::area($property->lot_size) : '';
        $data['property.estimated_value'] = $this->formatCurrency($property?->estimated_value ?? null);
        // Property fields (RE)
        $data['property.list_price'] = $this->formatCurrency($property?->list_price ?? null);
        $data['property.listing_status'] = $property ? __(ucwords(str_replace('_', ' ', $property->listing_status ?? ''))) : '';
        $data['property.listed_at'] = $this->formatDate($property?->listed_at ?? null);
        $data['property.sold_at'] = $this->formatDate($property?->sold_at ?? null);
        $data['property.sold_price'] = $this->formatCurrency($property?->sold_price ?? null);
        $data['property.mls_number'] = $property->mls_number ?? '';
        // Property fields (wholesale)
        $data['property.after_repair_value'] = $this->formatCurrency($property?->after_repair_value ?? null);
        $data['property.repair_estimate'] = $this->formatCurrency($property?->repair_estimate ?? null);
        $data['property.our_offer'] = $this->formatCurrency($property?->our_offer ?? null);
        $data['property.distress_markers'] = $property && $property->distress_markers ? implode(', ', array_map(fn($m) => __(ucwords(str_replace('_', ' ', $m))), $property->distress_markers)) : '';
        // Buyer fields
        $data['buyer.first_name'] = $buyer->first_name ?? '';
        $data['buyer.last_name'] = $buyer->last_name ?? '';
        $data['buyer.company'] = $buyer->company ?? '';
        $data['buyer.phone'] = $buyer->phone ?? '';
        $data['buyer.email'] = $buyer->email ?? '';
        // Company / Tenant fields
        $data['company.name'] = $tenant->name ?? '';
        $data['company.email'] = $tenant->email ?? '';
        $data['company.phone'] = $tenant->phone ?? '';
        // Date fields
        $data['today'] = now()->format('m/d/Y');
        $data['today_long'] = now()->format('F j, Y');
        return $data;
    }
}
