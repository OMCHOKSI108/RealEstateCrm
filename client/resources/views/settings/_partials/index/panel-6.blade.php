<div class="col-md-3 col-lg-2 mb-3">
        <div class="card">
            <div class="card-body p-2">
                <nav aria-label="Settings navigation">
                    <ul class="nav nav-pills flex-column" data-bs-toggle="tabs" role="tablist">
                        <li class="nav-item mt-1 mb-1"><span class="text-uppercase text-secondary small fw-bold px-3">{{ __('General') }}</span></li>
                        <li class="nav-item">
                            <a href="#tab-general" class="nav-link active" data-bs-toggle="tab">{{ __('General') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-team" class="nav-link" data-bs-toggle="tab">{{ __('Team') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('settings.roles') }}" class="nav-link">{{ __('Roles & Permissions') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-distribution" class="nav-link" data-bs-toggle="tab">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Lead Routing') : __('Distribution') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-lead-costs" class="nav-link" data-bs-toggle="tab">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Source Budgeting') : __('Lead Source Costs') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-custom-fields" class="nav-link" data-bs-toggle="tab">{{ __('Custom Fields') }}</a>
                        </li>
                        <li class="nav-item mt-3 mb-1"><span class="text-uppercase text-secondary small fw-bold px-3">{{ __('Communication') }}</span></li>
                        <li class="nav-item">
                            <a href="#tab-email" class="nav-link" data-bs-toggle="tab">{{ __('Email') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-notifications" class="nav-link" data-bs-toggle="tab">{{ __('Notifications') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-webhooks" class="nav-link" data-bs-toggle="tab">{{ __('Webhooks') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-buyer-portal" class="nav-link" data-bs-toggle="tab">{{ ($businessMode ?? 'wholesale') === 'realestate' ? __('Client Portal') : __('Buyer Portal') }}</a>
                        </li>
                        <li class="nav-item mt-3 mb-1"><span class="text-uppercase text-secondary small fw-bold px-3">{{ __('Advanced') }}</span></li>
                        <li class="nav-item">
                            <a href="#tab-api" class="nav-link" data-bs-toggle="tab">{{ __('API') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-ai" class="nav-link" data-bs-toggle="tab">{{ __('AI') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-compliance" class="nav-link" data-bs-toggle="tab">{{ __('Compliance') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-integrations" class="nav-link" data-bs-toggle="tab">{{ __('Integrations') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-storage" class="nav-link" data-bs-toggle="tab">{{ __('Storage') }}</a>
                        </li>
                        <li class="nav-item mt-3 mb-1"><span class="text-uppercase text-secondary small fw-bold px-3">{{ __('System') }}</span></li>
                        <li class="nav-item">
                            <a href="#tab-languages" class="nav-link" data-bs-toggle="tab">{{ __('Languages') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-backups" class="nav-link" data-bs-toggle="tab">{{ __('Backups') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-plugins" class="nav-link" data-bs-toggle="tab">{{ __('Plugins') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-system" class="nav-link" data-bs-toggle="tab">{{ __('System') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-gdpr" class="nav-link" data-bs-toggle="tab">{{ __('GDPR') }}</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-factory-reset" class="nav-link text-danger" data-bs-toggle="tab">{{ __('Factory Reset') }}</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>