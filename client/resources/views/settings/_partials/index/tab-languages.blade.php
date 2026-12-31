<div class="tab-pane" id="tab-languages">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('Language Files') }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive mb-4">
                            <table class="table table-vcenter" id="lang-files-table">
                                <thead>
                                    <tr>
                                        <th>{{ __('Language') }}</th>
                                        <th>{{ __('File') }}</th>
                                        <th>{{ __('Strings') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="4" class="text-secondary">{{ __('Loading...') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h4 class="mb-3">{{ __('Upload Language File') }}</h4>
                        <div class="row g-2 align-items-end">
                            <div class="col-auto">
                                <input type="file" id="lang-upload-input" class="form-control" accept=".json">
                                <small class="form-hint">{{ __('Upload a .json file (e.g., ja.json). Filename becomes the locale code.') }}</small>
                            </div>
                            <div class="col-auto">
                                <button type="button" id="lang-upload-btn" class="btn btn-primary">{{ __('Upload Language File') }}</button>
                            </div>
                        </div>
                        <div id="lang-upload-feedback" class="mt-2" style="display:none;"></div>
                    </div>
                </div>

                <!-- Key-Value Editor -->
                <div class="card mt-3" id="lang-editor-card" style="display:none;">
                    <div class="card-header">
                        <h3 class="card-title" id="lang-editor-title">{{ __('Edit Language') }}</h3>
                        <div class="card-actions">
                            <span id="lang-editor-progress" class="badge bg-blue-lt me-2"></span>
                            <button type="button" id="lang-editor-save" class="btn btn-primary btn-sm">{{ __('Save Changes') }}</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <input type="text" id="lang-editor-search" class="form-control" placeholder="{{ __('Search keys or translations...') }}">
                        </div>
                        <div id="lang-editor-feedback" class="mb-2" style="display:none;"></div>
                        <div class="table-responsive" style="max-height:600px; overflow-y:auto;">
                            <table class="table table-vcenter table-striped" id="lang-editor-table">
                                <thead style="position:sticky; top:0; z-index:1; background:#fff;">
                                    <tr>
                                        <th style="width:45%;">{{ __('English (Original)') }}</th>
                                        <th style="width:55%;">{{ __('Translation') }}</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div class="mt-3 text-end">
                            <button type="button" id="lang-editor-save-bottom" class="btn btn-primary">{{ __('Save Changes') }}</button>
                        </div>
                    </div>
                </div>
            </div>