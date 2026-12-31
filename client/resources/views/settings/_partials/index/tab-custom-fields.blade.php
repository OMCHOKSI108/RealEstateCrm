<div class="tab-pane" id="tab-custom-fields">
                <!-- Custom Field Definitions -->
                <h3 class="mb-2">{{ __('Custom Lead Fields') }}</h3>
                <p class="text-secondary mb-3">{{ __('Define additional fields that appear on lead create/edit forms. These fields are unique to your organization.') }}</p>

                @php
                    $customFieldDefs = \App\Models\CustomFieldDefinition::forEntity('lead');
                @endphp

                @if($customFieldDefs->count())
                <div class="table-responsive mb-3">
                    <table class="table table-vcenter">
                        <thead>
                            <tr>
                                <th>{{ __('Field Name') }}</th>
                                <th>{{ __('Type') }}</th>
                                <th>{{ __('Required') }}</th>
                                <th>{{ __('Options') }}</th>
                                <th style="width: 80px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($customFieldDefs as $cfd)
                            <tr>
                                <td><strong>{{ $cfd->name }}</strong> <code class="ms-1">{{ $cfd->slug }}</code></td>
                                <td><span class="badge bg-blue-lt">{{ ucfirst($cfd->field_type) }}</span></td>
                                <td>{!! $cfd->required ? '<span class="badge bg-red-lt">' . __('Yes') . '</span>' : '<span class="text-secondary">' . __('No') . '</span>' !!}</td>
                                <td>{{ $cfd->options ? implode(', ', $cfd->options) : '—' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('settings.destroyCustomField', $cfd) }}" class="d-inline" onsubmit="return confirm('{{ __('Delete field \':name\'? Existing data in leads will be preserved but no longer displayed.', ['name' => $cfd->name]) }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-ghost-danger">{{ __('Delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif

                <div class="card card-sm mb-4">
                    <div class="card-header">
                        <h4 class="card-title">{{ __('Add Custom Field') }}</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('settings.storeCustomField') }}" method="POST">
                            @csrf
                            <input type="hidden" name="entity_type" value="lead">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-3">
                                    <label class="form-label">{{ __('Field Name') }}</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="{{ __('e.g. Budget, Preferred Area') }}" required maxlength="100">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">{{ __('Type') }}</label>
                                    <select name="field_type" class="form-select form-select-sm" id="cf-type-select">
                                        <option value="text">{{ __('Text') }}</option>
                                        <option value="textarea">{{ __('Text Area') }}</option>
                                        <option value="number">{{ __('Number') }}</option>
                                        <option value="date">{{ __('Date') }}</option>
                                        <option value="select">{{ __('Dropdown') }}</option>
                                        <option value="checkbox">{{ __('Checkbox') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-3" id="cf-options-wrapper" style="display:none;">
                                    <label class="form-label">{{ __('Options (comma-separated)') }}</label>
                                    <input type="text" name="options" class="form-control form-control-sm" placeholder="{{ __('Option A, Option B, Option C') }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-check mb-0">
                                        <input type="checkbox" name="required" value="1" class="form-check-input">
                                        <span class="form-check-label">{{ __('Required') }}</span>
                                    </label>
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-sm btn-primary">{{ __('Add Field') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                @push('scripts')
                <script>
                document.getElementById('cf-type-select').addEventListener('change', function() {
                    document.getElementById('cf-options-wrapper').style.display = this.value === 'select' ? '' : 'none';
                });
                </script>
                @endpush

                <hr class="my-4">

                <!-- Dropdown Options Customization -->
                <h3 class="mb-2">{{ __('Dropdown Options') }}</h3>
                <p class="text-secondary mb-3">{{ __('Customize dropdown options across your CRM. System defaults are always available and cannot be removed. Add your own options below.') }}</p>

                @php
                    $fieldTypes = \App\Services\CustomFieldService::getFieldTypes();
                @endphp

                <div class="accordion" id="custom-fields-accordion">
                    @foreach($fieldTypes as $fieldKey => $fieldLabel)
                    @php
                        $defaults = \App\Services\CustomFieldService::getDefaults($fieldKey);
                        $custom = \App\Services\CustomFieldService::getCustomOptions($fieldKey, $tenant);
                    @endphp
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#cf-{{ $fieldKey }}">
                                {{ $fieldLabel }}
                                <span class="badge bg-blue-lt ms-2">{{ count($defaults) }} {{ __('default') }}</span>
                                @if(count($custom) > 0)
                                    <span class="badge bg-green-lt ms-1">{{ count($custom) }} {{ __('custom') }}</span>
                                @endif
                            </button>
                        </h2>
                        <div id="cf-{{ $fieldKey }}" class="accordion-collapse collapse" data-bs-parent="#custom-fields-accordion">
                            <div class="accordion-body">
                                <h5 class="mb-2">{{ __('System Defaults') }}</h5>
                                <div class="mb-3">
                                    @foreach($defaults as $slug => $label)
                                        <span class="badge bg-blue-lt me-1 mb-1">{{ $label }}</span>
                                    @endforeach
                                </div>

                                @if(count($custom) > 0)
                                <h5 class="mb-2">{{ __('Custom Options') }}</h5>
                                <div class="table-responsive mb-3">
                                    <table class="table table-sm table-vcenter">
                                        <thead>
                                            <tr><th>{{ __('Name') }}</th><th>{{ __('Slug') }}</th><th style="width: 80px;"></th></tr>
                                        </thead>
                                        <tbody>
                                            @foreach($custom as $slug => $label)
                                            <tr>
                                                <td>{{ $label }}</td>
                                                <td><code>{{ $slug }}</code></td>
                                                <td>
                                                    <form method="POST" action="{{ route('settings.removeCustomOption') }}" class="d-inline" onsubmit="return confirm('{{ __('Remove \':label\'?', ['label' => $label]) }}')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" name="field_type" value="{{ $fieldKey }}">
                                                        <input type="hidden" name="slug" value="{{ $slug }}">
                                                        <button type="submit" class="btn btn-sm btn-ghost-danger">{{ __('Remove') }}</button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @endif

                                <form action="{{ route('settings.addCustomOption') }}" method="POST" class="row g-2">
                                    @csrf
                                    <input type="hidden" name="field_type" value="{{ $fieldKey }}">
                                    <div class="col-md-6">
                                        <input type="text" name="option_name" class="form-control form-control-sm" placeholder="Add new {{ strtolower($fieldLabel) }} option..." required maxlength="100">
                                    </div>
                                    <div class="col-auto">
                                        <button type="submit" class="btn btn-sm btn-primary">{{ __('Add') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>