<div class="card card-sm mb-4">
                                <div class="card-body">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-lg-8">
                                            <div class="text-secondary mb-2">{{ __('Create a point-in-time recovery snapshot before risky configuration changes, custom development, or production maintenance. The safest time to create one is right before the risky action starts, so any future data you might lose stays as small as possible.') }}</div>
                                            @if($updateManagerReady)
                                                <form action="{{ route('settings.snapshots.create') }}" method="POST" class="row g-2 align-items-end" data-busy-submit data-async-progress="snapshot-create" data-busy-message="{{ __('Creating a fresh manual recovery snapshot. The CRM is generating a database backup and building the restore archive now. Please keep this page open until the page reloads.') }}" data-busy-title="{{ __('Creating Snapshot') }}" data-busy-details="{{ __('Step 1: create a fresh database backup.|Step 2: package the current application files into a restore archive.|Step 3: save the snapshot record and return to Settings.') }}">
                                                    @csrf
                                                    <div class="col-lg-8">
                                                        <label class="form-label">{{ __('Snapshot Label') }}</label>
                                                        <input type="text" name="label" class="form-control" maxlength="120" placeholder="{{ __('Optional, for example: Before CRM customization') }}">
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <button type="submit" class="btn btn-outline-primary w-100" onclick="return confirm('{{ __('Create a manual recovery snapshot now? This will create a database backup and a point-in-time restore package.') }}')">
                                                            {{ __('Create Recovery Snapshot') }}
                                                        </button>
                                                    </div>
                                                </form>
                                            @endif
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="alert alert-info mb-0">
                                                <div class="fw-bold mb-1">{{ __('What snapshots are for') }}</div>
                                                <div class="small">{{ __('Use snapshots to return to the last known-good state. Restoring one later replaces newer code and database changes created after the snapshot time.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>