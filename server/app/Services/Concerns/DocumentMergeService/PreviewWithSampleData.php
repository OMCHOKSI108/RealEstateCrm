<?php

namespace App\Services\Concerns\DocumentMergeService;

trait PreviewWithSampleData
{
    /**
     * Preview a template with sample data (no real deal needed).
     */
    public function previewWithSampleData(string $template): string
    {
        $isRE = \App\Services\BusinessModeService::isRealEstate();
        $sampleData = [
            // Deal (shared)
            'deal.title' => 'Sample Deal - 123 Main St',
            'deal.stage' => __('Under Contract'),
            'deal.contract_price' => \Fmt::currency(185000),
            'deal.earnest_money' => \Fmt::currency(2500),
            'deal.estimated_close_date' => now()->addDays(30)->format('F j, Y'),
            'deal.contract_date' => now()->format('F j, Y'),
            'deal.closing_date' => now()->addDays(30)->format('F j, Y'),
            'deal.notes' => 'Subject to clear title and satisfactory inspection.',
            // Deal (RE)
            'deal.total_commission' => \Fmt::currency(11100),
            'deal.listing_commission_pct' => '3%',
            'deal.buyer_commission_pct' => '3%',
            'deal.mls_number' => 'MLS-2026-12345',
            'deal.listing_date' => now()->subDays(14)->format('F j, Y'),
            // Deal (wholesale)
            'deal.assignment_fee' => \Fmt::currency(15000),
            // Lead
            'lead.first_name' => 'John',
            'lead.last_name' => 'Smith',
            'lead.full_name' => 'John Smith',
            'lead.phone' => '(555) 123-4567',
            'lead.email' => 'john.smith@example.com',
            // Property (shared)
            'property.address' => '123 Main Street',
            'property.city' => 'Orlando',
            'property.state' => 'FL',
            'property.zip_code' => '32801',
            'property.full_address' => '123 Main Street, Orlando, FL 32801',
            'property.property_type' => __('Single Family'),
            'property.bedrooms' => '3',
            'property.bathrooms' => '2',
            'property.square_footage' => '1,850',
            'property.year_built' => '1995',
            'property.lot_size' => '0.25 acres',
            'property.estimated_value' => \Fmt::currency(225000),
            // Property (RE)
            'property.list_price' => \Fmt::currency(235000),
            'property.listing_status' => __('Active'),
            'property.listed_at' => now()->subDays(14)->format('F j, Y'),
            'property.sold_at' => '',
            'property.sold_price' => '',
            'property.mls_number' => 'MLS-2026-12345',
            // Property (wholesale)
            'property.after_repair_value' => \Fmt::currency(280000),
            'property.repair_estimate' => \Fmt::currency(45000),
            'property.our_offer' => \Fmt::currency(150000),
            'property.distress_markers' => __('Tax Delinquent') . ', ' . __('Absentee Owner'),
            // Buyer / Client
            'buyer.first_name' => 'Jane',
            'buyer.last_name' => 'Doe',
            'buyer.company' => $isRE ? 'Doe Family' : 'Doe Investments LLC',
            'buyer.phone' => '(555) 987-6543',
            'buyer.email' => 'jane@doeinvestments.com',
            // Company
            'company.name' => auth()->user()->tenant->name ?? 'Your Company',
            'company.email' => auth()->user()->tenant->email ?? 'info@company.com',
            'company.phone' => auth()->user()->tenant->phone ?? '(555) 000-0000',
            // Dates
            'today' => now()->format('m/d/Y'),
            'today_long' => now()->format('F j, Y'),
        ];
        return preg_replace_callback('/\{\{([a-z_.]+)\}\}/', function ($matches) use ($sampleData) {
            $field = $matches[1];
            return $sampleData[$field] ?? '{{' . $field . '}}';
        }, $template);
    }
}
