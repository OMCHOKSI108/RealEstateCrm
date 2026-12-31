<div class="tab-pane" id="tab-webhooks">
                <h4 class="mb-3">{{ __('Outbound Webhooks') }}</h4>
                <p class="text-secondary mb-3">{{ __('Webhooks send HTTP POST requests to external URLs when events occur in your CRM.') }}</p>

                @if($webhooks->count() > 0)
                <div class="table-responsive mb-4">
                    <table class="table table-vcenter">
                        <thead>
                            <tr>
                                <th>{{ __('URL') }}</th>
                                <th>{{ __('Events') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Last Triggered') }}</th>
                                <th>{{ __('Failures') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($webhooks as $webhook)
                            <tr>
                                <td>
                                    <div class="text-truncate" style="max-width: 250px;" title="{{ $webhook->url }}">{{ $webhook->url }}</div>
                                    @if($webhook->description)
                                        <small class="text-secondary">{{ $webhook->description }}</small>
                                    @endif
                                </td>
                                <td>
                                    @foreach($webhook->events as $ev)
                                        <span class="badge bg-azure-lt me-1 mb-1">{{ $ev === '*' ? __('All Events') : $ev }}</span>
                                    @endforeach
                                </td>
                                <td>
                                    @if($webhook->is_active && $webhook->failure_count > 5)
                                        <span class="badge bg-yellow-lt">{{ __('Degraded') }}</span>
                                    @elseif($webhook->is_active)
                                        <span class="badge bg-green-lt">{{ __('Active') }}</span>
                                    @else
                                        <span class="badge bg-red-lt">{{ __('Disabled') }}</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $webhook->last_triggered_at ? $webhook->last_triggered_at->diffForHumans() : __('Never') }}
                                </td>
                                <td>
                                    @if($webhook->failure_count > 5)
                                        <span class="text-warning fw-bold">{{ $webhook->failure_count }}</span>
                                    @elseif($webhook->failure_count > 0)
                                        <span class="text-secondary">{{ $webhook->failure_count }}</span>
                                    @else
                                        <span class="text-success">0</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <form action="{{ route('settings.toggleWebhook', $webhook) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $webhook->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                                {{ $webhook->is_active ? __('Disable') : __('Enable') }}
                                            </button>
                                        </form>
                                        <form action="{{ route('settings.destroyWebhook', $webhook) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('Delete this webhook?') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('Delete') }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty mb-4">
                    <p class="empty-title">{{ __('No webhooks configured') }}</p>
                    <p class="empty-subtitle text-secondary">{{ __('Add a webhook below to start sending event notifications to external services.') }}</p>
                </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Add Webhook') }}</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('settings.storeWebhook') }}" method="POST">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-md-8">
                                    <label class="form-label">{{ __('Endpoint URL') }}</label>
                                    <input type="url" name="url" class="form-control" placeholder="https://example.com/webhook" required maxlength="500">
                                    <small class="form-hint">{{ __('The URL that will receive HTTP POST requests.') }}</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">{{ __('Secret (optional)') }}</label>
                                    <input type="text" name="secret" class="form-control" placeholder="{{ __('HMAC signing secret') }}" maxlength="100">
                                    <small class="form-hint">{{ __('Used to sign payloads via X-Webhook-Signature header.') }}</small>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('Description (optional)') }}</label>
                                <input type="text" name="description" class="form-control" placeholder="{{ __('e.g., Zapier integration, Slack notifications') }}" maxlength="255">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('Events') }}</label>
                                <div class="row">
                                    <div class="col-md-3 mb-2">
                                        <label class="form-check">
                                            <input class="form-check-input" type="checkbox" name="events[]" value="*" id="webhook-all-events">
                                            <span class="form-check-label fw-bold">{{ __('All Events (*)') }}</span>
                                        </label>
                                    </div>
                                    @php
                                        $webhookEvents = [
                                            'lead.created' => __('Lead Created'),
                                            'lead.updated' => __('Lead Updated'),
                                            'lead.status_changed' => __('Lead Status Changed'),
                                            'deal.stage_changed' => __('Deal Stage Changed'),
                                            'activity.logged' => __('Activity Logged'),
                                            'buyer.notified' => __('Buyer Notified'),
                                            'sequence.step_executed' => __('Sequence Step Executed'),
                                        ];
                                    @endphp
                                    @foreach($webhookEvents as $eventKey => $eventLabel)
                                    <div class="col-md-3 mb-2">
                                        <label class="form-check">
                                            <input class="form-check-input webhook-event-checkbox" type="checkbox" name="events[]" value="{{ $eventKey }}">
                                            <span class="form-check-label">{{ $eventLabel }}</span>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                {{ __('Add Webhook') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>