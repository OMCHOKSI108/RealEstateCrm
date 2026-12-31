@extends('layouts.app')

@section('title', __('Calendar'))
@section('page-title', __('Calendar'))

@section('breadcrumbs')
<li class="breadcrumb-item active" aria-current="page">{{ __('Calendar') }}</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <div class="d-flex align-items-center justify-content-between w-100">
            <button class="btn btn-ghost-secondary btn-icon" id="cal-prev">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z"/><polyline points="15 6 9 12 15 18"/></svg>
            </button>
            <h3 class="card-title mb-0" id="cal-title"></h3>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary btn-sm" id="cal-today">{{ __('Today') }}</button>
                <a href="{{ route('calendar.sync') }}" class="btn btn-outline-primary btn-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"/><path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"/></svg>
                    {{ __('Sync') }}
                </a>
                <button class="btn btn-ghost-secondary btn-icon" id="cal-next">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z"/><polyline points="9 6 15 12 9 18"/></svg>
                </button>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="d-flex flex-wrap mb-2 px-3 pt-2 gap-3">
            <span class="d-flex align-items-center gap-1"><span class="cal-dot" style="background:#206bc4;"></span> <small class="text-muted">{{ __('Task') }}</small></span>
            <span class="d-flex align-items-center gap-1"><span class="cal-dot" style="background:#2fb344;"></span> <small class="text-muted">{{ __('Completed') }}</small></span>
            <span class="d-flex align-items-center gap-1"><span class="cal-dot" style="background:#d63939;"></span> <small class="text-muted">{{ __('Overdue') }}</small></span>
            <span class="d-flex align-items-center gap-1"><span class="cal-dot" style="background:#ae3ec9;"></span> <small class="text-muted">{{ __('Meeting') }}</small></span>
            <span class="d-flex align-items-center gap-1"><span class="cal-dot" style="background:#0ca678;"></span> <small class="text-muted">{{ __('Call') }}</small></span>
            @if(($businessMode ?? 'wholesale') === 'realestate')
            <span class="d-flex align-items-center gap-1"><span class="cal-dot" style="background:#f76707;"></span> <small class="text-muted">{{ __('Showing') }}</small></span>
            <span class="d-flex align-items-center gap-1"><span class="cal-dot" style="background:#0ca678;"></span> <small class="text-muted">{{ __('Open House') }}</small></span>
            @endif
        </div>
        <table class="table table-bordered mb-0" id="cal-table">
            <thead>
                <tr>
                    <th class="text-center py-2" style="width:14.28%">{{ __('Sun') }}</th>
                    <th class="text-center py-2" style="width:14.28%">{{ __('Mon') }}</th>
                    <th class="text-center py-2" style="width:14.28%">{{ __('Tue') }}</th>
                    <th class="text-center py-2" style="width:14.28%">{{ __('Wed') }}</th>
                    <th class="text-center py-2" style="width:14.28%">{{ __('Thu') }}</th>
                    <th class="text-center py-2" style="width:14.28%">{{ __('Fri') }}</th>
                    <th class="text-center py-2" style="width:14.28%">{{ __('Sat') }}</th>
                </tr>
            </thead>
            <tbody id="cal-body"></tbody>
        </table>
    </div>
</div>

@push('styles')
@include('calendar._partials.index.style')
@endpush

@push('scripts')
@include('calendar._partials.index.render')
@endpush
@endsection
