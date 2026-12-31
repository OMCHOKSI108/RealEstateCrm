<div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Preferences') : __('Investment Criteria') }}</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Preferred Property Types') }}</div>
                        <div class="datagrid-content">
                            @if($buyer->preferred_property_types && count($buyer->preferred_property_types))
                                @foreach($buyer->preferred_property_types as $type)
                                    <span class="badge bg-blue-lt me-1">{{ __(ucwords(str_replace('_', ' ', $type))) }}</span>
                                @endforeach
                            @else
                                <span class="text-secondary">-</span>
                            @endif
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Preferred States') }}</div>
                        <div class="datagrid-content">
                            @if($buyer->preferred_states && count($buyer->preferred_states))
                                @foreach($buyer->preferred_states as $state)
                                    <span class="badge bg-cyan-lt me-1">{{ $state }}</span>
                                @endforeach
                            @else
                                <span class="text-secondary">-</span>
                            @endif
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Preferred Zip Codes') }}</div>
                        <div class="datagrid-content">
                            @if($buyer->preferred_zip_codes && count($buyer->preferred_zip_codes))
                                @foreach($buyer->preferred_zip_codes as $zip)
                                    <span class="badge bg-purple-lt me-1">{{ $zip }}</span>
                                @endforeach
                            @else
                                <span class="text-secondary">-</span>
                            @endif
                        </div>
                    </div>
                    @if(($businessMode ?? 'wholesale') !== 'realestate')
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('Asset Classes') }}</div>
                        <div class="datagrid-content">
                            @if($buyer->asset_classes && count($buyer->asset_classes))
                                @foreach($buyer->asset_classes as $class)
                                    <span class="badge bg-green-lt me-1">{{ __(str_replace('_', ' ', strtoupper($class))) }}</span>
                                @endforeach
                            @else
                                <span class="text-secondary">-</span>
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>