<div class="crm-sidebar-mode px-3 py-2 mt-2">
                        @php $isRE = ($businessMode ?? 'wholesale') === 'realestate'; @endphp
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar avatar-xs {{ $isRE ? 'bg-teal' : 'bg-blue' }} text-white" style="width: 22px; height: 22px; font-size: 0.6rem;">
                                @if($isRE)
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M5 21v-14l8 -4v18"/><path d="M19 21v-10l-6 -4"/><path d="M9 9l0 .01"/><path d="M9 12l0 .01"/><path d="M9 15l0 .01"/><path d="M9 18l0 .01"/></svg>
                                @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="14" height="14" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M9 8l1 0"/><path d="M9 12l1 0"/><path d="M9 16l1 0"/><path d="M14 8l1 0"/><path d="M14 12l1 0"/><path d="M14 16l1 0"/><path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16"/></svg>
                                @endif
                            </span>
                            <div style="line-height: 1.2;">
                                <div class="crm-sidebar-mode-title">{{ $isRE ? __('Real Estate Agent') : __('Wholesale') }}</div>
                                <div class="crm-sidebar-mode-caption">{{ __('Mode') }}</div>
                            </div>
                        </div>
                    </div>