<div class="col-lg-4">
        {{-- Quick Setup --}}
        <div class="card mb-4">
            <div class="card-body text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg mb-3 text-primary" width="48" height="48" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4.876 13.61a4 4 0 1 0 6.124 3.39h6"/><path d="M15.066 20.502a4 4 0 1 0 1.934 -7.502c-.344 0 -.678 .045 -1 .126"/><path d="M12 8a4 4 0 1 0 -1.936 7.498"/></svg>
                <h3>{{ __('Ready to set up a webhook?') }}</h3>
                <p class="text-secondary">{{ __('Configure your webhook endpoints in Settings.') }}</p>
                <a href="{{ route('settings.index', ['tab' => 'webhooks']) }}" class="btn btn-primary">
                    {{ __('Go to Webhook Settings') }}
                </a>
            </div>
        </div>

        {{-- Tips --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">{{ __('Tips & Best Practices') }}</h3>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <strong>{{ __('Always set a secret') }}</strong>
                        <p class="text-secondary small mb-0">{{ __('HMAC signing prevents unauthorized requests to your webhook endpoint.') }}</p>
                    </li>
                    <li class="mb-3">
                        <strong>{{ __('Respond quickly') }}</strong>
                        <p class="text-secondary small mb-0">{{ __('Return a 200 response within 10 seconds. Process data asynchronously if needed.') }}</p>
                    </li>
                    <li class="mb-3">
                        <strong>{{ __('Handle retries') }}</strong>
                        <p class="text-secondary small mb-0">{{ __('RRRGroupCRM retries failed webhooks up to 3 times with exponential backoff. Make your handler idempotent.') }}</p>
                    </li>
                    <li class="mb-3">
                        <strong>{{ __('Monitor failures') }}</strong>
                        <p class="text-secondary small mb-0">{{ __('Webhooks auto-disable after 10 consecutive failures. Check the Settings page for failure counts.') }}</p>
                    </li>
                    <li>
                        <strong>{{ __('Use specific events') }}</strong>
                        <p class="text-secondary small mb-0">{{ __('Subscribe only to events you need. Using "All Events" can generate high traffic.') }}</p>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Supported Services --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('Works With') }}</h3>
            </div>
            <div class="card-body">
                <p class="text-secondary small">{{ __('RRRGroupCRM webhooks are standard HTTP POST requests, compatible with any service that accepts webhooks:') }}</p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-blue-lt">Zapier</span>
                    <span class="badge bg-blue-lt">Make</span>
                    <span class="badge bg-blue-lt">n8n</span>
                    <span class="badge bg-blue-lt">Pabbly</span>
                    <span class="badge bg-blue-lt">Slack</span>
                    <span class="badge bg-blue-lt">Discord</span>
                    <span class="badge bg-blue-lt">Google Sheets</span>
                    <span class="badge bg-blue-lt">Airtable</span>
                    <span class="badge bg-blue-lt">HubSpot</span>
                    <span class="badge bg-blue-lt">Salesforce</span>
                    <span class="badge bg-blue-lt">Mailchimp</span>
                    <span class="badge bg-blue-lt">ActiveCampaign</span>
                    <span class="badge bg-blue-lt">Twilio</span>
                    <span class="badge bg-blue-lt">AWS Lambda</span>
                    <span class="badge bg-blue-lt">{{ __('Any HTTP endpoint') }}</span>
                </div>
            </div>
        </div>
    </div>