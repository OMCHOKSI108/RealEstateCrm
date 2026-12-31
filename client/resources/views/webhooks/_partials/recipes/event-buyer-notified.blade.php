<div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#event-buyer-notified">
                                <span class="badge bg-purple-lt me-2">buyer.notified</span>
                                {{ __('Fired when a buyer is notified about a matching deal') }}
                            </button>
                        </h2>
                        <div id="event-buyer-notified" class="accordion-collapse collapse" data-bs-parent="#events-accordion">
                            <div class="accordion-body">
                                <p class="text-secondary">{{ __('Triggered when a buyer match notification is sent for a deal.') }}</p>
                                <pre class="bg-dark text-light p-3 rounded"><code>{
  "event": "buyer.notified",
  "timestamp": "2026-03-15T17:00:00Z",
  "data": {
    "buyer": {
      "id": 89,
      "full_name": "Acme Investments",
      "email": "deals@acme.com"
    },
    "deal": {
      "id": 567,
      "title": "123 Main St - Smith",
      "contract_price": 150000.00
    }
  }
}</code></pre>
                            </div>
                        </div>
                    </div>