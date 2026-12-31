<div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3l8 4.5v9l-8 4.5l-8 -4.5v-9l8 -4.5"/><path d="M12 12l8 -4.5"/><path d="M12 12v9"/><path d="M12 12l-8 -4.5"/></svg>
                    {{ __('Make (Integromat) Recipes') }}
                </h3>
            </div>
            <div class="card-body">
                <p class="text-secondary">{{ __('Make (formerly Integromat) offers powerful visual automation with branching logic, routers, and error handling. Use the "Webhooks" module to receive RRRGroupCRM events.') }}</p>

                <div class="accordion" id="make-accordion">
                    {{-- Make: Google Sheets --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#make-sheets">
                                <strong>{{ __('RRRGroupCRM -> Google Sheets (via Make)') }}</strong>
                                <span class="ms-2 text-secondary small">{{ __('Log leads with advanced filtering') }}</span>
                            </button>
                        </h2>
                        <div id="make-sheets" class="accordion-collapse collapse" data-bs-parent="#make-accordion">
                            <div class="accordion-body">
                                <ol class="mb-0">
                                    <li class="mb-2">
                                        <strong>{{ __('Create a new Scenario') }}</strong> {{ __('at') }} <a href="https://www.make.com" target="_blank" rel="noopener">make.com</a>
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Add Webhook module:') }}</strong> {{ __('Choose "Webhooks" > "Custom webhook". Click "Add" to create a new webhook and copy the URL.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Add webhook in RRRGroupCRM:') }}</strong> {{ __('Paste the Make webhook URL in') }}
                                        <a href="{{ route('settings.index', ['tab' => 'webhooks']) }}">{{ __('Settings') }} > {{ __('Webhooks') }}</a>
                                        {{ __('with') }} <code>lead.created</code> {{ __('event.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Determine data structure:') }}</strong> {{ __('Create a test lead in RRRGroupCRM, then click "Re-determine data structure" in Make.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Add a Router (optional):') }}</strong> {{ __('Route leads to different sheets based on temperature (hot/warm/cold) or property type.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Add Google Sheets module:') }}</strong> {{ __('Choose "Add a Row". Connect your Google account and map the fields.') }}
                                    </li>
                                    <li>
                                        <strong>{{ __('Activate the scenario!') }}</strong> {{ __('Set the scheduling to "Immediately" for real-time processing.') }}
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    {{-- Make: Multi-action --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#make-multi">
                                <strong>{{ __('Multi-Action: Slack + CRM + Sheet') }}</strong>
                                <span class="ms-2 text-secondary small">{{ __('Process deal changes with Router') }}</span>
                            </button>
                        </h2>
                        <div id="make-multi" class="accordion-collapse collapse" data-bs-parent="#make-accordion">
                            <div class="accordion-body">
                                <ol class="mb-0">
                                    <li class="mb-2">
                                        <strong>{{ __('Webhook trigger:') }}</strong> {{ __('Set up a "Custom webhook" and register it with the') }} <code>deal.stage_changed</code> {{ __('event.') }}
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Add a Router module') }}</strong> {{ __('to branch the scenario:') }}
                                        <ul class="mt-1">
                                            <li><strong>{{ __('Branch 1 (Always):') }}</strong> {{ __('Slack > Send Message to #deals channel') }}</li>
                                            <li><strong>{{ __('Branch 2 (Filter: stage = closing):') }}</strong> {{ __('Google Calendar > Create Event') }}</li>
                                            <li><strong>{{ __('Branch 3 (Filter: stage = closed_won):') }}</strong> {{ __('Google Sheets > Add Row to "Closed Deals" sheet') }}</li>
                                        </ul>
                                    </li>
                                    <li class="mb-2">
                                        <strong>{{ __('Set filters on each branch:') }}</strong> {{ __('Click the filter icon between the Router and each module to set conditions.') }}
                                    </li>
                                    <li>
                                        <strong>{{ __('Activate!') }}</strong> {{ __('One webhook triggers multiple actions based on deal stage.') }}
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>