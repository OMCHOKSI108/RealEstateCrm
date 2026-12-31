<div class="tab-pane" id="tab-team">
                <h4 class="mb-3">{{ __('Add Team Member') }}</h4>
                <form action="{{ route('settings.inviteAgent') }}" method="POST" class="row g-2 mb-4">
                    @csrf
                    <div class="col-md-3">
                        <input type="text" name="name" class="form-control" placeholder="{{ __('Full Name') }}" required>
                    </div>
                    <div class="col-md-3">
                        <input type="email" name="email" class="form-control" placeholder="{{ __('Email') }}" required>
                    </div>
                    <div class="col-md-2">
                        <input type="password" name="password" class="form-control" placeholder="{{ __('Password') }}" required minlength="8">
                    </div>
                    <div class="col-md-2">
                        <select name="role_id" class="form-select" required>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ __(ucwords(str_replace('_', ' ', $role->name))) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">{{ __('Add') }}</button>
                    </div>
                </form>
                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <h4 class="mb-3">{{ __('Team Members') }}</h4>
                <div class="table-responsive">
                    <table class="table table-vcenter">
                        <thead>
                            <tr><th>{{ __('Name') }}</th><th>{{ __('Email') }}</th><th>{{ __('Role') }}</th><th>{{ __('Status') }}</th><th>{{ __('2FA') }}</th><th>{{ __('Actions') }}</th></tr>
                        </thead>
                        <tbody>
                            @foreach($agents as $agent)
                            <tr>
                                <td><span class="d-inline-flex align-items-center"><x-person-avatar :person="$agent" />{{ $agent->name }}</span></td>
                                <td>{{ $agent->email }}</td>
                                <td><span class="badge bg-blue-lt">{{ __(ucwords(str_replace('_', ' ', $agent->role->name ?? '-'))) }}</span></td>
                                <td>
                                    <span class="badge {{ $agent->is_active ? 'bg-green-lt' : 'bg-red-lt' }}">
                                        {{ $agent->is_active ? __('Active') : __('Inactive') }}
                                    </span>
                                </td>
                                <td>
                                    @if($agent->two_factor_enabled)
                                        <span class="badge bg-green-lt">{{ __('Enabled') }}</span>
                                    @else
                                        <span class="badge bg-secondary-lt">{{ __('Off') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('settings.toggleAgent', $agent) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $agent->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                            {{ $agent->is_active ? __('Deactivate') : __('Activate') }}
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#impersonateModal{{ $agent->id }}">
                                        {{ __('Impersonate') }}
                                    </button>
                                    <div class="modal fade" id="impersonateModal{{ $agent->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-sm">
                                            <form method="POST" action="{{ route('settings.impersonate', $agent) }}">
                                                @csrf
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">{{ __('Confirm Impersonation') }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p class="text-secondary">{{ __('Enter your password to impersonate :name.', ['name' => $agent->name]) }}</p>
                                                        <input type="password" name="password" class="form-control" placeholder="{{ __('Your password') }}" required autofocus>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                                        <button type="submit" class="btn btn-warning">{{ __('Impersonate') }}</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    @if($agent->two_factor_enabled)
                                        <form method="POST" action="{{ route('settings.reset2fa', $agent) }}" class="d-inline" onsubmit="return confirm('{{ __('Reset 2FA for :name? They will need to set it up again.', ['name' => $agent->name]) }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                {{ __('Reset 2FA') }}
                                            </button>
                                        </form>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteMemberModal{{ $agent->id }}">
                                        {{ __('Delete') }}
                                    </button>
                                    <div class="modal fade" id="deleteMemberModal{{ $agent->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form method="POST" action="{{ route('settings.destroyAgent', $agent) }}">
                                                @csrf
                                                @method('DELETE')
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">{{ __('Delete :name', ['name' => $agent->name]) }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p class="text-secondary">
                                                            {{ __('This permanently removes the account and frees :email for reuse.', ['email' => $agent->email]) }}
                                                        </p>
                                                        <label class="form-label required">{{ __('Reassign their leads, deals, tasks and activities to') }}</label>
                                                        <select name="reassign_to" class="form-select" required>
                                                            <option value="">{{ __('Select a team member...') }}</option>
                                                            @foreach($reassignTargets->where('id', '!=', $agent->id) as $target)
                                                                <option value="{{ $target->id }}" {{ $target->id === auth()->id() ? 'selected' : '' }}>
                                                                    {{ $target->name }}{{ $target->id === auth()->id() ? ' (' . __('you') . ')' : '' }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <small class="form-hint">
                                                            {{ __('Nothing is deleted along with the account - every record they own is handed to the person you pick here.') }}
                                                        </small>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                                        <button type="submit" class="btn btn-danger">{{ __('Delete permanently') }}</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>