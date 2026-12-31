@extends('layouts.app')

@section('title', __('Webhook Integration Recipes'))
@section('page-title', __('Webhook Integration Recipes'))

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('settings.index', ['tab' => 'webhooks']) }}">{{ __('Settings') }}</a></li>
<li class="breadcrumb-item active" aria-current="page">{{ __('Webhook Recipes') }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        {{-- How Webhooks Work --}}
        @include('webhooks._partials.recipes.panel-2')

        {{-- Available Events --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12h4l3 8l4 -16l3 8h4"/></svg>
                    {{ __('Available Events') }}
                </h3>
            </div>
            <div class="card-body">
                <div class="accordion" id="events-accordion">
                    {{-- lead.created --}}
                    @include('webhooks._partials.recipes.event-lead-created')

                    {{-- lead.updated --}}
                    @include('webhooks._partials.recipes.event-lead-updated')

                    {{-- lead.status_changed --}}
                    @include('webhooks._partials.recipes.event-lead-status')

                    {{-- deal.stage_changed --}}
                    @include('webhooks._partials.recipes.event-deal-stage')

                    {{-- buyer.notified --}}
                    @include('webhooks._partials.recipes.event-buyer-notified')

                    {{-- activity.logged --}}
                    @include('webhooks._partials.recipes.event-activity-logged')

                    {{-- sequence.step_executed --}}
                    @include('webhooks._partials.recipes.event-sequence-step')
                </div>
            </div>
        </div>

        {{-- Zapier Recipes --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12l-8 -4.5v9l8 4.5v-9z"/><path d="M12 12l8 -4.5v9l-8 4.5v-9z"/><path d="M12 2.5l8 4.5l-8 4.5l-8 -4.5z"/></svg>
                    {{ __('Zapier Recipes') }}
                </h3>
            </div>
            @include('webhooks._partials.recipes.zapier-accordion')
        </div>

        {{-- Make (Integromat) Recipes --}}
        @include('webhooks._partials.recipes.make-accordion')

        {{-- Custom Webhook / Developer Section --}}
        @include('webhooks._partials.recipes.your-endpoint')
    </div>

    {{-- Sidebar --}}
    @include('webhooks._partials.recipes.panel')
</div>
@endsection
