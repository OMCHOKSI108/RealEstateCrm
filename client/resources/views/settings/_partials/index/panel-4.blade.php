<div class="alert alert-warning mt-4 mb-0">
                                <h4 class="alert-title">{{ __('Prepared Update Ready') }}</h4>
                                <p class="mb-3">{{ __('Version :to is staged and ready to apply. Applying it will place the CRM in maintenance mode briefly, create a fresh backup, patch the application files, run migrations, and then run a health check.', ['to' => $preparedUpdate->version_to]) }}</p>
                                <div class="table-responsive mb-3">
                                    <table class="table table-sm table-vcenter mb-0">
                                        <tbody>
                                            <tr>
                                                <td><strong>{{ __('From') }}</strong></td>
                                                <td>{{ $preparedUpdate->version_from }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('To') }}</strong></td>
                                                <td>{{ $preparedUpdate->version_to }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('Package') }}</strong></td>
                                                <td><code>{{ $preparedUpdate->package_name }}</code></td>
                                            </tr>
                                            <tr>
                                                <td><strong>{{ __('Prepared') }}</strong></td>
                                                <td>{{ $preparedUpdate->created_at?->toDayDateTimeString() }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                @if(!empty($preparedUpdate->warnings))
                                    <div class="mb-3">
                                        <div class="fw-bold mb-1">{{ __('Warnings') }}</div>
                                        <ul class="mb-0">
                                            @foreach($preparedUpdate->warnings as $warning)
                                                <li>{{ $warning }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div class="alert alert-info mb-3">
                                    <div class="fw-bold mb-1">{{ __('About Recovery Snapshots') }}</div>
                                    <p class="mb-1">{{ __('A recovery snapshot is captured immediately before the update starts. It exists to return the CRM to the last known-good state if the upgrade fails badly.') }}</p>
                                    <p class="mb-0">{{ __('Restore a snapshot only when necessary. Restoring one replaces code and database changes created after the snapshot time.') }}</p>
                                </div>
                                <div class="d-flex flex-column flex-md-row gap-2">
                                    <form action="{{ route('settings.updates.apply', $preparedUpdate) }}" method="POST" data-busy-submit data-busy-message="{{ __('Applying the update and creating a recovery snapshot. This can take a moment. Please keep this page open.') }}">
                                        @csrf
                                        <button type="submit" class="btn btn-warning" onclick="return confirm('{{ __('Apply this update now? The CRM will create a point-in-time database backup and recovery snapshot immediately before patching the application.') }}')">
                                            {{ __('Snapshot, Backup, and Apply Update') }}
                                        </button>
                                    </form>
                                    <form action="{{ route('settings.updates.discard', $preparedUpdate) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-secondary" onclick="return confirm('{{ __('Discard this staged update package?') }}')">
                                            {{ __('Discard Staged Update') }}
                                        </button>
                                    </form>
                                </div>
                            </div>