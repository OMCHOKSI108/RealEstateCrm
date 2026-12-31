<div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#event-lead-status">
                                <span class="badge bg-blue-lt me-2">lead.status_changed</span>
                                {{ __('Fired when a lead status transitions') }}
                            </button>
                        </h2>
                        <div id="event-lead-status" class="accordion-collapse collapse" data-bs-parent="#events-accordion">
                            <div class="accordion-body">
                                <p class="text-secondary">{{ __('Triggered specifically when the lead status field changes, with both old and new values.') }}</p>
                                <pre class="bg-dark text-light p-3 rounded"><code>{
  "event": "lead.status_changed",
  "timestamp": "2026-03-15T15:00:00Z",
  "data": {
    "id": 1234,
    "full_name": "John Smith",
    "old_status": "new",
    "new_status": "contacted",
    "agent": "Jane Doe"
  }
}</code></pre>
                            </div>
                        </div>
                    </div>