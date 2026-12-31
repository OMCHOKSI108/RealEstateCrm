<div class="tab-pane" id="tab-lead-costs">
                <p class="text-secondary mb-3">{{ __('Track your monthly marketing spend per lead source to calculate cost-per-lead and ROI.') }}</p>
                <form action="{{ route('settings.updateLeadSourceCosts') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="table-responsive">
                        <table class="table table-vcenter">
                            <thead>
                                <tr><th>{{ $businessMode === 'realestate' ? __('Source') : __('Lead Source') }}</th><th style="width: 200px;">{{ __('Monthly Budget ($)') }}</th></tr>
                            </thead>
                            <tbody>
                                @foreach(\App\Services\CustomFieldService::getOptions('lead_source', $tenant) as $source => $label)
                                <tr>
                                    <td>{{ $label }}</td>
                                    <td>
                                        <input type="number" name="costs[{{ $source }}]" class="form-control form-control-sm" step="0.01" min="0" value="{{ $leadSourceCosts[$source] ?? '' }}" placeholder="0.00">
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <button type="submit" class="btn btn-primary">{{ $businessMode === 'realestate' ? __('Save Source Budgets') : __('Save Lead Source Costs') }}</button>
                </form>
            </div>