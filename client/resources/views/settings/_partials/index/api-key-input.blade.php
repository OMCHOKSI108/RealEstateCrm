<div class="row row-cards">
                    <div class="col-md-8">
                        {{-- API Key --}}
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">{{ __('API Key') }}</h5>
                                    <div class="d-flex gap-2">
                                        @if($tenant->api_key)
                                        <form method="POST" action="{{ route('settings.toggleApi') }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm {{ $tenant->api_enabled ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                                {{ $tenant->api_enabled ? __('Disable API') : __('Enable API') }}
                                            </button>
                                        </form>
                                        @endif
                                        <form method="POST" action="{{ route('settings.generateApiKey') }}" class="d-inline" onsubmit="return {{ $tenant->api_key ? "confirm('" . __('This will invalidate the current key. Continue?') . "')" : 'true' }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                {{ $tenant->api_key ? __('Regenerate Key') : __('Generate API Key') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                @if($tenant->api_key)
                                    <div class="mb-2">
                                        <span class="badge {{ $tenant->api_enabled ? 'bg-green-lt' : 'bg-red-lt' }} mb-2">
                                            {{ $tenant->api_enabled ? __('Active') : __('Disabled') }}
                                        </span>
                                    </div>
                                    <div class="input-group">
                                        <input type="text" class="form-control font-monospace" value="{{ $tenant->api_key }}" id="api-key-input" readonly>
                                        <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('api-key-input').value); this.textContent='{{ __('Copied!') }}'; setTimeout(() => this.textContent='{{ __('Copy') }}', 2000);">{{ __('Copy') }}</button>
                                    </div>
                                    <small class="form-hint">{{ __('Keep this secret. Anyone with this key can create leads in your account.') }}</small>
                                @else
                                    <p class="text-secondary">{{ __('No API key generated yet. Click "Generate API Key" to get started.') }}</p>
                                @endif
                            </div>
                        </div>

                        {{-- Web Form --}}
                        @if($tenant->api_key && $tenant->api_enabled)
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="mb-2">{{ __('Embeddable Web Form') }}</h5>
                                <p class="text-secondary">{{ __('A ready-to-use lead capture form. Share the link or embed it on your landing pages.') }}</p>
                                @php $formUrl = route('forms.show', $tenant->api_key); @endphp
                                <div class="mb-3">
                                    <label class="form-label">{{ __('Direct Link') }}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control font-monospace" value="{{ $formUrl }}" id="form-url-input" readonly style="font-size: 0.8rem;">
                                        <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('form-url-input').value); this.textContent='{{ __('Copied!') }}'; setTimeout(() => this.textContent='{{ __('Copy') }}', 2000);">{{ __('Copy') }}</button>
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label">{{ __('Embed Code (iframe)') }}</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control font-monospace" value='<iframe src="{{ $formUrl }}" width="100%" height="500" frameborder="0"></iframe>' id="embed-code-input" readonly style="font-size: 0.8rem;">
                                        <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('embed-code-input').value); this.textContent='{{ __('Copied!') }}'; setTimeout(() => this.textContent='{{ __('Copy') }}', 2000);">{{ __('Copy') }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- API Docs --}}
                        @if($tenant->api_key)
                        <div class="card">
                            <div class="card-body">
                                <h5 class="mb-3">{{ __('API Reference') }}</h5>

                                <h6>{{ __('Authentication') }}</h6>
                                <p class="text-secondary">{{ __('Pass your API key via the') }} <code>X-API-Key</code> {{ __('header.') }}</p>
                                <pre class="p-3 bg-dark text-light rounded mb-3" style="font-size: 0.8rem;"><code>X-API-Key: {{ Str::limit($tenant->api_key, 16, '...') }}
Content-Type: application/json</code></pre>

                                @php $base = url('/api/v1'); @endphp

                                <div class="table-responsive">
                                    <table class="table table-vcenter table-sm">
                                        <thead>
                                            <tr><th>{{ __('Method') }}</th><th>{{ __('Endpoint') }}</th><th>{{ __('Description') }}</th></tr>
                                        </thead>
                                        <tbody>
                                            <tr class="table-active"><td colspan="3"><strong>Leads</strong></td></tr>
                                            <tr><td><span class="badge bg-blue-lt">GET</span></td><td><code>/api/v1/leads</code></td><td>List leads. Filters: <code>status</code>, <code>source</code>, <code>since</code></td></tr>
                                            <tr><td><span class="badge bg-green-lt">POST</span></td><td><code>/api/v1/leads</code></td><td>Create lead + optional property. Supports UTM tracking, auto source detection, duplicate check</td></tr>
                                            <tr><td><span class="badge bg-blue-lt">GET</span></td><td><code>/api/v1/leads/{id}</code></td><td>Get single lead with property</td></tr>
                                            <tr><td><span class="badge bg-yellow-lt">PUT</span></td><td><code>/api/v1/leads/{id}</code></td><td>Update lead fields (status, temperature, notes, etc.)</td></tr>

                                            <tr class="table-active"><td colspan="3"><strong>Deals</strong></td></tr>
                                            <tr><td><span class="badge bg-blue-lt">GET</span></td><td><code>/api/v1/deals</code></td><td>List deals. Filters: <code>stage</code>, <code>agent_id</code>, <code>since</code></td></tr>
                                            <tr><td><span class="badge bg-green-lt">POST</span></td><td><code>/api/v1/deals</code></td><td>Create deal (requires <code>lead_id</code>)</td></tr>
                                            <tr><td><span class="badge bg-blue-lt">GET</span></td><td><code>/api/v1/deals/stages</code></td><td>List all pipeline stages</td></tr>
                                            <tr><td><span class="badge bg-blue-lt">GET</span></td><td><code>/api/v1/deals/{id}</code></td><td>Get deal with lead, property, documents, buyer matches</td></tr>
                                            <tr><td><span class="badge bg-yellow-lt">PUT</span></td><td><code>/api/v1/deals/{id}</code></td><td>Update deal (change stage triggers events + buyer matching)</td></tr>

                                            <tr class="table-active"><td colspan="3"><strong>{{ $businessMode === 'realestate' ? __('Clients') : __('Buyers') }}</strong></td></tr>
                                            <tr><td><span class="badge bg-blue-lt">GET</span></td><td><code>/api/v1/buyers</code></td><td>{{ $businessMode === 'realestate' ? __('List clients. Filters:') : __('List buyers. Filters:') }} <code>search</code>, <code>state</code></td></tr>
                                            <tr><td><span class="badge bg-green-lt">POST</span></td><td><code>/api/v1/buyers</code></td><td>{{ $businessMode === 'realestate' ? __('Create client with preferences. Duplicate check by email') : __('Create buyer with preferences. Duplicate check by email') }}</td></tr>
                                            <tr><td><span class="badge bg-blue-lt">GET</span></td><td><code>/api/v1/buyers/{id}</code></td><td>{{ $businessMode === 'realestate' ? __('Get client with deal matches') : __('Get buyer with deal matches') }}</td></tr>
                                            <tr><td><span class="badge bg-yellow-lt">PUT</span></td><td><code>/api/v1/buyers/{id}</code></td><td>{{ $businessMode === 'realestate' ? __('Update client details and preferences') : __('Update buyer details and preferences') }}</td></tr>

                                            <tr class="table-active"><td colspan="3"><strong>Properties</strong></td></tr>
                                            <tr><td><span class="badge bg-blue-lt">GET</span></td><td><code>/api/v1/properties</code></td><td>List properties. Filters: <code>search</code>, <code>property_type</code>, <code>state</code>, <code>zip_code</code></td></tr>
                                            <tr><td><span class="badge bg-green-lt">POST</span></td><td><code>/api/v1/properties</code></td><td>{{ $businessMode === 'realestate' ? __('Create property record') : __('Create property with auto MAO calculation') }}</td></tr>
                                            <tr><td><span class="badge bg-blue-lt">GET</span></td><td><code>/api/v1/properties/{id}</code></td><td>{{ __('Get property with lead') }}</td></tr>
                                            <tr><td><span class="badge bg-yellow-lt">PUT</span></td><td><code>/api/v1/properties/{id}</code></td><td>{{ $businessMode === 'realestate' ? __('Update property details') : __('Update property (recalculates MAO)') }}</td></tr>

                                            <tr class="table-active"><td colspan="3"><strong>Activities</strong></td></tr>
                                            <tr><td><span class="badge bg-blue-lt">GET</span></td><td><code>/api/v1/activities</code></td><td>List activities. Filters: <code>lead_id</code>, <code>type</code>, <code>agent_id</code>, <code>since</code></td></tr>
                                            <tr><td><span class="badge bg-green-lt">POST</span></td><td><code>/api/v1/activities</code></td><td>Log activity (call, SMS, etc.) for a lead</td></tr>

                                            <tr class="table-active"><td colspan="3"><strong>Stats</strong></td></tr>
                                            <tr><td><span class="badge bg-blue-lt">GET</span></td><td><code>/api/v1/stats</code></td><td>KPIs, pipeline breakdown, lead sources, 6-month trends</td></tr>
                                        </tbody>
                                    </table>
                                </div>

                                <hr>
                                <h6>Example: Create a Lead</h6>
                                <pre class="p-3 bg-dark text-light rounded mb-3" style="font-size: 0.8rem; overflow-x: auto;"><code>POST {{ $base }}/leads

{
  "first_name": "John",
  "last_name": "Smith",
  "phone": "555-123-4567",
  "email": "john@example.com",
  "source": "ppc",
  "property_address": "123 Main St",
  "property_city": "Dallas",
  "property_state": "TX",
  "property_zip": "75001",
  "utm_source": "google",
  "utm_campaign": "dallas-distressed"
}</code></pre>

                                <h6>Example: Log Activity from Dialer</h6>
                                <pre class="p-3 bg-dark text-light rounded mb-3" style="font-size: 0.8rem; overflow-x: auto;"><code>POST {{ $base }}/activities

{
  "lead_id": 42,
  "type": "call",
  "subject": "Outbound call",
  "body": "Spoke with owner, interested in selling. Follow up Friday.",
  "logged_at": "2026-03-10T14:30:00"
}</code></pre>

                                <h6>Example: Move Deal Stage</h6>
                                <pre class="p-3 bg-dark text-light rounded mb-3" style="font-size: 0.8rem; overflow-x: auto;"><code>PUT {{ $base }}/deals/5

{ "stage": "under_contract", "contract_price": 85000 }</code></pre>

                                <h6 class="mt-3">{{ __('Zapier / Make Setup') }}</h6>
                                <p class="text-secondary">Use a "Webhooks by Zapier" action with method <strong>POST</strong>, URL <code>{{ $base }}/leads</code>, and header <code>X-API-Key: YOUR_KEY</code>. Map fields from your trigger (Google Ads, Facebook Lead Ads, CallRail, etc.).</p>

                                <h6 class="mt-3">{{ __('Notes') }}</h6>
                                <ul class="text-secondary">
                                    <li><strong>Pagination:</strong> All list endpoints return paginated results. Use <code>per_page</code> (default 25) and <code>page</code> params.</li>
                                    <li><strong>Duplicates:</strong> Lead and buyer creation checks for existing phone/email and returns the existing record.</li>
                                    <li><strong>Stage changes:</strong> Updating a deal's stage triggers activity logging, event hooks, and {{ $businessMode === 'realestate' ? __('client matching') : __('buyer matching (on dispositions)') }}.</li>
                                    <li><strong>Source resolution:</strong> <code>source</code> field > <code>utm_source</code> mapping > falls back to "api".</li>
                                </ul>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>