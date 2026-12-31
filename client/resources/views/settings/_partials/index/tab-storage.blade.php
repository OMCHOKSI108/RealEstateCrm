<div class="tab-pane" id="tab-storage">
                <h4 class="mb-3">{{ __('File Storage Configuration') }}</h4>
                <p class="text-secondary mb-3">{{ __('Choose where uploaded files (logos, documents, imports) are stored. Local storage keeps files on this server. S3 storage sends files to Amazon S3 or any S3-compatible service (DigitalOcean Spaces, MinIO, Wasabi, etc.).') }}</p>
                <form action="{{ route('settings.updateStorage') }}" method="POST">
                    @csrf
                    @method('PUT')
                    @php $storageOpts = $tenant->custom_options ?? []; @endphp
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Storage Driver') }}</label>
                            <select name="storage_disk" class="form-select" id="storage-disk-select">
                                <option value="local" {{ ($tenant->storage_disk ?? 'local') === 'local' ? 'selected' : '' }}>{{ __('Local (Server Filesystem)') }}</option>
                                <option value="s3" {{ ($tenant->storage_disk ?? 'local') === 's3' ? 'selected' : '' }}>{{ __('Amazon S3 / S3-Compatible') }}</option>
                            </select>
                        </div>
                    </div>

                    <div id="s3-config-fields" style="{{ ($tenant->storage_disk ?? 'local') === 's3' ? '' : 'display:none;' }}">
                        <div class="card mb-3">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('S3 Credentials') }}</h3>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('Access Key ID') }}</label>
                                        <input type="text" name="s3_key" class="form-control" value="{{ $storageOpts['s3_key'] ?? '' }}" placeholder="AKIAIOSFODNN7EXAMPLE">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">{{ __('Secret Access Key') }}</label>
                                        <input type="password" name="s3_secret" class="form-control" placeholder="{{ !empty($storageOpts['s3_secret']) ? '••••••••••••••••' : '' }}" autocomplete="off">
                                        @if(!empty($storageOpts['s3_secret']))
                                            <small class="form-hint">{{ __('Leave blank to keep current secret.') }}</small>
                                        @endif
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label">{{ __('Region') }}</label>
                                        <input type="text" name="s3_region" class="form-control" value="{{ $storageOpts['s3_region'] ?? 'us-east-1' }}" placeholder="us-east-1">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">{{ __('Bucket Name') }}</label>
                                        <input type="text" name="s3_bucket" class="form-control" value="{{ $storageOpts['s3_bucket'] ?? '' }}" placeholder="my-crm-bucket">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">{{ __('Endpoint URL') }} <small class="text-secondary">({{ __('optional') }})</small></label>
                                        <input type="url" name="s3_url" class="form-control" value="{{ $storageOpts['s3_url'] ?? '' }}" placeholder="https://s3.amazonaws.com">
                                        <small class="form-hint">{{ __('Required for S3-compatible services (DigitalOcean, MinIO, Wasabi).') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 align-items-center">
                        <button type="submit" class="btn btn-primary">{{ __('Save Storage Settings') }}</button>
                        <button type="button" class="btn btn-outline-secondary" id="test-s3-btn" style="{{ ($tenant->storage_disk ?? 'local') === 's3' ? '' : 'display:none;' }}" onclick="testS3Connection()">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"/><path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"/></svg>
                            {{ __('Test Connection') }}
                        </button>
                        <span id="s3-test-result" class="ms-2"></span>
                    </div>
                </form>
            </div>