<div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4.876 13.61a4 4 0 1 0 6.124 3.39h6"/><path d="M15.066 20.502a4 4 0 1 0 1.934 -7.502c-.344 0 -.678 .045 -1 .126"/><path d="M12 8a4 4 0 1 0 -1.936 7.498"/></svg>
                    {{ __('How Webhooks Work') }}
                </h3>
            </div>
            <div class="card-body">
                <p>{{ __('RRRGroupCRM webhooks send real-time HTTP POST requests to URLs you configure whenever specific events occur in your CRM. This allows you to connect RRRGroupCRM to thousands of external services.') }}</p>

                <div class="row g-3 mt-2">
                    <div class="col-md-4">
                        <div class="card card-sm bg-azure-lt border-0">
                            <div class="card-body">
                                <h4 class="mb-1">{{ __('1. Configure') }}</h4>
                                <p class="text-secondary small mb-0">{{ __('Add a webhook URL in Settings > Webhooks and select which events to listen for.') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-sm bg-azure-lt border-0">
                            <div class="card-body">
                                <h4 class="mb-1">{{ __('2. Event Fires') }}</h4>
                                <p class="text-secondary small mb-0">{{ __('When the event occurs (e.g., new lead created), RRRGroupCRM sends a JSON POST request to your URL.') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-sm bg-azure-lt border-0">
                            <div class="card-body">
                                <h4 class="mb-1">{{ __('3. Process') }}</h4>
                                <p class="text-secondary small mb-0">{{ __('Your service receives the payload and takes action (add to spreadsheet, send Slack message, etc.).') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-3">
                    <h4>{{ __('Security') }}</h4>
                    <p class="text-secondary mb-0">{{ __('All webhook payloads can be signed with HMAC-SHA256 using a shared secret. The signature is sent in the') }} <code>X-Webhook-Signature</code> {{ __('header, allowing you to verify the request came from RRRGroupCRM.') }}</p>
                </div>
            </div>
        </div>