<div class="card mb-3" id="property-section">
    <div class="card-header">
        <h3 class="card-title">{{ __('Property Details') }}</h3>
        <div class="card-actions">
            <a class="btn btn-ghost-secondary btn-sm" data-bs-toggle="collapse" href="#section-property" aria-expanded="true" aria-label="{{ __('Toggle section') }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="6 9 12 15 18 9"/></svg>
            </a>
        </div>
    </div>
    <div class="card-body collapse show" id="section-property">
        @if($lead->property)
        @include('leads._partials._property_form.lead-property-id')
        @endif
        @include('leads._partials._property_form.property-form')
    </div>
</div>

@if(($businessMode ?? 'wholesale') === 'wholesale')
@push('scripts')
@include('leads._partials._property_form.calculatemao')
@endpush
@endif
