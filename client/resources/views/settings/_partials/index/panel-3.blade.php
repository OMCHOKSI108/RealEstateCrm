<div class="table-responsive mb-4">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Label') }}</th>
                                            <th>{{ __('Version') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Backup') }}</th>
                                            <th>{{ __('Created') }}</th>
                                            <th>{{ __('Summary') }}</th>
                                            <th>{{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($manualSnapshots as $snapshotItem)
                                            @php
                                                $snapshotStatus = $snapshotItem->status ?: ($snapshotItem->restored_at ? 'restored' : (($snapshotItem->snapshot_archive_path && $snapshotItem->backup_filename) ? 'ready' : 'failed'));
                                                $snapshotReady = $snapshotStatus === 'ready' && $snapshotItem->snapshot_archive_path && $snapshotItem->backup_filename;
                                                $statusMap = [
                                                    'creating' => ['label' => __('Creating'), 'class' => 'bg-warning-lt text-warning'],
                                                    'ready' => ['label' => __('Ready'), 'class' => 'bg-success-lt text-success'],
                                                    'restored' => ['label' => __('Restored'), 'class' => 'bg-info-lt text-info'],
                                                    'failed' => ['label' => __('Failed'), 'class' => 'bg-red-lt text-danger'],
                                                ];
                                                $statusMeta = $statusMap[$snapshotStatus] ?? ['label' => ucfirst($snapshotStatus), 'class' => 'bg-secondary-lt text-secondary'];
                                            @endphp
                                            <tr>
                                                <td>
                                                    <div class="fw-bold">{{ $snapshotItem->label ?: __('Manual snapshot') }}</div>
                                                    <div class="text-secondary small">{{ __('Create manual snapshots only when you are ready to use them as a real restore point.') }}</div>
                                                </td>
                                                <td>{{ $snapshotItem->version }}</td>
                                                <td>
                                                    <span class="badge {{ $statusMeta['class'] }}">{{ $statusMeta['label'] }}</span>
                                                    @if($snapshotStatus === 'creating')
                                                        <div class="text-secondary small mt-1">{{ __('Backup and snapshot files are still being prepared.') }}</div>
                                                    @elseif($snapshotStatus === 'ready')
                                                        <div class="text-secondary small mt-1">{{ __('Restore package and backup are available.') }}</div>
                                                    @elseif($snapshotStatus === 'restored')
                                                        <div class="text-secondary small mt-1">{{ __('This restore point was already used once.') }}</div>
                                                    @elseif($snapshotStatus === 'failed')
                                                        <div class="text-secondary small mt-1">{{ __('This snapshot cannot be restored in its current state.') }}</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($snapshotItem->backup_filename)
                                                        <code>{{ $snapshotItem->backup_filename }}</code>
                                                    @else
                                                        <span class="text-secondary">{{ __('Not created') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div>{{ $snapshotItem->created_at?->toDayDateTimeString() }}</div>
                                                    @if($snapshotItem->restored_at)
                                                        <div class="text-warning small mt-1">{{ __('Restored :time', ['time' => $snapshotItem->restored_at->toDayDateTimeString()]) }}</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div>{{ $snapshotItem->summary ?: __('No summary recorded.') }}</div>
                                                    @if($snapshotItem->error_message)
                                                        <div class="text-danger small mt-1">{{ $snapshotItem->error_message }}</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex flex-wrap gap-2 align-items-center">
                                                        @if($snapshotReady)
                                                            <form action="{{ route('settings.snapshots.restore', $snapshotItem) }}" method="POST" data-busy-submit data-async-progress="snapshot-restore" data-busy-title="{{ __('Restoring Snapshot') }}" data-busy-message="{{ __('Preparing to restore the selected recovery snapshot.') }}">
                                                                @csrf
                                                                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('{{ __('Restore this manual recovery snapshot? This will overwrite code and database changes created after the snapshot time.', ['time' => $snapshotItem->created_at?->toDayDateTimeString()]) }}')">
                                                                    {{ __('Restore Snapshot') }}
                                                                </button>
                                                            </form>
                                                        @elseif($snapshotStatus === 'creating')
                                                            <span class="text-secondary small">{{ __('Still creating. Refresh after the job finishes.') }}</span>
                                                        @elseif($snapshotStatus === 'failed')
                                                            <span class="text-secondary small">{{ __('Unavailable because creation or restore failed.') }}</span>
                                                        @else
                                                            <span class="text-secondary small">{{ __('No restore action available right now.') }}</span>
                                                        @endif
                                                        <form action="{{ route('settings.snapshots.delete', $snapshotItem) }}" method="POST" data-busy-submit data-busy-title="{{ __('Deleting Snapshot') }}" data-busy-message="{{ __('Deleting the manual snapshot record and any associated backup or archive files. Please keep this page open until the CRM redirects back to Settings.') }}" data-busy-details="{{ __('Step 1: remove the snapshot archive and manifest.|Step 2: remove any linked environment snapshot or database backup.|Step 3: remove the snapshot row from Settings.') }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline-secondary btn-sm" onclick="return confirm('{{ __('Delete this manual snapshot and any associated backup files? This cannot be undone.') }}')">
                                                                {{ __('Delete Snapshot') }}
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-secondary">{{ __('No manual recovery snapshots have been created yet.') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>