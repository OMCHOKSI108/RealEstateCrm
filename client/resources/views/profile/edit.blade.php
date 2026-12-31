@extends('layouts.app')

@section('title', __('Profile'))
@section('page-title', __('My Profile'))

@section('breadcrumbs')
<li class="breadcrumb-item active" aria-current="page">{{ __('My Profile') }}</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        @include('profile._partials.edit.email-mode-select')

        <!-- Two-Factor Authentication -->
        @include('profile._partials.edit.password')
    </div>
</div>
@push('scripts')
<script>
document.getElementById('email-mode-select').addEventListener('change', function() {
    document.getElementById('personal-email-fields').style.display = this.value === 'personal' ? '' : 'none';
});
</script>
@endpush
@endsection
