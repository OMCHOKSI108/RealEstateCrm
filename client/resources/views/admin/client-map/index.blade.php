@extends('layouts.app')

@section('title', __('Admin Client Cluster Map'))
@section('page-title', __('Client Cluster Map'))

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('reports.index') }}">{{ __('Insights') }}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ __('Client Cluster Map') }}</li>
@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
@include('admin.client-map._partials.index.style')
@endpush

@section('content')
<div class="container-xl">

    {{-- Alert for Missing Coordinates if any --}}
    <div id="missing-coords-alert" class="alert alert-info alert-dismissible mb-3 d-none" role="alert">
        <div class="d-flex">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9" /><line x1="12" y1="8" x2="12.01" y2="8" /><polyline points="11 12 12 12 12 16 13 16" /></svg>
            </div>
            <div>
                <h4 class="alert-title">{{ __('Location Data Notice') }}</h4>
                <div class="text-secondary">
                    <span id="missing-coords-text"></span>
                </div>
            </div>
        </div>
        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
    </div>

    {{-- Error Alert --}}
    <div id="map-error-alert" class="alert alert-danger alert-dismissible mb-3 d-none" role="alert">
        <div class="d-flex">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9" /><line x1="12" y1="8" x2="12" y2="12" /><line x1="12" y1="16" x2="12.01" y2="16" /></svg>
            </div>
            <div>
                <h4 class="alert-title">{{ __('Error Loading Map Data') }}</h4>
                <div id="map-error-text" class="text-secondary"></div>
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="fetchClusters()">{{ __('Retry') }}</button>
    </div>

    {{-- Summary KPI Cards --}}
    <div class="row row-cards mb-3">
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-primary text-white avatar">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/></svg>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium" id="kpi-total-clients">-</div>
                            <div class="text-secondary">{{ __('Total Matching Clients') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-success text-white avatar">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="11" r="3"/><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z"/></svg>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium text-success" id="kpi-with-coords">-</div>
                            <div class="text-secondary">{{ __('Clients on Map') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-warning text-white avatar">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium text-warning" id="kpi-without-coords">-</div>
                            <div class="text-secondary">{{ __('Missing Coordinates') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <span class="bg-info text-white avatar">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="M20 12h2"/><path d="M2 12h2"/></svg>
                            </span>
                        </div>
                        <div class="col">
                            <div class="font-weight-medium" id="kpi-viewport-clusters">-</div>
                            <div class="text-secondary">{{ __('Clusters in Viewport') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters Card --}}
    <div class="card mb-3">
        <div class="card-body py-3">
            <form id="filter-form" class="row g-2 align-items-end" onsubmit="event.preventDefault(); fetchClusters();">
                <div class="col-md-2 col-sm-6">
                    <label class="form-label mb-1">{{ __('Created From') }}</label>
                    <input type="date" id="filter-from" class="form-control form-control-sm" />
                </div>
                <div class="col-md-2 col-sm-6">
                    <label class="form-label mb-1">{{ __('Created To') }}</label>
                    <input type="date" id="filter-to" class="form-control form-control-sm" />
                </div>
                <div class="col-md-2 col-sm-6">
                    <label class="form-label mb-1">{{ __('Assigned Agent') }}</label>
                    <select id="filter-assigned" class="form-select form-select-sm">
                        <option value="">{{ __('All Agents') }}</option>
                        @foreach($assignedUsers as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-sm-6">
                    <label class="form-label mb-1">{{ __('Client Status') }}</label>
                    <select id="filter-status" class="form-select form-select-sm">
                        <option value="">{{ __('All Statuses') }}</option>
                        @foreach($leadStatuses as $status)
                            <option value="{{ $status }}">{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 col-sm-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-fill">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 4h16v2.172a2 2 0 0 1 -.586 1.414l-4.828 4.828a2 2 0 0 0 -.586 1.414v3.172l-4 4v-7.172a2 2 0 0 0 -.586 -1.414l-4.828 -4.828a2 2 0 0 1 -.586 -1.414v-2.172z"/></svg>
                        {{ __('Apply Filters') }}
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="resetFilters()">
                        {{ __('Reset') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Map Card --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">{{ __('Geographic Concentration') }}</h3>
            <div class="text-secondary small">
                {{ __('Zoom in to inspect regional and localized client clusters') }}
            </div>
        </div>
        <div class="card-body p-0">
            <div id="map-container">
                <div id="cluster-map"></div>
                <div id="map-spinner" class="map-spinner-overlay">
                    <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                    <span>{{ __('Updating clusters...') }}</span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
@include('admin.client-map._partials.index.script')
@endpush
