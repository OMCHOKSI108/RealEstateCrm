<div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#event-lead-updated">
                                <span class="badge bg-blue-lt me-2">lead.updated</span>
                                {{ __('Fired when a lead record is modified') }}
                            </button>
                        </h2>
                        <div id="event-lead-updated" class="accordion-collapse collapse" data-bs-parent="#events-accordion">
                            <div class="accordion-body">
                                <p class="text-secondary">{{ __('Triggered when any lead field is updated (contact info, status, notes, etc.).') }}</p>
                                <pre class="bg-dark text-light p-3 rounded"><code>{
  "event": "lead.updated",
  "timestamp": "2026-03-15T14:35:00Z",
  "data": {
    "id": 1234,
    "first_name": "John",
    "last_name": "Smith",
    "email": "john@example.com",
    "phone": "+1-555-0100",
    "status": "contacted",
    "temperature": "hot",
    "changed_fields": ["status", "temperature"]
  }
}</code></pre>
                            </div>
                        </div>
                    </div>