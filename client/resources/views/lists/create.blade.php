@extends('layouts.app')

@section('title', __('Import Lead List'))
@section('page-title', __('Import Lead List'))

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('lists.index') }}">{{ __('Lists') }}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ __('Import') }}</li>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('Import Lead List') }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('lists.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label required">{{ __('List Name') }}</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label required">{{ __('List Type') }}</label>
                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                    <option value="">{{ __('Select type...') }}</option>
                    @if(($businessMode ?? 'wholesale') === 'realestate')
                    @foreach([
                        'open_house' => __('Open House'),
                        'website' => __('Website'),
                        'referral' => __('Referral'),
                        'zillow' => __('Zillow'),
                        'realtor_com' => __('Realtor.com'),
                        'sphere' => __('Sphere of Influence'),
                        'past_client' => __('Past Client'),
                        'sign_call' => __('Sign Call'),
                        'social_media' => __('Social Media'),
                        'custom' => __('Custom'),
                    ] as $val => $label)
                        <option value="{{ $val }}" {{ old('type') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                    @else
                    @foreach([
                        'tax_delinquent' => __('Tax Delinquent'),
                        'probate' => __('Probate'),
                        'code_violation' => __('Code Violation'),
                        'absentee_owner' => __('Absentee Owner'),
                        'pre_foreclosure' => __('Pre-Foreclosure'),
                        'divorce' => __('Divorce'),
                        'utility_shutoff' => __('Utility Shutoff'),
                        'vacant' => __('Vacant'),
                        'driving_for_dollars' => __('Driving for Dollars'),
                        'custom' => __('Custom'),
                    ] as $val => $label)
                        <option value="{{ $val }}" {{ old('type') == $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                    @endif
                </select>
                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label required">{{ __('CSV File') }}</label>
                <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".csv" required>
                @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div id="csv-preview" style="display:none;" class="mb-3">
                <div class="card-header px-0">
                    <h4 class="card-title">{{ __('CSV Preview (First 5 Rows)') }}</h4>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered" id="preview-table">
                        <thead id="preview-thead"></thead>
                        <tbody id="preview-tbody"></tbody>
                    </table>
                </div>
            </div>
            <div class="alert alert-info" id="csv-format-info">
                <h4 class="alert-title">{{ __('Expected CSV Format') }}</h4>
                <p class="mb-0">{{ __('Your CSV file should include the following columns in this order:') }}<br>
                <code>first_name, last_name, phone, email, address</code><br>
                {{ __('The first row should be a header row. Each subsequent row represents one lead record.') }}</p>
            </div>

            <div class="mb-3" id="saved-mapping-controls" style="display:none;">
                <div class="d-flex gap-2 align-items-center">
                    <select class="form-select form-select-sm" id="load-mapping-select" style="width:auto;">
                        <option value="">{{ __('Load Saved Mapping...') }}</option>
                    </select>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="save-mapping-btn">{{ __('Save This Mapping') }}</button>
                </div>
            </div>
            @if(auth()->user()->tenant->ai_enabled)
            <div id="csv-mapping-preview" class="mb-3" style="display:none;">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">{{ __('AI Column Mapping Preview') }}</h4>
                        <span id="csv-mapping-status" class="badge bg-blue-lt">{{ __('Analyzing...') }}</span>
                    </div>
                    <div class="card-body p-0">
                        <div id="csv-mapping-loading" class="text-center py-4">
                            <div class="spinner-border spinner-border-sm text-purple"></div>
                            <span class="text-secondary ms-2">{{ __('AI is analyzing your CSV columns...') }}</span>
                        </div>
                        <div id="csv-mapping-table" style="display:none;"></div>
                        <div id="csv-mapping-error" class="alert alert-warning m-3" style="display:none;"></div>
                    </div>
                </div>
            </div>
            @endif
            <div class="mb-3">
                <label class="form-label fw-bold">{{ __('Duplicate Handling') }}</label>
                <div class="form-selectgroup">
                    <label class="form-selectgroup-item">
                        <input type="radio" name="dedupe_strategy" value="skip" class="form-selectgroup-input" checked>
                        <span class="form-selectgroup-label">{{ __('Skip Duplicates') }}</span>
                    </label>
                    <label class="form-selectgroup-item">
                        <input type="radio" name="dedupe_strategy" value="update" class="form-selectgroup-input">
                        <span class="form-selectgroup-label">{{ __('Update Existing') }}</span>
                    </label>
                    <label class="form-selectgroup-item">
                        <input type="radio" name="dedupe_strategy" value="create_new" class="form-selectgroup-input">
                        <span class="form-selectgroup-label">{{ __('Create New') }}</span>
                    </label>
                </div>
                <small class="form-hint">{{ __('How to handle leads that already exist (matched by phone or address).') }}</small>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('lists.index') }}" class="btn btn-outline-secondary me-2">{{ __('Cancel') }}</a>
                <button type="submit" class="btn btn-primary">{{ __('Import') }}</button>
            </div>
        </form>
    </div>
</div>
@push('scripts')
@include('lists._partials.create.eschtml')
@endpush
@if(auth()->user()->tenant->ai_enabled)
@push('scripts')
@include('lists._partials.create.file')
@endpush
@endif
@endsection
