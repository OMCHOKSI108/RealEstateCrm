<div class="card-body">
                <p class="text-secondary">{{ __('Zapier connects RRRGroupCRM to 6,000+ apps. Use the "Webhooks by Zapier" trigger to receive events from RRRGroupCRM.') }}</p>

                <div class="accordion" id="zapier-accordion">
                    {{-- Google Sheets --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#zapier-sheets">
                                <strong>{{ __('RRRGroupCRM -> Google Sheets') }}</strong>
                                <span class="ms-2 text-secondary small">{{ __('Log new leads to a spreadsheet') }}</span>
                            </button>
                        </h2>
                        <div id="zapier-sheets" class="accordion-collapse collapse" data-bs-parent="#zapier-accordion">
                            <div class="accordion-body">
                                <ol class="mb-0">
                                    <li class="mb-2">
                                        <strong>{{ __('Create a new Zap') }}</strong> {{ __('at') }} <a href="https://zapier.com" target="_blank" rel="noopener">zapier.com</a>
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Trigger:') }}</strong> {{ __('Choose "Webhooks by Zapier" and select "Catch Hook" as the trigger event.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Copy the webhook URL') }}</strong> {{ __('that Zapier provides (looks like') }} <code>https://hooks.zapier.com/hooks/catch/...</code>)
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('In RRRGroupCRM:') }}</strong> {{ __('Go to') }}
                                        <a href="{{ route('settings.index', ['tab' => 'webhooks']) }}">{{ __('Settings') }} > {{ __('Webhooks') }}</a>
                                        {{ __('and add a new webhook with the Zapier URL. Select the') }} <code>lead.created</code> {{ __('event.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Test:') }}</strong> {{ __('Create a test lead in RRRGroupCRM, then click "Test trigger" in Zapier to verify data is received.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Action:') }}</strong> {{ __('Choose "Google Sheets" and select "Create Spreadsheet Row". Connect your Google account.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Map fields:') }}</strong> {{ __('Map the webhook data to spreadsheet columns:') }}
                                        <ul class="mt-1">
                                            <li><code>data.first_name</code> &rarr; {{ __('First Name column') }}</li>
                                            <li><code>data.last_name</code> &rarr; {{ __('Last Name column') }}</li>
                                            <li><code>data.email</code> &rarr; {{ __('Email column') }}</li>
                                            <li><code>data.phone</code> &rarr; {{ __('Phone column') }}</li>
                                            <li><code>data.status</code> &rarr; {{ __('Status column') }}</li>
                                            <li><code>data.property.address</code> &rarr; {{ __('Property Address column') }}</li>
                                        </ul>
                                    </li>
                                    <li>
                                        <strong>{{ __('Turn on the Zap!') }}</strong> {{ __('New leads will automatically appear in your Google Sheet.') }}
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    {{-- Slack --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#zapier-slack">
                                <strong>{{ __('RRRGroupCRM -> Slack') }}</strong>
                                <span class="ms-2 text-secondary small">{{ __('Get notified of deal stage changes') }}</span>
                            </button>
                        </h2>
                        <div id="zapier-slack" class="accordion-collapse collapse" data-bs-parent="#zapier-accordion">
                            <div class="accordion-body">
                                <ol class="mb-0">
                                    <li class="mb-2">
                                        <strong>{{ __('Create a new Zap') }}</strong> {{ __('at') }} <a href="https://zapier.com" target="_blank" rel="noopener">zapier.com</a>
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Trigger:') }}</strong> {{ __('Choose "Webhooks by Zapier" > "Catch Hook".') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Copy the webhook URL') }}</strong> {{ __('and add it in RRRGroupCRM') }}
                                        (<a href="{{ route('settings.index', ['tab' => 'webhooks']) }}">{{ __('Settings') }} > {{ __('Webhooks') }}</a>)
                                        {{ __('with the') }} <code>deal.stage_changed</code> {{ __('event selected.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Action:') }}</strong> {{ __('Choose "Slack" > "Send Channel Message". Connect your Slack workspace.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Configure message:') }}</strong> {{ __('Select the channel and build your message template:') }}
                                        <div class="bg-light p-2 rounded mt-1">
                                            <code>Deal "{{'{{'}}data.title{{'}}'}}" moved to {{'{{'}}data.new_stage{{'}}'}} (was {{'{{'}}data.old_stage{{'}}'}}). Contract price: ${{'{{'}}data.contract_price{{'}}'}}</code>
                                        </div>
                                    </li>
                                    <li>
                                        <strong>{{ __('Turn on the Zap!') }}</strong> {{ __('Your team will get Slack notifications for every deal stage change.') }}
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    {{-- Mailchimp --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#zapier-mailchimp">
                                <strong>{{ __('RRRGroupCRM -> Mailchimp') }}</strong>
                                <span class="ms-2 text-secondary small">{{ __('Add new leads to an email list') }}</span>
                            </button>
                        </h2>
                        <div id="zapier-mailchimp" class="accordion-collapse collapse" data-bs-parent="#zapier-accordion">
                            <div class="accordion-body">
                                <ol class="mb-0">
                                    <li class="mb-2">
                                        <strong>{{ __('Create a new Zap') }}</strong> {{ __('with "Webhooks by Zapier" > "Catch Hook" trigger.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Add webhook in RRRGroupCRM') }}</strong> {{ __('with the') }} <code>lead.created</code> {{ __('event.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Action:') }}</strong> {{ __('Choose "Mailchimp" > "Add/Update Subscriber". Connect your Mailchimp account.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Map fields:') }}</strong>
                                        <ul class="mt-1">
                                            <li><code>data.email</code> &rarr; {{ __('Email Address') }}</li>
                                            <li><code>data.first_name</code> &rarr; {{ __('First Name (FNAME)') }}</li>
                                            <li><code>data.last_name</code> &rarr; {{ __('Last Name (LNAME)') }}</li>
                                        </ul>
                                    </li>
                                    <li>
                                        <strong>{{ __('Optionally add a Filter step') }}</strong> {{ __('before the Mailchimp action to only add leads with valid email addresses.') }}
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    {{-- Google Calendar --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#zapier-calendar">
                                <strong>{{ __('RRRGroupCRM -> Google Calendar') }}</strong>
                                <span class="ms-2 text-secondary small">{{ __('Create events for deal closings') }}</span>
                            </button>
                        </h2>
                        <div id="zapier-calendar" class="accordion-collapse collapse" data-bs-parent="#zapier-accordion">
                            <div class="accordion-body">
                                <ol class="mb-0">
                                    <li class="mb-2">
                                        <strong>{{ __('Create a new Zap') }}</strong> {{ __('with "Webhooks by Zapier" > "Catch Hook" trigger.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Add webhook in RRRGroupCRM') }}</strong> {{ __('with the') }} <code>deal.stage_changed</code> {{ __('event.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Add a Filter step:') }}</strong> {{ __('Only continue if') }} <code>data.new_stage</code> {{ __('equals') }} <code>closing</code>.
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Action:') }}</strong> {{ __('Choose "Google Calendar" > "Create Detailed Event".') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Configure:') }}</strong>
                                        <ul class="mt-1">
                                            <li>{{ __('Summary:') }} <code>{{ __('Closing:') }} {{'{{'}}data.title{{'}}'}}</code></li>
                                            <li>{{ __('Description:') }} <code>{{ __('Contract Price: $') }}{{'{{'}}data.contract_price{{'}}'}}</code></li>
                                            <li>{{ __('Start Date/Time: Use the closing_date from the payload if available') }}</li>
                                        </ul>
                                    </li>
                                    <li>
                                        <strong>{{ __('Turn on the Zap!') }}</strong> {{ __('Closing events will auto-populate on your Google Calendar.') }}
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>