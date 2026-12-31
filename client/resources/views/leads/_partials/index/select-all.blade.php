<div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th class="w-1"><input type="checkbox" id="select-all" class="form-check-input" aria-label="{{ __('Select all leads') }}"></th>
                    <th class="w-1"><a href="{{ $sortUrl('id') }}" class="text-reset text-decoration-none d-inline-flex align-items-center">{{ __('ID') }}{!! $sortArrow('id') !!}</a></th>
                    <th><a href="{{ $sortUrl('first_name') }}" class="text-reset text-decoration-none d-inline-flex align-items-center">{{ __('Name') }}{!! $sortArrow('first_name') !!}</a></th>
                    <th>{{ __('Phone') }}</th>
                    <th><a href="{{ $sortUrl('lead_source') }}" class="text-reset text-decoration-none d-inline-flex align-items-center">{{ __('Source') }}{!! $sortArrow('lead_source') !!}</a></th>
                    <th><a href="{{ $sortUrl('status') }}" class="text-reset text-decoration-none d-inline-flex align-items-center">{{ __('Status') }}{!! $sortArrow('status') !!}</a></th>
                    <th><a href="{{ $sortUrl('temperature') }}" class="text-reset text-decoration-none d-inline-flex align-items-center">{{ __('Temp') }}{!! $sortArrow('temperature') !!}</a></th>
                    @if(($businessMode ?? 'wholesale') === 'wholesale')
                    <th><a href="{{ $sortUrl('motivation_score') }}" class="text-reset text-decoration-none d-inline-flex align-items-center">{{ __('Score') }}{!! $sortArrow('motivation_score') !!}</a></th>
                    @endif
                    <th>{{ __('Agent') }}</th>
                    <th><a href="{{ $sortUrl('created_at') }}" class="text-reset text-decoration-none d-inline-flex align-items-center">{{ __('Date Added') }}{!! $sortArrow('created_at') !!}</a></th>
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                <tr>
                    <td><input type="checkbox" class="form-check-input lead-checkbox" value="{{ $lead->id }}" aria-label="{{ __('Select') }} {{ $lead->full_name }}"></td>
                    <td class="text-secondary">{{ $lead->id }}</td>
                    <td>
                        <a href="{{ route('leads.show', $lead) }}" class="d-inline-flex align-items-center"><x-person-avatar :person="$lead" />{{ $lead->full_name }}</a>
                        @if($lead->do_not_contact)
                            <span class="badge bg-red-lt ms-1">{{ __('DNC') }}</span>
                        @endif
                        @if(($businessMode ?? 'wholesale') === 'wholesale' && ($lead->lists_count ?? 0) >= 3)
                            <span class="badge bg-purple-lt ms-1">{{ __('Stacked') }}</span>
                        @endif
                    </td>
                    <td class="text-secondary">@if($lead->phone)<a href="tel:{{ $lead->phone }}" class="text-reset text-decoration-none">{{ $lead->phone }}</a>@else - @endif</td>
                    <td>
                        @php
                            $sourceColors = [
                                'referral' => 'bg-green-lt',
                                'open_house' => 'bg-teal-lt',
                                'sign_call' => 'bg-orange-lt',
                                'zillow' => 'bg-blue-lt',
                                'realtor_com' => 'bg-red-lt',
                                'sphere' => 'bg-cyan-lt',
                                'past_client' => 'bg-purple-lt',
                                'social_media' => 'bg-pink-lt',
                                'website' => 'bg-indigo-lt',
                                'driving_for_dollars' => 'bg-orange-lt',
                                'direct_mail' => 'bg-green-lt',
                                'cold_calling' => 'bg-cyan-lt',
                                'bandit_sign' => 'bg-yellow-lt',
                                'mls' => 'bg-red-lt',
                                'auction' => 'bg-purple-lt',
                                'other' => 'bg-secondary-lt',
                            ];
                        @endphp
                        <span class="badge {{ $sourceColors[$lead->lead_source] ?? 'bg-blue-lt' }}">{{ __(ucwords(str_replace('_', ' ', $lead->lead_source))) }}</span>
                    </td>
                    <td>
                        <select class="form-select form-select-sm status-select crm-pipeline-label" data-pipeline-status="{{ $lead->status }}" data-lead-id="{{ $lead->id }}" aria-label="{{ __('Status for') }} {{ $lead->full_name }}" style="width: auto; min-width: 120px;">
                            @foreach(\App\Services\CustomFieldService::getOptions('lead_status') as $val => $label)
                                <option value="{{ $val }}" {{ $lead->status == $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        @php
                            $tempColors = ['hot' => 'bg-red-lt', 'warm' => 'bg-yellow-lt', 'cold' => 'bg-azure-lt'];
                        @endphp
                        <span class="badge {{ $tempColors[$lead->temperature] ?? 'bg-secondary-lt' }}">@if($lead->temperature === 'hot')<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12c2-2.96 0-7-1-8 0 3.038-1.773 4.741-3 6-1.226 1.26-2 3.24-2 5a6 6 0 1 0 12 0c0-1.532-1.056-3.94-2-5-1.786 3-2.791 3-4 2z"/></svg>@elseif($lead->temperature === 'warm')<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="4"/><path d="M3 12h1m8-9v1m8 8h1m-9 8v1m-6.4-15.4l.7.7m12.1-.7l-.7.7m0 11.4l.7.7m-12.1-.7l-.7.7"/></svg>@elseif($lead->temperature === 'cold')<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 4l2 1l2-1"/><path d="M12 2v6.5l3 1.72"/><path d="M17.928 6.268l.134 2.232l1.866 1.232"/><path d="M20.66 7l-5.629 3.25l.01 3.458"/><path d="M19.928 14.268l-1.866 1.232l-.134 2.232"/><path d="M20.66 17l-5.629-3.25l-2.99 1.738"/><path d="M14 20l-2-1l-2 1"/><path d="M12 22v-6.5l-3-1.72"/><path d="M6.072 17.732l-.134-2.232l-1.866-1.232"/><path d="M3.34 17l5.629-3.25l-.01-3.458"/><path d="M4.072 9.732l1.866-1.232l.134-2.232"/><path d="M3.34 7l5.629 3.25l2.99-1.738"/></svg>@endif {{ __(ucfirst($lead->temperature)) }}</span>
                    </td>
                    @if(($businessMode ?? 'wholesale') === 'wholesale')
                    <td>
                        @php $ms = $lead->motivation_score ?? 0; @endphp
                        <span class="{{ $ms >= 70 ? 'badge bg-green-lt' : ($ms >= 40 ? 'badge bg-yellow-lt' : 'text-secondary') }}" title="{{ __('System') }}">@if($ms >= 70)<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="12" height="12" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg> @elseif($ms >= 40)<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="12" height="12" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12h14"/></svg> @endif{{ $ms }}</span>
                        @if($lead->ai_motivation_score !== null)
                            <span class="badge bg-purple-lt ms-1" title="{{ __('AI') }}">{{ $lead->ai_motivation_score }}</span>
                        @endif
                    </td>
                    @endif
                    <td class="text-secondary">{{ $lead->agent->name ?? '-' }}</td>
                    <td class="text-secondary">{{ $lead->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-ghost-secondary btn-icon" data-bs-toggle="dropdown" aria-label="{{ __('Actions for') }} {{ $lead->full_name }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" aria-hidden="true"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/><circle cx="12" cy="5" r="1"/></svg>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="{{ route('leads.show', $lead) }}">{{ __('View') }}</a>
                                <a class="dropdown-item" href="{{ route('leads.edit', $lead) }}">{{ __('Edit') }}</a>
                                <form method="POST" action="{{ route('leads.destroy', $lead) }}" onsubmit="return confirm('{{ __('Delete this lead?') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger">{{ __('Delete') }}</button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center py-4">
                        @if(request()->hasAny(['search', 'source', 'status', 'temperature', 'agent_id', 'stacked', 'dnc']))
                            <div class="text-secondary mb-2">{{ __('No leads match your current filters.') }}</div>
                            <a href="{{ route('leads.index') }}" class="btn btn-sm btn-outline-secondary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"/><path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"/></svg>
                                {{ __('Clear Filters') }}
                            </a>
                        @else
                            <div class="mb-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg text-secondary mb-2" width="40" height="40" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/></svg>
                            </div>
                            <div class="text-secondary mb-2">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('No leads yet. Add your first inquiry or client!') : __('No leads yet. Start building your pipeline!') }}</div>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('leads.create') }}" class="btn btn-sm btn-primary">{{ __('Add Lead') }}</a>
                                @if(($businessMode ?? 'wholesale') === 'wholesale')
                                <a href="{{ route('lists.create') }}" class="btn btn-sm btn-outline-secondary">{{ __('Import CSV') }}</a>
                                @endif
                            </div>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>