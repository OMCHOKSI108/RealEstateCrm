{{-- Buyer POF & Verification + Score Card --}}
{{-- Include: @include('buyers._verification_card', ['buyer' => $buyer]) --}}

@php
    $buyerScore = $buyer->buyer_score ?? 0;
    $transactions = $buyer->transactions ?? collect();

    if ($buyerScore >= 61) {
        $scoreColor = '#2fb344';
        $scoreBg = 'bg-green-lt';
        $scoreLabel = __('Excellent');
    } elseif ($buyerScore >= 31) {
        $scoreColor = '#f59f00';
        $scoreBg = 'bg-yellow-lt';
        $scoreLabel = __('Moderate');
    } else {
        $scoreColor = '#d63939';
        $scoreBg = 'bg-red-lt';
        $scoreLabel = __('Low');
    }
@endphp

@include('buyers._partials._verification_card.btn-buyer-risk-ai')
@include('buyers._partials._verification_card.remove-pof-form')
@include('buyers._partials._verification_card.add-transaction-form')

{{-- AI Risk Assessment Modal --}}
@if(auth()->user()->tenant->ai_enabled)
@include('buyers._partials._verification_card.buyer-risk-ai-modal')
@endif

@push('scripts')
@include('buyers._partials._verification_card.ai-risk-assessment')
@endpush
