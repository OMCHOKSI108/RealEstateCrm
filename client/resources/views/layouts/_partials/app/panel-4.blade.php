<li class="nav-item dropdown {{ $insightsActive ? 'active' : '' }}">
                            <a class="nav-link dropdown-toggle" href="#sidebar-insights" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="{{ $insightsActive ? 'true' : 'false' }}">
                                <span class="nav-link-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="4" y1="19" x2="20" y2="19"/><polyline points="4 15 8 9 12 11 16 6 20 10"/></svg>
                                </span>
                                <span class="nav-link-title">{{ __('Insights') }}</span>
                            </a>
                            <div class="dropdown-menu {{ $insightsActive ? 'show' : '' }}">
                                <a class="dropdown-item {{ request()->is('admin/client-map*') ? 'active' : '' }}" href="{{ route('admin.client-map.index') }}">{{ __('Client Map') }}</a>
                                <a class="dropdown-item {{ request()->is('reports*') ? 'active' : '' }}" href="{{ route('reports.index') }}">{{ __('Reports') }}</a>
                                <a class="dropdown-item {{ request()->is('audit-log*') ? 'active' : '' }}" href="{{ route('audit-log.index') }}">{{ __('Audit Log') }}</a>
                                <a class="dropdown-item {{ request()->is('ai-history*') ? 'active' : '' }}" href="{{ route('ai-log.index') }}">{{ __('AI History') }}</a>
                            </div>
                        </li>