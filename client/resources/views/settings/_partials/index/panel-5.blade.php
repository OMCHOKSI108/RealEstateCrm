<div class="row mb-3">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="mb-2">
                                    <strong>{{ __('Wholesaling') }}</strong><br>
                                    <span class="text-secondary">{{ __('ARV/MAO worksheet, distress markers, assignment fees, buyer matching and the Disposition Room.') }}</span>
                                </div>
                                <div>
                                    <strong>{{ __('Real Estate Agent / Broker') }}</strong><br>
                                    <span class="text-secondary">{{ __('Listings, showings, open houses, offer tracking and commissions.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-secondary">{{ __('Current mode') }}</div>
                                <div class="h3 mb-0">
                                    {{ __(\App\Services\BusinessModeService::MODES[$businessModeImpact['current']] ?? $businessModeImpact['current']) }}
                                </div>
                                <small class="text-secondary">
                                    {{ __('Modules belonging to the other mode are hidden, not missing.') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>