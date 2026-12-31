<div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#event-deal-stage">
                                <span class="badge bg-green-lt me-2">deal.stage_changed</span>
                                {{ __('Fired when a deal moves to a new pipeline stage') }}
                            </button>
                        </h2>
                        <div id="event-deal-stage" class="accordion-collapse collapse" data-bs-parent="#events-accordion">
                            <div class="accordion-body">
                                <p class="text-secondary">{{ __('Triggered when a deal advances or regresses through pipeline stages.') }}</p>
                                <pre class="bg-dark text-light p-3 rounded"><code>@if(($businessMode ?? 'wholesale') === 'realestate'){
  "event": "deal.stage_changed",
  "timestamp": "2026-03-15T16:00:00Z",
  "data": {
    "id": 567,
    "title": "123 Main St - Smith",
    "old_stage": "active_listing",
    "new_stage": "offer_received",
    "contract_price": 425000.00,
    "total_commission": 12750.00,
    "lead": {
      "id": 1234,
      "full_name": "John Smith"
    }
  }
}@else{
  "event": "deal.stage_changed",
  "timestamp": "2026-03-15T16:00:00Z",
  "data": {
    "id": 567,
    "title": "123 Main St - Smith",
    "old_stage": "under_contract",
    "new_stage": "dispositions",
    "contract_price": 150000.00,
    "assignment_fee": 12000.00,
    "lead": {
      "id": 1234,
      "full_name": "John Smith"
    }
  }
}@endif</code></pre>
                            </div>
                        </div>
                    </div>