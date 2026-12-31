@extends('layouts.app')

@section('title', __('Leads'))
@section('page-title', __('Leads'))

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('All Leads') }}</h3>
        <div class="card-actions">
            <a href="{{ route('leads.export', request()->query()) }}" class="btn btn-outline-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/><polyline points="7 11 12 16 17 11"/><line x1="12" y1="4" x2="12" y2="16"/></svg>
                {{ __('Export CSV') }}
            </a>
            <a href="{{ route('leads.create') }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                {{ __('Add Lead') }}
            </a>
            <div class="btn-group ms-2" role="group" aria-label="{{ __('Table density') }}">
                <button type="button" class="btn btn-outline-secondary btn-sm density-toggle" data-density="comfortable" title="{{ __('Comfortable') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="6" x2="20" y2="6"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="18" x2="20" y2="18"/></svg>
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm density-toggle" data-density="compact" title="{{ __('Compact') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="5" x2="20" y2="5"/><line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="13" x2="20" y2="13"/><line x1="4" y1="17" x2="20" y2="17"/></svg>
                </button>
            </div>
        </div>
    </div>
    @include('leads._partials.index.bulk-actions-bar')
    @include('leads._partials.index.filter-search')
    @php
        $currentSort = request('sort', '');
        $currentDir = request('direction', 'asc');
        $sortArrow = function($col) use ($currentSort, $currentDir) {
            if ($currentSort !== $col) return '';
            return $currentDir === 'asc'
                ? '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm ms-1" width="12" height="12" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M6 15l6-6l6 6"/></svg>'
                : '<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm ms-1" width="12" height="12" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M6 9l6 6l6-6"/></svg>';
        };
        $sortUrl = function($col) use ($currentSort, $currentDir) {
            $dir = ($currentSort === $col && $currentDir === 'asc') ? 'desc' : 'asc';
            return request()->fullUrlWithQuery(['sort' => $col, 'direction' => $dir]);
        };
    @endphp
    @include('leads._partials.index.select-all')
    <div class="card-footer d-flex align-items-center">
        <p class="m-0 text-secondary">{{ __('Showing') }} <span>{{ $leads->firstItem() ?? 0 }}</span> {{ __('to') }} <span>{{ $leads->lastItem() ?? 0 }}</span> {{ __('of') }} <span>{{ $leads->total() }}</span> {{ __('entries') }}</p>
        <div class="ms-auto">
            {{ $leads->withQueryString()->links() }}
        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:1080;" id="toast-container"></div>

@push('scripts')
@include('leads._partials.index.getcheckboxes')
@endpush
@endsection
