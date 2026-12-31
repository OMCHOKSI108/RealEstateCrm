@extends('layouts.app')

@section('title', __('Roles & Permissions'))
@section('page-title', __('Roles & Permissions'))

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('settings.index') }}">{{ __('Settings') }}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ __('Roles & Permissions') }}</li>
@endsection

@section('content')
<div class="container-xl">
    <div class="page-header d-print-none mb-3">
        <div class="row align-items-center">
            <div class="col-auto">
                <h2 class="page-title">{{ __('Roles & Permissions') }}</h2>
                <div class="text-secondary mt-1">{{ __('Manage who can access what in your CRM. System roles provide defaults; custom roles let you fine-tune access.') }}</div>
            </div>
            <div class="col-auto ms-auto">
                <a href="#" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-plus" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    {{ __('Create Role') }}
                </a>
            </div>
        </div>
    </div>

    {{-- Role Cards --}}
    @include('settings._partials.roles.panel')

    {{-- Permission Editor for selected role --}}
    @if($selectedRole && $selectedRole->name !== 'admin')
    @include('settings._partials.roles.permission-editor')
    @elseif(!$selectedRole)
    <div class="card bg-transparent border-0 shadow-none">
        <div class="card-body text-center py-5 text-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg mb-2" width="40" height="40" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 12l2 2l4 -4" /><path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" /></svg>
            <p class="mb-0">{{ __('Select a role above to edit its permissions.') }}</p>
        </div>
    </div>
    @endif
</div>

{{-- Create Role Modal --}}
<div class="modal modal-blur fade" id="createRoleModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST" action="{{ route('settings.createRole') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Create Custom Role') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">{{ __('Role Name') }}</label>
                        <input type="text" name="display_name" class="form-control" placeholder="{{ __('e.g. Team Lead, Virtual Assistant') }}" required maxlength="100" autofocus>
                        <small class="form-hint">{{ __('Give the role a clear, descriptive name. A system key will be generated automatically.') }}</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('Create Role') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@include('settings._partials.roles.updatecount')
@endpush
