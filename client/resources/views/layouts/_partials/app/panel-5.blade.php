<li class="nav-item dropdown {{ $marketingActive ? 'active' : '' }}">
                            <a class="nav-link dropdown-toggle" href="#sidebar-marketing" data-bs-toggle="dropdown" data-bs-auto-close="false" role="button" aria-expanded="{{ $marketingActive ? 'true' : 'false' }}">
                                <span class="nav-link-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 8a3 3 0 0 1 0 6"/><path d="M10 8v11a1 1 0 0 1 -1 1h-1a1 1 0 0 1 -1 -1v-5"/><path d="M12 8h0l4.524 -3.77a.9 .9 0 0 1 1.476 .692v12.156a.9 .9 0 0 1 -1.476 .692l-4.524 -3.77h-8a1 1 0 0 1 -1 -1v-4a1 1 0 0 1 1 -1h8"/></svg>
                                </span>
                                <span class="nav-link-title">{{ __('Marketing') }}</span>
                            </a>
                            <div class="dropdown-menu {{ $marketingActive ? 'show' : '' }}">

                                <a class="dropdown-item {{ request()->is('sequences*') ? 'active' : '' }}" href="{{ route('sequences.index') }}">{{ __('Sequences') }}</a>
                                <a class="dropdown-item {{ request()->is('lists*') ? 'active' : '' }}" href="{{ route('lists.index') }}">{{ __('Lists') }}</a>
                                <a class="dropdown-item {{ request()->is('campaigns*') ? 'active' : '' }}" href="{{ route('campaigns.index') }}">{{ __('Campaigns') }}</a>
                                <a class="dropdown-item {{ request()->is('workflows*') ? 'active' : '' }}" href="{{ route('workflows.index') }}">{{ __('Workflows') }}</a>
                                <a class="dropdown-item {{ request()->is('goals*') ? 'active' : '' }}" href="{{ route('goals.index') }}">{{ __('Goals') }}</a>
                                <a class="dropdown-item {{ request()->is('tags*') ? 'active' : '' }}" href="{{ route('tags.index') }}">{{ __('Tags') }}</a>
                                <a class="dropdown-item {{ request()->is('document-templates*') ? 'active' : '' }}" href="{{ route('document-templates.index') }}">{{ __('Documents') }}</a>
                            </div>
                        </li>