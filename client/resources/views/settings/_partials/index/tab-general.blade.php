<div class="tab-pane active show" id="tab-general">
                @include('settings._partials.index.theme-color')

                <hr class="my-4">

                <h4 class="mb-1">{{ __('Business Mode') }}</h4>
                <p class="text-secondary">
                    {{ __('RRRGroupCRM ships two products in one. The mode decides which modules, pipeline stages, lead statuses and team roles exist for this workspace.') }}
                </p>

                @include('settings._partials.index.panel-5')

                <div class="alert alert-danger">
                    <h4 class="alert-title">{{ __('Switching mode does not migrate your data') }}</h4>
                    <p class="mb-2">
                        {{ __('Pipeline stages and lead statuses are stored as raw values, and the two modes use different vocabularies. Nothing is converted for you, and there is no automatic way back.') }}
                    </p>
                    <p class="mb-2">
                        {{ __('Switching to :mode right now would leave these records holding a stage or status that does not exist in the new mode:', [
                            'mode' => __(\App\Services\BusinessModeService::MODES[$businessModeImpact['target']] ?? $businessModeImpact['target']),
                        ]) }}
                    </p>
                    <ul class="mb-2">
                        <li>{{ trans_choice('{0} No deals affected|{1} :count deal|[2,*] :count deals', $businessModeImpact['deals'], ['count' => $businessModeImpact['deals']]) }}</li>
                        <li>{{ trans_choice('{0} No leads affected|{1} :count lead|[2,*] :count leads', $businessModeImpact['leads'], ['count' => $businessModeImpact['leads']]) }}</li>
                    </ul>
                    <p class="mb-0">
                        {{ __('Those records keep working but will show an unrecognised stage until you remap them yourself, either in bulk from the pipeline or directly in the database. Take a backup first.') }}
                    </p>
                </div>

                <form action="{{ route('settings.updateBusinessMode') }}" method="POST" class="row g-2 align-items-end">
                    @csrf
                    @method('PUT')
                    <div class="col-md-4">
                        <label class="form-label">{{ __('Switch to') }}</label>
                        <select name="business_mode" class="form-select">
                            @foreach(\App\Services\BusinessModeService::MODES as $value => $label)
                                <option value="{{ $value }}" {{ $businessModeImpact['current'] === $value ? '' : 'selected' }}>{{ __($label) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('Type SWITCH to confirm') }}</label>
                        <input type="text" name="confirmation" class="form-control" placeholder="SWITCH" autocomplete="off">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-danger w-100"
                                onclick="return confirm('{{ __('Switch business mode? Existing stages and statuses will not be migrated.') }}')">
                            {{ __('Change business mode') }}
                        </button>
                    </div>
                </form>
            </div>