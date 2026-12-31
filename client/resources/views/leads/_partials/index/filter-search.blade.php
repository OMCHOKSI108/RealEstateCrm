<div class="card-body border-bottom py-3">
        <form method="GET" action="{{ route('leads.index') }}" class="row g-2">
            <div class="col-md-3">
                <label for="filter-search" class="visually-hidden">{{ __('Search') }}</label>
                <input type="text" name="search" id="filter-search" class="form-control" placeholder="{{ __('Search name, phone, email...') }}" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label for="filter-source" class="visually-hidden">{{ __('Lead Source') }}</label>
                <select name="source" id="filter-source" class="form-select">
                    <option value="">{{ __('All Sources') }}</option>
                    @foreach(\App\Services\CustomFieldService::getOptions('lead_source') as $val => $label)
                        <option value="{{ $val }}" {{ request('source') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="filter-status" class="visually-hidden">{{ __('Status') }}</label>
                <select name="status" id="filter-status" class="form-select">
                    <option value="">{{ __('All Statuses') }}</option>
                    @foreach(\App\Services\CustomFieldService::getOptions('lead_status') as $val => $label)
                        <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="filter-temperature" class="visually-hidden">{{ __('Temperature') }}</label>
                <select name="temperature" id="filter-temperature" class="form-select">
                    <option value="">{{ __('All Temperatures') }}</option>
                    @foreach(['hot' => __('Hot'), 'warm' => __('Warm'), 'cold' => __('Cold')] as $val => $label)
                        <option value="{{ $val }}" {{ request('temperature') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            @if(!auth()->user()->isAgent())
            <div class="col-md-2">
                <label for="filter-agent" class="visually-hidden">{{ __('Agent') }}</label>
                <select name="agent_id" id="filter-agent" class="form-select">
                    <option value="">{{ __('All Agents') }}</option>
                    @foreach($agents as $agent)
                        <option value="{{ $agent->id }}" {{ request('agent_id') == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-auto">
                <div class="btn-group" role="group">
                    @if(($businessMode ?? 'wholesale') === 'wholesale')
                    <a href="{{ route('leads.index', ['stacked' => 1]) }}" class="btn btn-sm {{ request('stacked') ? 'btn-purple' : 'btn-outline-purple' }}">{{ __('Stacked') }}</a>
                    @endif
                    <a href="{{ route('leads.index', ['dnc' => 1]) }}" class="btn btn-sm {{ request('dnc') ? 'btn-danger' : 'btn-outline-danger' }}">{{ __('DNC') }}</a>
                </div>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">{{ __('Filter') }}</button>
            </div>
            @if(request()->hasAny(['search', 'source', 'status', 'temperature', 'agent_id', 'stacked', 'dnc']))
            <div class="col-md-1">
                <a href="{{ route('leads.index') }}" class="btn btn-outline-secondary w-100">{{ __('Clear') }}</a>
            </div>
            @endif
        </form>
        <div class="mt-2 d-flex align-items-center gap-2 flex-wrap" id="saved-views-bar">
            <span class="text-secondary small">{{ __('Saved Views:') }}</span>
            <div id="saved-views-list" class="d-flex gap-1 flex-wrap"></div>
            @if(request()->hasAny(['search', 'source', 'status', 'temperature', 'agent_id', 'stacked', 'dnc']))
            <button type="button" class="btn btn-sm btn-outline-primary" id="save-view-btn">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"/><circle cx="12" cy="14" r="2"/><polyline points="14 4 14 8 8 8"/></svg>
                {{ __('Save View') }}
            </button>
            @endif
        </div>
    </div>