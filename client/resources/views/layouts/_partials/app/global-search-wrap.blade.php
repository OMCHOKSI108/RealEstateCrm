<div class="row g-2 align-items-center">
                        <div class="col">
                            <h2 class="page-title @yield('page-title-class')">
                                @yield('page-title', __('Dashboard'))
                            </h2>
                        </div>
                        <div class="col-auto ms-auto d-flex align-items-center">
                            <div class="crm-top-nav-capsule">
                                <!-- Global Search -->
                                <div class="position-relative" id="global-search-wrap" style="width: 260px;">
                                    <form action="{{ route('search') }}" method="GET" autocomplete="off" role="search">
                                        <div class="input-icon">
                                            <span class="input-icon-addon">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="10" cy="10" r="7"/><line x1="21" y1="21" x2="15" y2="15"/></svg>
                                            </span>
                                            <input type="search" name="q" id="global-search-input" class="form-control form-control-sm" placeholder="{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Search leads, transactions, clients...') : __('Search leads, deals, buyers...') }}" value="" aria-label="{{ __('Search') }}">
                                        </div>
                                    </form>
                                    <div id="search-results-dropdown" class="dropdown-menu w-100 p-0" role="listbox" aria-live="polite" style="display:none; position:absolute; top:100%; left:0; z-index:1050; max-height:360px; overflow-y:auto;"></div>
                                </div>
                                <!-- Recently Viewed -->
                                <div class="dropdown" id="recently-viewed-dropdown">
                                    <a href="#" class="btn btn-ghost-secondary btn-icon" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-label="{{ __('Recently Viewed') }}" title="{{ __('Recently Viewed') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 15"/></svg>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow" style="min-width: 280px;">
                                        <h6 class="dropdown-header">{{ __('Recently Viewed') }}</h6>
                                        <div id="recently-viewed-list">
                                            <div class="dropdown-item text-muted small text-center py-2">{{ __('No recent items') }}</div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Notification Bell -->
                                <div class="dropdown" id="notification-bell">
                                    <a href="#" class="btn btn-ghost-secondary btn-icon position-relative" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="{{ __('Notifications') }}" id="notification-toggle">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 5a2 2 0 0 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2-3v-3a7 7 0 0 1 4-6"/><path d="M9 17v1a3 3 0 0 0 6 0v-1"/></svg>
                                        <span class="badge bg-red badge-notification badge-pill" id="notif-badge" style="display:none;"></span>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow p-0" style="width: 360px; max-height: 440px; overflow: hidden;">
                                        <div class="d-flex align-items-center justify-content-between px-3 py-2 border-bottom">
                                            <h6 class="m-0">{{ __('Notifications') }}</h6>
                                            <a href="#" class="small text-muted" id="notif-mark-all" style="display:none;" onclick="markAllNotificationsRead(event)">{{ __('Mark all read') }}</a>
                                        </div>
                                        <div id="notif-list" style="max-height: 340px; overflow-y: auto;">
                                            <div class="text-center text-muted py-4" id="notif-empty">{{ __('No notifications') }}</div>
                                        </div>
                                        <div class="border-top px-3 py-2 text-center">
                                            <a href="{{ route('notifications.index') }}" class="small">{{ __('View all notifications') }}</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Dark Mode Toggle -->
                                <button class="btn btn-ghost-secondary btn-icon" id="theme-toggle" title="{{ __('Toggle Dark Mode') }}" onclick="toggleTheme()">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon theme-icon-light" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z"/></svg>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon theme-icon-dark" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round" style="display:none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="4"/><path d="M3 12h1m8-9v1m8 8h1m-9 8v1m-6.4-15.4l.7.7m12.1-.7l-.7.7m0 11.4l.7.7m-12.1-.7l-.7.7"/></svg>
                                </button>
                                <!-- User Dropdown -->
                                <div class="dropdown">
                                    <a href="#" class="btn btn-outline-secondary crm-user-pill" data-bs-toggle="dropdown">
                                        {{ auth()->user()->name }}
                                        <span class="badge bg-secondary-lt ms-1">{{ __(ucwords(str_replace('_', ' ', auth()->user()->role->name))) }}</span>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="{{ route('profile.edit') }}">{{ __('My Profile') }}</a>
                                        @if(auth()->user()->isAdmin())
                                        <a class="dropdown-item" href="{{ route('settings.index') }}">{{ __('Settings') }}</a>
                                        @endif
                                        <div class="dropdown-divider"></div>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">{{ __('Logout') }}</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>