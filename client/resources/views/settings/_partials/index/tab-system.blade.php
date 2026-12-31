<div class="tab-pane" id="tab-system">
                <h4 class="mb-3">{{ __('System Health') }}</h4>
                @include('settings._partials.index.sys-app-version')

                <h4 class="mt-4 mb-3">{{ __('Updates') }}</h4>
                <div id="sys-updates">
                    <span class="text-secondary">{{ __('Loading...') }}</span>
                </div>

                <div class="card mt-3">
                    <div class="card-body">
                        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3">
                            <div>
                                <h5 class="mb-1">{{ __('Safe Update Manager') }}</h5>
                                <p class="text-secondary mb-0">{{ __('Upload an official RRRGroupCRM release ZIP, let the CRM create a database backup and a pre-update recovery snapshot automatically, then apply the patch from inside the product. Recovery snapshots are point-in-time restore points, not magic rollbacks, and they overwrite newer data created after the snapshot time if you restore them later.') }}</p>
                            </div>
                            <div class="text-secondary small">
                                <div>{{ __('Before patching') }}: {{ __('automatic database backup + recovery snapshot') }}</div>
                                <div>{{ __('Protected paths') }}: <code>.env</code>, <code>storage/</code>, <code>public/storage</code>, <code>plugins/</code></div>
                                <div>{{ __('Best practice') }}: {{ __('stage the upgrade first, then create the snapshot right before applying it') }}</div>
                            </div>
                        </div>

                        @if(!$updateManagerReady)
                            <div class="alert alert-warning mt-4 mb-0">
                                <h4 class="alert-title">{{ __('Updater Needs Migration') }}</h4>
                                <p class="mb-2">{{ __('This installation is running code that expects the updater tables, but the database has not been migrated yet.') }}</p>
                                <p class="mb-0"><code>php artisan migrate --force</code></p>
                            </div>
                        @else
                            <form action="{{ route('settings.updates.upload') }}" method="POST" enctype="multipart/form-data" class="mt-4" data-busy-submit data-busy-message="{{ __('Staging the update package. This can take a moment. Please keep this page open.') }}">
                                @csrf
                                <div class="row g-2 align-items-end">
                                    <div class="col-lg-8">
                                        <label class="form-label">{{ __('Release ZIP') }}</label>
                                        <input type="file" name="release_zip" class="form-control" accept=".zip" required>
                                    </div>
                                    <div class="col-lg-4">
                                        <button type="submit" class="btn btn-primary w-100">{{ __('Stage Update Package') }}</button>
                                    </div>
                                </div>
                                <small class="form-hint d-block mt-2">{{ __('Upload the official RRRGroupCRM release ZIP from GitHub or your website. The package is staged first so you can review it before applying it.') }}</small>
                            </form>
                        @endif

                        @if($updateManagerReady && $preparedUpdate)
                            @include('settings._partials.index.panel-4')
                        @endif

                        <div class="mt-4">
                            <h5 class="mb-2">{{ __('Manual Recovery Snapshots') }}</h5>
                            @include('settings._partials.index.label')

                            @include('settings._partials.index.panel-3')

                            <h5 class="mb-2">{{ __('Update History') }}</h5>
                            @include('settings._partials.index.panel-2')
                        </div>
                    </div>
                </div>

                <h4 class="mt-4 mb-3">{{ __('Active Plugins') }}</h4>
                <div id="sys-plugins">
                    <span class="text-secondary">{{ __('Loading...') }}</span>
                </div>

                <h4 class="mt-4 mb-3">{{ __('API Request Log') }}</h4>
                <p class="text-secondary mb-2">{{ __('Recent API requests to your tenant (last 100).') }}</p>
                <div id="api-logs-container">
                    <button class="btn btn-outline-secondary btn-sm" onclick="loadApiLogs()">{{ __('Load API Logs') }}</button>
                </div>
            </div>