<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title">{{ __('Merge Field Reference') }}</h3>
        <div class="card-actions">
            <a class="btn btn-ghost-secondary btn-sm" data-bs-toggle="collapse" href="#merge-fields-ref">{{ __('Toggle') }}</a>
        </div>
    </div>
    <div class="collapse" id="merge-fields-ref">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <h4>{{ __('Lead Fields') }}</h4>
                    <code class="d-block mb-1">@{{first_name}}</code>
                    <code class="d-block mb-1">@{{last_name}}</code>
                    <code class="d-block mb-1">@{{full_name}}</code>
                    <code class="d-block mb-1">@{{email}}</code>
                    <code class="d-block mb-1">@{{phone}}</code>
                    <code class="d-block mb-1">@{{status}}</code>
                    <code class="d-block mb-1">@{{lead_source}}</code>
                    <code class="d-block mb-1">@{{motivation_score}}</code>
                </div>
                <div class="col-md-4">
                    <h4>{{ __('Property Fields') }}</h4>
                    <code class="d-block mb-1">@{{property.address}}</code>
                    <code class="d-block mb-1">@{{property.city}}</code>
                    <code class="d-block mb-1">@{{property.state}}</code>
                    <code class="d-block mb-1">@{{property.zip_code}}</code>
                    <code class="d-block mb-1">@{{property.property_type}}</code>
                    <code class="d-block mb-1">@{{property.estimated_value}}</code>
                    @if(($businessMode ?? 'wholesale') === 'realestate')
                    <code class="d-block mb-1">@{{property.list_price}}</code>
                    <code class="d-block mb-1">@{{property.listing_status}}</code>
                    @endif
                </div>
                <div class="col-md-4">
                    <h4>{{ $modeTerms['deal_label'] ?? __('Deal') }} {{ __('Fields') }}</h4>
                    <code class="d-block mb-1">@{{title}}</code>
                    <code class="d-block mb-1">@{{stage}}</code>
                    <code class="d-block mb-1">@{{contract_price}}</code>
                    @if(($businessMode ?? 'wholesale') === 'realestate')
                    <code class="d-block mb-1">@{{total_commission}}</code>
                    <code class="d-block mb-1">@{{mls_number}}</code>
                    @else
                    <code class="d-block mb-1">@{{assignment_fee}}</code>
                    @endif
                    <code class="d-block mb-1">@{{lead.first_name}}</code>
                    <code class="d-block mb-1">@{{lead.full_name}}</code>
                </div>
            </div>
        </div>
    </div>
</div>