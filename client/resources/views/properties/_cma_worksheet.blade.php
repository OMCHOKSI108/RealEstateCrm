{{-- Comparable Market Analysis (CMA) Worksheet Card --}}
{{-- Include: @include('properties._cma_worksheet', ['property' => $property]) --}}

@php
    $comps = \App\Models\ComparableSale::where('property_id', $property->id)->orderBy('sale_date', 'desc')->get();
    $adjustedPrices = $comps->pluck('adjusted_price')->filter();
    $compCount = $adjustedPrices->count();
    $avgAdjusted = $compCount > 0 ? $adjustedPrices->avg() : 0;
    $medianAdjusted = 0;
    if ($compCount > 0) {
        $sorted = $adjustedPrices->sort()->values();
        if ($compCount % 2 === 0) {
            $medianAdjusted = ($sorted[$compCount / 2 - 1] + $sorted[$compCount / 2]) / 2;
        } else {
            $medianAdjusted = $sorted[intdiv($compCount, 2)];
        }
    }

    // Price per sqft: avg adjusted_price / avg sqft of comps (only if sqft data available)
    $compSqfts = $comps->pluck('sqft')->filter();
    $avgSqft = $compSqfts->count() > 0 ? $compSqfts->avg() : 0;
    $pricePerSqft = ($avgSqft > 0 && $avgAdjusted > 0) ? $avgAdjusted / $avgSqft : 0;

    // Suggested list price range: median -3% to +3%
    $suggestedLow = $compCount > 0 ? $medianAdjusted * 0.97 : 0;
    $suggestedHigh = $compCount > 0 ? $medianAdjusted * 1.03 : 0;

    // Price positioning badge
    $listPrice = (float) ($property->list_price ?? $property->asking_price ?? 0);
    $pricePosition = null;
    if ($listPrice > 0 && $compCount > 0) {
        if ($listPrice >= $suggestedLow && $listPrice <= $suggestedHigh) {
            $pricePosition = 'competitive';
        } elseif ($listPrice > $suggestedHigh) {
            $pricePosition = 'premium';
        } else {
            $pricePosition = 'below_market';
        }
    }
@endphp

{{-- CMA Summary Card --}}
@include('properties._partials._cma_worksheet.arv-ai-btn')

{{-- Comparable Sales Table --}}
@include('properties._partials._cma_worksheet.comp-id')

{{-- Add Comparable Sale Form --}}
@include('properties._partials._cma_worksheet.add-comp-card')

@if(auth()->user()->tenant->ai_enabled)
{{-- AI Market Analysis Modal --}}
@include('properties._partials._cma_worksheet.arv-ai-modal')
@endif

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.44.0/dist/apexcharts.min.js"></script>
@include('properties._partials._cma_worksheet.script')
@endpush
