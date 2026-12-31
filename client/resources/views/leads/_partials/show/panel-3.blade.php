<div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Contact Details') : __('Lead Information') }}</h3>
                <div class="card-actions">
                    <a href="{{ route('leads.edit', $lead) }}" class="btn btn-outline-primary btn-sm">{{ __('Edit') }}</a>
                </div>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Lead ID') }}</div>
                        <div class="datagrid-content"><code>#{{ $lead->id }}</code></div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Name') }}</div>
                        <div class="datagrid-content">{{ $lead->full_name }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Phone') }}</div>
                        <div class="datagrid-content">
                            @if($lead->phone)
                                <a href="tel:{{ $lead->phone }}" class="text-reset">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/></svg>
                                    {{ $lead->phone }}
                                </a>
                            @else
                                -
                            @endif
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Email') }}</div>
                        <div class="datagrid-content">
                            @if($lead->email)
                                <a href="#" class="text-reset" data-bs-toggle="modal" data-bs-target="#sendEmailModal">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/></svg>
                                    {{ $lead->email }}
                                </a>
                            @else
                                -
                            @endif
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Source') }}</div>
                        <div class="datagrid-content">
                            @php
                                $sourceColors = [
                                    'referral' => 'bg-green-lt', 'open_house' => 'bg-teal-lt', 'sign_call' => 'bg-orange-lt',
                                    'zillow' => 'bg-blue-lt', 'realtor_com' => 'bg-red-lt', 'sphere' => 'bg-cyan-lt',
                                    'past_client' => 'bg-purple-lt', 'social_media' => 'bg-pink-lt', 'website' => 'bg-indigo-lt',
                                    'driving_for_dollars' => 'bg-orange-lt', 'direct_mail' => 'bg-green-lt',
                                    'cold_calling' => 'bg-cyan-lt', 'bandit_sign' => 'bg-yellow-lt',
                                    'mls' => 'bg-red-lt', 'auction' => 'bg-purple-lt',
                                ];
                            @endphp
                            <span class="badge {{ $sourceColors[$lead->lead_source] ?? 'bg-blue-lt' }}">{{ __(ucwords(str_replace('_', ' ', $lead->lead_source))) }}</span>
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Status') }}</div>
                        <div class="datagrid-content">
                            <span class="badge crm-pipeline-badge" data-pipeline-status="{{ $lead->status }}">{{ __(ucwords(str_replace('_', ' ', $lead->status))) }}</span>
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Temperature') }}</div>
                        <div class="datagrid-content">
                            @php $tempColors = ['hot' => 'crm-hot-lead', 'warm' => 'bg-yellow-lt', 'cold' => 'bg-azure-lt']; @endphp
                            <span class="badge {{ $tempColors[$lead->temperature] ?? 'bg-secondary-lt' }}">@if($lead->temperature === 'hot')<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12c2-2.96 0-7-1-8 0 3.038-1.773 4.741-3 6-1.226 1.26-2 3.24-2 5a6 6 0 1 0 12 0c0-1.532-1.056-3.94-2-5-1.786 3-2.791 3-4 2z"/></svg>@elseif($lead->temperature === 'warm')<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="4"/><path d="M3 12h1m8-9v1m8 8h1m-9 8v1m-6.4-15.4l.7.7m12.1-.7l-.7.7m0 11.4l.7.7m-12.1-.7l-.7.7"/></svg>@elseif($lead->temperature === 'cold')<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 4l2 1l2-1"/><path d="M12 2v6.5l3 1.72"/><path d="M17.928 6.268l.134 2.232l1.866 1.232"/><path d="M20.66 7l-5.629 3.25l.01 3.458"/><path d="M19.928 14.268l-1.866 1.232l-.134 2.232"/><path d="M20.66 17l-5.629-3.25l-2.99 1.738"/><path d="M14 20l-2-1l-2 1"/><path d="M12 22v-6.5l-3-1.72"/><path d="M6.072 17.732l-.134-2.232l-1.866-1.232"/><path d="M3.34 17l5.629-3.25l-.01-3.458"/><path d="M4.072 9.732l1.866-1.232l.134-2.232"/><path d="M3.34 7l5.629 3.25l2.99-1.738"/></svg>@endif {{ __(ucfirst($lead->temperature)) }}</span>
                            @if(($businessMode ?? 'wholesale') === 'realestate' && $lead->contact_type)
                            <span class="badge bg-cyan-lt">{{ __(ucwords(str_replace('_', ' ', $lead->contact_type))) }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Assigned Agent') }}</div>
                        <div class="datagrid-content">{{ $lead->agent->name ?? '-' }}</div>
                    </div>
                    @if(($businessMode ?? 'wholesale') === 'wholesale')
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Motivation Score') }}</div>
                        <div class="datagrid-content">
                            @php $ms = $lead->motivation_score ?? 0; @endphp
                            <span class="badge {{ $ms >= 70 ? 'bg-green-lt' : ($ms >= 40 ? 'bg-yellow-lt' : 'bg-secondary-lt') }}" title="{{ __('Automated score from lead data, list stacking, and engagement') }}">
                                {{ $ms }}/100
                            </span>
                            @if($lead->ai_motivation_score !== null)
                                @php $ai = $lead->ai_motivation_score; @endphp
                                <span class="badge {{ $ai >= 70 ? 'bg-purple-lt' : ($ai >= 40 ? 'bg-purple-lt' : 'bg-purple-lt') }} ms-1" title="{{ __('AI assessment score') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="12" height="12" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                                    {{ $ai }}/100
                                </span>
                            @endif
                        </div>
                    </div>
                    @endif
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('DNC') }}</div>
                        <div class="datagrid-content">
                            @if($lead->do_not_contact)
                                <span class="badge bg-red-lt">{{ __('Do Not Contact') }}</span>
                            @else
                                <span class="badge bg-green-lt">{{ __('OK to Contact') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Lists') }}</div>
                        <div class="datagrid-content">
                            @if($lead->lists->count())
                                @foreach($lead->lists as $list)
                                    <a href="{{ route('lists.show', $list) }}" class="badge bg-cyan-lt text-decoration-none me-1">{{ $list->name }}</a>
                                @endforeach
                            @else
                                <span class="text-secondary">{{ __('None') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Created') }}</div>
                        <div class="datagrid-content">{{ $lead->created_at->format('M d, Y') }}</div>
                    </div>
                </div>
                @if($lead->notes)
                <div class="mt-3">
                    <h4>{{ __('Notes') }}</h4>
                    <p>{{ $lead->notes }}</p>
                </div>
                @endif

                @php
                    $customFieldDefs = \App\Models\CustomFieldDefinition::forEntity('lead');
                    $cfValues = $lead->custom_fields ?? [];
                @endphp
                @if($customFieldDefs->count() && !empty($cfValues))
                <div class="mt-3">
                    <h4>{{ __('Additional Information') }}</h4>
                    <div class="datagrid">
                        @foreach($customFieldDefs as $cfd)
                            @if(isset($cfValues[$cfd->slug]) && $cfValues[$cfd->slug] !== '' && $cfValues[$cfd->slug] !== '0')
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __($cfd->name) }}</div>
                                <div class="datagrid-content">
                                    @if($cfd->field_type === 'checkbox')
                                        {{ $cfValues[$cfd->slug] ? __('Yes') : __('No') }}
                                    @else
                                        {{ $cfValues[$cfd->slug] }}
                                    @endif
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>