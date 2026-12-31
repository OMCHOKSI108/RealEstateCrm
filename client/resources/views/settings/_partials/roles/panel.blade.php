<div class="row row-deck row-cards mb-4">
        @foreach($roles as $role)
        <div class="col-sm-6 col-lg-4">
            <div class="card {{ $selectedRole && $selectedRole->id === $role->id ? 'border-primary' : '' }}">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <span class="avatar avatar-sm rounded {{ $role->is_system ? 'bg-blue-lt text-blue' : 'bg-green-lt text-green' }} me-3">
                            @if($role->name === 'admin')
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" /><path d="M12 12l8 -4.5" /><path d="M12 12l0 9" /><path d="M12 12l-8 -4.5" /></svg>
                            @elseif($role->name === 'field_scout')
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" /><path d="M12 9l-2 4h4l-2 4" /></svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
                            @endif
                        </span>
                        <div class="flex-fill">
                            <div class="fw-bold">{{ __($role->display_name ?? ucwords(str_replace('_', ' ', $role->name))) }}</div>
                            <div class="text-secondary small">
                                @if($role->is_system)
                                    {{ __('System role') }}
                                @else
                                    {{ __('Custom role') }}
                                @endif
                            </div>
                        </div>
                        @if(!$role->is_system && $role->users->count() === 0)
                        <div class="dropdown">
                            <a href="#" class="btn btn-ghost-secondary btn-icon btn-sm" data-bs-toggle="dropdown" aria-label="{{ __('Options') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /><path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /><path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /></svg>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <form method="POST" action="{{ route('settings.deleteRole', $role) }}" onsubmit="return confirm('{{ __('Delete this role? This cannot be undone.') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon text-danger" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>
                                        {{ __('Delete Role') }}
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="row g-2 align-items-center mb-3">
                        <div class="col-auto">
                            <span class="text-secondary small">{{ __('Members') }}</span>
                        </div>
                        <div class="col-auto">
                            @if($role->users->count() > 0)
                                <div class="avatar-list avatar-list-stacked">
                                    @foreach($role->users->take(5) as $user)
                                    <span class="avatar avatar-xs rounded-circle" title="{{ $user->name }}" data-bs-toggle="tooltip">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                                    @endforeach
                                    @if($role->users->count() > 5)
                                    <span class="avatar avatar-xs rounded-circle">+{{ $role->users->count() - 5 }}</span>
                                    @endif
                                </div>
                            @else
                                <span class="text-secondary small">{{ __('No users') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="mb-3">
                        @php
                            $permCount = $role->name === 'admin' ? $permissions->count() : $role->permissions->count();
                            $permTotal = $permissions->count();
                            $permPct = $permTotal > 0 ? round(($permCount / $permTotal) * 100) : 0;
                        @endphp
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-secondary small">{{ __('Permissions') }}</span>
                            <span class="text-secondary small">{{ $permCount }} / {{ $permTotal }}</span>
                        </div>
                        <div class="progress progress-sm">
                            <div class="progress-bar {{ $role->name === 'admin' ? 'bg-blue' : ($permPct > 60 ? 'bg-green' : ($permPct > 30 ? 'bg-yellow' : 'bg-orange')) }}" style="width: {{ $permPct }}%" role="progressbar" aria-valuenow="{{ $permPct }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $permPct }}% {{ __('permissions') }}"></div>
                        </div>
                    </div>
                    @if($role->name === 'admin')
                        <div class="text-secondary small">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-lock-open" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 11m0 2a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2z" /><path d="M12 16m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /><path d="M8 11v-5a4 4 0 0 1 8 0" /></svg>
                            {{ __('Full access — cannot be restricted') }}
                        </div>
                    @else
                        <a href="{{ route('settings.roles', ['role' => $role->id]) }}" class="btn btn-outline-primary w-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-settings" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" /><path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /></svg>
                            {{ __('Edit Permissions') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>