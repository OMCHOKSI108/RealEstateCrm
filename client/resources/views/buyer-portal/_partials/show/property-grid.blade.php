<div class="row g-4" id="property-grid">
                @foreach($properties as $property)
                    <div class="property-item"
                         data-type="{{ $property->property_type }}"
                         data-city="{{ $property->city }}"
                         data-beds="{{ $property->bedrooms ?? 0 }}"
                         data-search="{{ strtolower(trim($property->address . ' ' . $property->city . ' ' . $property->state . ' ' . $property->zip_code)) }}">
                        <article class="property-card">
                            <span class="bp-property-number" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    @if($property->property_type)
                                        <span class="property-type-badge">{{ __(ucwords(str_replace('_', ' ', $property->property_type))) }}</span>
                                    @endif
                                    @if($property->condition)
                                        @php
                                            $condClass = match(strtolower($property->condition)) {
                                                'excellent' => 'condition-excellent',
                                                'good' => 'condition-good',
                                                'fair' => 'condition-fair',
                                                'poor', 'distressed' => 'condition-poor',
                                                default => 'condition-fair',
                                            };
                                        @endphp
                                        <span class="property-condition {{ $condClass }}">{{ __(ucfirst($property->condition)) }}</span>
                                    @endif
                                </div>

                                <h5 class="property-title mb-1">
                                    {{ $property->address }}
                                </h5>
                                <p class="text-muted small mb-3">
                                    {{ $property->city }}, {{ $property->state }} {{ $property->zip_code }}
                                </p>

                                @php $displayPrice = $isRE ? $property->list_price : $property->estimated_value; @endphp
                                @if($displayPrice !== null)
                                    <div class="property-value mb-3">{{ \Fmt::currency($displayPrice) }}</div>
                                    <span class="text-muted small">{{ $isRE ? __('List Price') : __('Est. Value') }}</span>
                                @endif

                                <div class="d-flex flex-wrap gap-3">
                                    @if($property->bedrooms)
                                        <div class="property-stat">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7v11m0-4h18m0 4v-8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2m4-2V7a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v4"/></svg>
                                            <strong>{{ $property->bedrooms }}</strong> {{ __('Beds') }}
                                        </div>
                                    @endif
                                    @if($property->bathrooms)
                                        <div class="property-stat">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h16a1 1 0 0 1 1 1v3a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4v-3a1 1 0 0 1 1-1zm12-6a2 2 0 0 0-2-2H8"/><path d="M6 12V5a1 1 0 0 1 1-1h0"/></svg>
                                            <strong>{{ $property->bathrooms }}</strong> {{ __('Baths') }}
                                        </div>
                                    @endif
                                    @if($property->square_footage)
                                        <div class="property-stat">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/></svg>
                                            <strong>{{ number_format($property->square_footage) }}</strong> {{ __('sq ft') }}
                                        </div>
                                    @endif
                                    @if($property->year_built)
                                        <div class="property-stat">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                            <strong>{{ $property->year_built }}</strong>
                                        </div>
                                    @endif
                                </div>
                                <a href="#register" class="editorial-text-link mt-4">{{ __('Enquire with our team') }} <span aria-hidden="true">↗</span></a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>