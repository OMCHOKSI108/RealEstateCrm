<div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#event-sequence-step">
                                <span class="badge bg-orange-lt me-2">sequence.step_executed</span>
                                {{ __('Fired when an automated sequence step runs') }}
                            </button>
                        </h2>
                        <div id="event-sequence-step" class="accordion-collapse collapse" data-bs-parent="#events-accordion">
                            <div class="accordion-body">
                                <p class="text-secondary">{{ __('Triggered when an email or action is sent/executed as part of a drip sequence.') }}</p>
                                <pre class="bg-dark text-light p-3 rounded"><code>{
  "event": "sequence.step_executed",
  "timestamp": "2026-03-15T09:00:00Z",
  "data": {
    "sequence_id": 12,
    "sequence_name": "New Lead Follow-Up",
    "step_number": 3,
    "step_type": "email",
    "lead_id": 1234,
    "lead_name": "John Smith",
    "status": "sent"
  }
}</code></pre>
                            </div>
                        </div>
                    </div>