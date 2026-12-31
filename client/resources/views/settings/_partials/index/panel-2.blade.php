<div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>{{ __('Version') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Backup') }}</th>
                                            <th>{{ __('Snapshot') }}</th>
                                            <th>{{ __('When') }}</th>
                                            <th>{{ __('Summary') }}</th>
                                            <th>{{ __('Actions') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($updateHistory as $historyItem)
                                            <tr>
                                                <td>
                                                    <div class="fw-bold">{{ $historyItem->version_to }}</div>
                                                    <div class="text-secondary small">{{ __('from :from', ['from' => $historyItem->version_from]) }}</div>
                                                </td>
                                                <td>
                                                    @php
                                                        $statusClass = match ($historyItem->status) {
                                                            'applied' => 'bg-green-lt',
                                                            'failed' => 'bg-red-lt',
                                                            'prepared' => 'bg-yellow-lt',
                                                            'superseded' => 'bg-secondary-lt',
                                                            default => 'bg-blue-lt',
                                                        };
                                                    @endphp
                                                    <span class="badge {{ $statusClass }}">{{ ucfirst($historyItem->status) }}</span>
                                                </td>
                                                <td>
                                                    @if($historyItem->backup_filename)
                                                        <code>{{ $historyItem->backup_filename }}</code>
                                                    @else
                                                        <span class="text-secondary">{{ __('Not created') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($historyItem->snapshot_created_at)
                                                        <div class="fw-bold">{{ $historyItem->snapshot_created_at->toDayDateTimeString() }}</div>
                                                        <div class="text-secondary small">{{ __('Create snapshots as late as possible before applying an update to minimize later data loss.') }}</div>
                                                        @if($historyItem->restored_at)
                                                            <div class="text-warning small mt-1">{{ __('Restored :time', ['time' => $historyItem->restored_at->toDayDateTimeString()]) }}</div>
                                                        @endif
                                                    @else
                                                        <span class="text-secondary">{{ __('Not created') }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $historyItem->applied_at?->toDayDateTimeString() ?? $historyItem->created_at?->toDayDateTimeString() }}</td>
                                                <td>
                                                    <div>{{ $historyItem->summary ?: __('No summary recorded.') }}</div>
                                                    @if($historyItem->restore_summary)
                                                        <div class="text-warning small mt-1">{{ $historyItem->restore_summary }}</div>
                                                    @endif
                                                    @if($historyItem->error_message)
                                                        <div class="text-danger small mt-1">{{ $historyItem->error_message }}</div>
                                                    @endif
                                                    @if($historyItem->restore_error_message)
                                                        <div class="text-danger small mt-1">{{ $historyItem->restore_error_message }}</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($historyItem->snapshot_created_at && $historyItem->snapshot_archive_path && $historyItem->backup_filename)
                                                        <form action="{{ route('settings.updates.restore', $historyItem) }}" method="POST" data-busy-submit data-busy-message="{{ __('Restoring the update recovery snapshot. This can take a moment. Please keep this page open.') }}">
                                                            @csrf
                                                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('{{ __('Restore the recovery snapshot captured before version :to? This will overwrite code and database changes created after the snapshot time.', ['to' => $historyItem->version_to]) }}')">
                                                                {{ __('Restore Snapshot') }}
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-secondary small">{{ __('No restore point') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-secondary">{{ __('No in-app updates have been prepared yet.') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>