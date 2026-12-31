<div class="card" id="permission-editor">
        <div class="card-header">
            <h3 class="card-title">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-shield-check me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M11.46 20.846a12 12 0 0 1 -7.96 -14.846a12 12 0 0 0 8.5 -3a12 12 0 0 0 8.5 3a12 12 0 0 1 -.09 7.06" /><path d="M15 19l2 2l4 -4" /></svg>
                {{ __('Editing permissions for: :role', ['role' => __($selectedRole->display_name)]) }}
            </h3>
            <div class="card-actions">
                @if($selectedRole->is_system)
                    <span class="badge bg-blue-lt">{{ __('System Role') }}</span>
                @else
                    <span class="badge bg-green-lt">{{ __('Custom Role') }}</span>
                @endif
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('settings.updateRolePermissions', $selectedRole) }}" id="permissionsForm">
                @csrf
                @method('PUT')

                @php
                    $groupDescriptions = [
                        'leads' => __('Control access to lead records, imports, and exports'),
                        'properties' => __('Control access to property records and submissions'),
                        'deals' => __('Control access to the deal pipeline and documents'),
                        'buyers' => __('Control access to the buyer database and matching'),
                        'calendar' => __('Control access to the calendar view'),
                        'reports' => __('Control access to reports and analytics'),
                        'sequences' => __('Control access to drip sequences'),
                        'lists' => __('Control access to lists, tags, and imports'),
                        'settings' => __('Control access to system settings and team management'),
                        'profile' => __('Control access to user profile settings'),
                    ];
                @endphp

                @foreach($permissionGroups as $group => $groupPermissions)
                <div class="permission-group mb-4 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div>
                            <h4 class="mb-0">{{ __(ucwords($group)) }}</h4>
                            @if(isset($groupDescriptions[$group]))
                                <small class="text-secondary">{{ $groupDescriptions[$group] }}</small>
                            @endif
                        </div>
                        <div>
                            <a href="#" class="btn btn-ghost-secondary btn-sm toggle-group-btn" data-group="{{ $group }}">
                                {{ __('Toggle all') }}
                            </a>
                        </div>
                    </div>
                    <div class="row g-2">
                        @foreach($groupPermissions as $permission)
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <label class="form-check form-switch ps-0">
                                <span class="form-check-label me-auto">{{ __($permission->display_name) }}</span>
                                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" class="form-check-input ms-2 perm-checkbox" data-group="{{ $group }}" {{ $selectedRole->permissions->contains('id', $permission->id) ? 'checked' : '' }}>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach

                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                    <div class="text-secondary" id="permissionCount">
                        <span id="checkedCount">{{ $selectedRole->permissions->count() }}</span> / {{ $permissions->count() }} {{ __('permissions enabled') }}
                    </div>
                    <div>
                        <a href="{{ route('settings.roles') }}" class="btn btn-ghost-secondary me-2">{{ __('Cancel') }}</a>
                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-device-floppy" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2" /><path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" /><path d="M14 4l0 4l-6 0l0 -4" /></svg>
                            {{ __('Save Permissions') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>