<?php

namespace App\Http\Controllers\Concerns\DocumentGeneratorController;

trait InvestorPacket
{
    /**
     * Generate an investor packet for a deal with property, ARV, comps, and economics.
     */
    public function investorPacket(\App\Models\Deal $deal)
    {
        $this->authorize('view', $deal);
        $deal->load(['lead.property']);
        $property = $deal->lead?->property;
        // Build investor packet HTML
        $html = '<div class="investor-packet">';
        $html .= '<h1 style="text-align:center; margin-bottom:20px;">Investor Packet</h1>';
        // Property Overview
        $html .= '<h2>Property Overview</h2>';
        $html .= '<table style="width:100%; border-collapse:collapse; margin-bottom:20px;">';
        $html .= '<tr><td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Address</td><td style="padding:8px; border:1px solid #ddd;">' . e($property->address ?? 'N/A') . ', ' . e($property->city ?? '') . ', ' . e($property->state ?? '') . ' ' . e($property->zip_code ?? '') . '</td></tr>';
        $html .= '<tr><td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Property Type</td><td style="padding:8px; border:1px solid #ddd;">' . e(ucwords(str_replace('_', ' ', $property->property_type ?? 'N/A'))) . '</td></tr>';
        $html .= '<tr><td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Beds / Baths</td><td style="padding:8px; border:1px solid #ddd;">' . e($property->bedrooms ?? 'N/A') . ' / ' . e($property->bathrooms ?? 'N/A') . '</td></tr>';
        $html .= '<tr><td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Square Footage</td><td style="padding:8px; border:1px solid #ddd;">' . ($property->square_footage ? number_format($property->square_footage) : 'N/A') . '</td></tr>';
        $html .= '<tr><td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Year Built</td><td style="padding:8px; border:1px solid #ddd;">' . e($property->year_built ?? 'N/A') . '</td></tr>';
        $html .= '<tr><td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Lot Size</td><td style="padding:8px; border:1px solid #ddd;">' . ($property->lot_size ? \Fmt::area($property->lot_size) : 'N/A') . '</td></tr>';
        $html .= '</table>';
        // ARV Summary
        if ($property) {
            $comps = \App\Models\ComparableSale::where('property_id', $property->id)->get();
            if ($comps->isNotEmpty()) {
                $arvAvg = $comps->avg('sold_price');
                $arvMedian = $comps->median('sold_price');
                $html .= '<h2>ARV Summary</h2>';
                $html .= '<table style="width:100%; border-collapse:collapse; margin-bottom:20px;">';
                $html .= '<tr><td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Average ARV</td><td style="padding:8px; border:1px solid #ddd;">' . \Fmt::currency($arvAvg) . '</td></tr>';
                $html .= '<tr><td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Median ARV</td><td style="padding:8px; border:1px solid #ddd;">' . \Fmt::currency($arvMedian) . '</td></tr>';
                if ($property->after_repair_value) {
                    $html .= '<tr><td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Stated ARV</td><td style="padding:8px; border:1px solid #ddd;">' . \Fmt::currency($property->after_repair_value) . '</td></tr>';
                }
                $html .= '</table>';
                // Comp table
                $html .= '<h2>Comparable Sales</h2>';
                $html .= '<table style="width:100%; border-collapse:collapse; margin-bottom:20px;">';
                $html .= '<tr style="background:#f5f5f5;"><th style="padding:8px; border:1px solid #ddd;">Address</th><th style="padding:8px; border:1px solid #ddd;">Sold Price</th><th style="padding:8px; border:1px solid #ddd;">Sq Ft</th><th style="padding:8px; border:1px solid #ddd;">$/Sq Ft</th><th style="padding:8px; border:1px solid #ddd;">Sold Date</th></tr>';
                foreach ($comps as $comp) {
                    $ppsf = $comp->sold_price && $comp->square_footage ? round($comp->sold_price / $comp->square_footage, 2) : 'N/A';
                    $html .= '<tr>';
                    $html .= '<td style="padding:8px; border:1px solid #ddd;">' . e($comp->address ?? 'N/A') . '</td>';
                    $html .= '<td style="padding:8px; border:1px solid #ddd;">' . ($comp->sold_price ? \Fmt::currency($comp->sold_price) : 'N/A') . '</td>';
                    $html .= '<td style="padding:8px; border:1px solid #ddd;">' . ($comp->square_footage ? number_format($comp->square_footage) : 'N/A') . '</td>';
                    $html .= '<td style="padding:8px; border:1px solid #ddd;">' . (is_numeric($ppsf) ? \Fmt::currency($ppsf) : 'N/A') . '</td>';
                    $html .= '<td style="padding:8px; border:1px solid #ddd;">' . ($comp->sold_date ? \Fmt::date($comp->sold_date) : 'N/A') . '</td>';
                    $html .= '</tr>';
                }
                $html .= '</table>';
            }
        }
        // Economics
        $html .= '<h2>Deal Economics</h2>';
        $html .= '<table style="width:100%; border-collapse:collapse; margin-bottom:20px;">';
        $html .= '<tr><td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Contract Price</td><td style="padding:8px; border:1px solid #ddd;">' . ($deal->contract_price ? \Fmt::currency($deal->contract_price) : 'N/A') . '</td></tr>';
        if ($property && $property->repair_estimate) {
            $html .= '<tr><td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Estimated Repairs</td><td style="padding:8px; border:1px solid #ddd;">' . \Fmt::currency($property->repair_estimate) . '</td></tr>';
        }
        if ($deal->assignment_fee) {
            $html .= '<tr><td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Assignment Fee</td><td style="padding:8px; border:1px solid #ddd;">' . \Fmt::currency($deal->assignment_fee) . '</td></tr>';
        }
        if ($property && $property->after_repair_value && $deal->contract_price && $property->repair_estimate) {
            $spread = $property->after_repair_value - $deal->contract_price - $property->repair_estimate - ($deal->assignment_fee ?? 0);
            $html .= '<tr><td style="padding:8px; border:1px solid #ddd; font-weight:bold;">Investor Spread</td><td style="padding:8px; border:1px solid #ddd;">' . \Fmt::currency($spread) . '</td></tr>';
        }
        $html .= '</table>';
        $html .= '</div>';
        $printHtml = app(\App\Services\DocumentMergeService::class)->generatePrintHtml($html, 'Investor Packet — ' . ($property->address ?? $deal->title), auth()->user()->tenant->name);
        return response($printHtml);
    }
}
