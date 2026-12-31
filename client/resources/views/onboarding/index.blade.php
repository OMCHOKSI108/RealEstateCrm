@extends('layouts.auth')

@section('title', __('Set up your workspace'))
@section('auth-container-class', 'container-xl crm-onboarding')

@section('content')
<div class="d-flex align-items-center justify-content-between gap-3 mb-4">
    <div class="d-flex align-items-center gap-3">
        @if($step === 2)
            <a href="{{ route('onboarding.index', ['step' => 1]) }}" class="btn btn-outline-secondary btn-sm">← {{ __('Back to company') }}</a>
        @elseif($step === 3)
            <a href="{{ route('onboarding.index', ['step' => 2]) }}" class="btn btn-outline-secondary btn-sm">← {{ __('Back to team') }}</a>
        @elseif(! $user->needsWorkspaceSetup())
            <a href="{{ route('settings.index', ['tab' => 'general']) }}" class="btn btn-outline-secondary btn-sm">← {{ __('Back to settings') }}</a>
        @endif
        <span class="text-secondary small">{{ __('Workspace setup') }}</span>
    </div>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-ghost-secondary btn-sm">{{ __('Sign out') }}</button>
    </form>
</div>
<div class="mb-4">
    <h1 class="mb-2">{{ __('Make this workspace yours') }}</h1>
    <p class="text-secondary mb-0">{{ __('Add your company details, choose your team, and start with your own leads and deals.') }}</p>
</div>
@if(session('success'))
    <div class="alert alert-success" role="status">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger" role="alert">
        <div class="fw-semibold mb-1">{{ __('Please check the following:') }}</div>
        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
<ol class="crm-setup-steps list-unstyled mb-4" aria-label="{{ __('Setup progress') }}">
    @foreach([1 => __('Company'), 2 => __('Team'), 3 => __('Ready')] as $number => $label)
        <li class="{{ $step === $number ? 'is-current' : '' }}" @if($step === $number) aria-current="step" @endif>
            @if($hasCompanyProfile && $step !== $number)
                <a href="{{ route('onboarding.index', ['step' => $number]) }}" class="d-inline-flex align-items-center gap-2 text-reset text-decoration-none">
                    <span class="crm-setup-number" aria-hidden="true">{{ $number }}</span>
                    <span>{{ $label }}</span>
                </a>
            @else
                <span class="crm-setup-number" aria-hidden="true">{{ $number }}</span>
                <span>{{ $label }}</span>
            @endif
        </li>
    @endforeach
</ol>
@if($isDemoWorkspace)
    @include('onboarding.partials.demo')
@endif
@if($step === 1)
    @include('onboarding.partials.company')
@elseif($step === 2)
    @include('onboarding.partials.team')
@else
    <div class="card">
        <div class="card-body">
            <h2>{{ __('Your workspace is ready') }}</h2>
            <p class="text-secondary">{{ __('Your company profile has been saved. Add leads, properties, and deals whenever you are ready.') }}</p>
            <dl class="row mb-4">
                <dt class="col-sm-4">{{ __('Company') }}</dt><dd class="col-sm-8">{{ $tenant->branding_name }}</dd>
                <dt class="col-sm-4">{{ __('Team members') }}</dt><dd class="col-sm-8">{{ $teamMembers->count() + 1 }}</dd>
            </dl>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('onboarding.index', ['step' => 2]) }}" class="btn btn-outline-secondary">← {{ __('Back to team') }}</a>
                <form method="POST" action="{{ route('onboarding.complete') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">{{ __('Open my workspace') }}</button>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection
