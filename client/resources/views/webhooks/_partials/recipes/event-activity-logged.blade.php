<div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#event-activity-logged">
                                <span class="badge bg-yellow-lt me-2">activity.logged</span>
                                {{ __('Fired when an activity is logged on a lead or deal') }}
                            </button>
                        </h2>
                        <div id="event-activity-logged" class="accordion-collapse collapse" data-bs-parent="#events-accordion">
                            <div class="accordion-body">
                                <p class="text-secondary">{{ __('Triggered when a call, meeting, email, or other activity is recorded.') }}</p>
                                <pre class="bg-dark text-light p-3 rounded"><code>{
  "event": "activity.logged",
  "timestamp": "2026-03-15T18:00:00Z",
  "data": {
    "id": 4321,
    "type": "phone_call",
    "description": "Discussed property condition and timeline",
    "lead_id": 1234,
    "deal_id": null,
    "agent": "Jane Doe",
    "created_at": "2026-03-15T18:00:00Z"
  }
}</code></pre>
                            </div>
                        </div>
                    </div>