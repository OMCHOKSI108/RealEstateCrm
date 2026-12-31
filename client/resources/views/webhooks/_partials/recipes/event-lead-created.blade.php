<div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#event-lead-created">
                                <span class="badge bg-blue-lt me-2">lead.created</span>
                                {{ __('Fired when a new lead is added to the CRM') }}
                            </button>
                        </h2>
                        <div id="event-lead-created" class="accordion-collapse collapse" data-bs-parent="#events-accordion">
                            <div class="accordion-body">
                                <p class="text-secondary">{{ __('Triggered when a lead is created manually, via import, API, or web form.') }}</p>
                                <pre class="bg-dark text-light p-3 rounded"><code>{
  "event": "lead.created",
  "timestamp": "2026-03-15T14:30:00Z",
  "data": {
    "id": 1234,
    "first_name": "John",
    "last_name": "Smith",
    "email": "john@example.com",
    "phone": "+1-555-0100",
    "status": "new",
    "temperature": "warm",
    "lead_source": "website",
    "motivation_score": 65,
    "property": {
      "address": "123 Main St",
      "city": "Miami",
      "state": "FL",
      "zip_code": "33101",
      "property_type": "single_family"
    }
  }
}</code></pre>
                            </div>
                        </div>
                    </div>