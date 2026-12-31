<details class="card crm-demo-notice mb-4">
    <summary class="card-body">
        <span class="fw-semibold">{{ __('This workspace contains demo data') }}</span>
        <span class="d-block text-secondary small mt-1">{{ __('Start empty by removing the sample workspace records before setting up your company.') }}</span>
    </summary>
    <div class="card-body border-top">
        <p>{{ __('This removes all leads, properties, deals, buyers, tasks, activities, lists, and sequences in this workspace, including records you added manually. Sample team accounts are removed. Your administrator account, real team accounts, and other workspaces are preserved. This cannot be undone.') }}</p>
        <form method="POST" action="{{ route('onboarding.removeDemo') }}">
            @csrf
            <div class="row g-3">
                <div class="col-sm-6">
                    <label for="demo-confirmation" class="form-label">{{ __('Type REMOVE DEMO to confirm') }}</label>
                    <input id="demo-confirmation" type="text" name="confirmation" class="form-control" autocomplete="off" required pattern="REMOVE DEMO">
                </div>
                <div class="col-sm-6">
                    <label for="demo-password" class="form-label">{{ __('Your current password') }}</label>
                    <input id="demo-password" type="password" name="password" class="form-control" autocomplete="current-password" required>
                </div>
            </div>
            <button type="submit" class="btn btn-outline-danger mt-3">{{ __('Remove demo data') }}</button>
        </form>
    </div>
</details>
