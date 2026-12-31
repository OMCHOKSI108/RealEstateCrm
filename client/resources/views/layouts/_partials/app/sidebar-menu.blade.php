<aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark" aria-label="{{ __('Main navigation') }}">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>
                @if($brandName || $brandLogo)
                <h1 class="navbar-brand navbar-brand-autodark" style="margin-bottom: 0;">
                    <a href="{{ route('dashboard') }}">
                        @if($brandLogo)
                            <img src="{{ asset('storage/' . $brandLogo) }}" alt="" style="max-height: 56px; max-width: 220px;">
                        @endif
                        @if($brandName)
                            <span class="text-wrap">{{ $brandName }}</span>
                        @endif
                    </a>
                </h1>
                @endif
                <div class="collapse navbar-collapse" id="sidebar-menu">
                    <ul class="navbar-nav pt-lg-1" role="list">

                        {{-- ── CRM ─────────────────────────────────── --}}
                        <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('dashboard') }}" {{ request()->is('dashboard') ? 'aria-current=page' : '' }}>
                                <span class="nav-link-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><polyline points="5 12 3 12 12 3 21 12 19 12"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg>
                                </span>
                                <span class="nav-link-title">{{ __('Dashboard') }}</span>
                            </a>
                        </li>

                        @if(auth()->user()->canManageLeads())
                        <li class="nav-item {{ request()->is('leads*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('leads.index') }}">
                                <span class="nav-link-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="9" cy="7" r="4"/><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/></svg>
                                </span>
                                <span class="nav-link-title">{{ __('Leads') }}</span>
                            </a>
                        </li>
                        @endif

                        @if(($businessMode ?? 'wholesale') === 'realestate')
                        <li class="nav-item {{ request()->is('listings*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('listings.index') }}">
                                <span class="nav-link-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M9 8l1 0"/><path d="M9 12l1 0"/><path d="M9 16l1 0"/><path d="M14 8l1 0"/><path d="M14 12l1 0"/><path d="M14 16l1 0"/><path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16"/></svg>
                                </span>
                                <span class="nav-link-title">{{ __('Listings') }}</span>
                            </a>
                        </li>
                        @endif

                        @unless(auth()->user()->isDispositionAgent())
                        <li class="nav-item {{ request()->is('properties*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('properties.index') }}">
                                <span class="nav-link-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M5 21v-14l8 -4v18"/><path d="M19 21v-10l-6 -4"/><path d="M9 9l0 .01"/><path d="M9 12l0 .01"/><path d="M9 15l0 .01"/></svg>
                                </span>
                                <span class="nav-link-title">{{ __('Properties') }}</span>
                            </a>
                        </li>
                        @endunless

                        @if(($businessMode ?? 'wholesale') === 'realestate')
                        <li class="nav-item {{ request()->is('showings*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('showings.index') }}">
                                <span class="nav-link-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>
                                </span>
                                <span class="nav-link-title">{{ __('Showings') }}</span>
                            </a>
                        </li>
                        <li class="nav-item {{ request()->is('open-houses*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('open-houses.index') }}">
                                <span class="nav-link-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l-2 0l9 -9l9 9l-2 0"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/><path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/></svg>
                                </span>
                                <span class="nav-link-title">{{ __('Open Houses') }}</span>
                            </a>
                        </li>
                        @endif

                        @unless(auth()->user()->isFieldScout())
                        <li class="nav-item {{ request()->is('pipeline*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('pipeline') }}">
                                <span class="nav-link-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><rect x="14" y="14" width="6" height="6" rx="1"/></svg>
                                </span>
                                <span class="nav-link-title">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Transactions') : __('Pipeline') }}</span>
                            </a>
                        </li>
                        @endunless

                        @if(auth()->user()->canManageBuyers())
                        <li class="nav-item {{ request()->is('buyers*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('buyers.index') }}">
                                <span class="nav-link-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3m0 4v3a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-12"/><path d="M20 12v4h-4a2 2 0 0 1 0 -4h4"/></svg>
                                </span>
                                <span class="nav-link-title">{{ $modeTerms['buyer_label'] ?? __('Buyers') }}</span>
                            </a>
                        </li>
                        @endif

                        @unless(auth()->user()->isFieldScout())
                        <li class="nav-item {{ request()->is('calendar*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('calendar.index') }}">
                                <span class="nav-link-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><rect x="4" y="5" width="16" height="16" rx="2"/><line x1="16" y1="3" x2="16" y2="7"/><line x1="8" y1="3" x2="8" y2="7"/><line x1="4" y1="11" x2="20" y2="11"/><line x1="11" y1="15" x2="12" y2="15"/><line x1="12" y1="15" x2="12" y2="18"/></svg>
                                </span>
                                <span class="nav-link-title">{{ __('Calendar') }}</span>
                            </a>
                        </li>
                        @endunless

                        @unless(auth()->user()->isFieldScout())
                        <li class="nav-item {{ request()->is('activities*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('activities.index') }}">
                                <span class="nav-link-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12h4l3 8l4 -16l3 8h4"/></svg>
                                </span>
                                <span class="nav-link-title">{{ __('Activity Feed') }}</span>
                            </a>
                        </li>
                        @endunless

                        @if(auth()->user()->isAdmin())
                        {{-- ── MARKETING ───────────────────────────── --}}
                        @php $marketingActive = request()->is('sequences*') || request()->is('lists*') || request()->is('campaigns*') || request()->is('workflows*') || request()->is('goals*') || request()->is('tags*') || request()->is('document-templates*'); @endphp
                        @include('layouts._partials.app.panel-5')

                        {{-- ── INSIGHTS ────────────────────────────── --}}
                        @php $insightsActive = request()->is('reports*') || request()->is('audit-log*') || request()->is('ai-history*') || request()->is('admin/client-map*'); @endphp
                        @include('layouts._partials.app.panel-4')

                        {{-- ── SYSTEM ──────────────────────────────── --}}
                        @php $systemActive = request()->is('settings*') || request()->is('api-docs*') || request()->is('error-logs*'); @endphp
                        @include('layouts._partials.app.panel-3')
                        @endif

                        {{-- ── HELP (always visible) ──────────────── --}}
                        <li class="nav-label mt-3 px-3"><hr class="my-0" style="border-color: rgba(255,255,255,0.1);"></li>
                        <li class="nav-item {{ request()->is('help*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('help.index') }}">
                                <span class="nav-link-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><line x1="12" y1="17" x2="12" y2="17.01"/><path d="M12 13.5a1.5 1.5 0 0 1 1 -1.5a2.6 2.6 0 1 0 -3 -4"/></svg>
                                </span>
                                <span class="nav-link-title">{{ __('Help') }}</span>
                            </a>
                        </li>
                    </ul>
                    {{-- ── Mode Indicator ──────────────────────── --}}
                    @include('layouts._partials.app.panel-2')
                </div>
            </div>
        </aside>