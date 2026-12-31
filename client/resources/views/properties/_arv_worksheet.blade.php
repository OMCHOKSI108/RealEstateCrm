{{-- Comps / ARV Worksheet Card --}}
{{-- Include: @include('properties._arv_worksheet', ['property' => $property]) --}}

@php
    $comps = \App\Models\ComparableSale::where('property_id', $property->id)->orderBy('sale_date', 'desc')->get();
    $adjustedPrices = $comps->pluck('adjusted_price')->filter();
    $compCount = $adjustedPrices->count();
    $avgArv = $compCount > 0 ? $adjustedPrices->avg() : 0;
    $medianArv = 0;
    if ($compCount > 0) {
        $sorted = $adjustedPrices->sort()->values();
        if ($compCount % 2 === 0) {
            $medianArv = ($sorted[$compCount / 2 - 1] + $sorted[$compCount / 2]) / 2;
        } else {
            $medianArv = $sorted[intdiv($compCount, 2)];
        }
    }
    $repairEstimate = (float) ($property->repair_estimate ?? 0);
    $mao70 = $compCount > 0 ? ($avgArv * 0.70) - $repairEstimate : 0;
    $mao75 = $compCount > 0 ? ($avgArv * 0.75) - $repairEstimate : 0;
    $askingPrice = (float) ($property->asking_price ?? 0);
    $isGoodDeal = $askingPrice > 0 && $mao70 > 0 && $askingPrice < $mao70;
@endphp

{{-- ARV Summary Card --}}
@include('properties._partials._arv_worksheet.arv-ai-btn')

{{-- Comparable Sales Table --}}
@include('properties._partials._arv_worksheet.comp-id')

{{-- Add Comparable Sale Form --}}
@include('properties._partials._arv_worksheet.add-comp-card')

@if(auth()->user()->tenant->ai_enabled)
{{-- AI ARV Analysis Modal --}}
@include('properties._partials._arv_worksheet.arv-ai-modal')
@endif

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.44.0/dist/apexcharts.min.js"></script>
@include('properties._partials._arv_worksheet.script')
@endpush
