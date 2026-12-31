<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><h2 class="card-title">{{ __('Create a user') }}</h2></div>
            <form method="POST" action="{{ route('onboarding.invite') }}">
                @csrf
                <div class="card-body">
                    <p class="text-secondary">{{ __('Create accounts for the people who will use this workspace. You can also do this later in Settings → Team.') }}</p>
                    <div class="mb-3">
                        <label for="team-name" class="form-label required">{{ __('Full name') }}</label>
                        <input id="team-name" name="name" type="text" class="form-control" value="{{ old('name') }}" autocomplete="name" maxlength="255" required>
                    </div>
                    <div class="mb-3">
                        <label for="team-email" class="form-label required">{{ __('Email address') }}</label>
                        <input id="team-email" name="email" type="email" class="form-control" value="{{ old('email') }}" autocomplete="email" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="team-role" class="form-label required">{{ __('Role') }}</label>
                            <select id="team-role" name="role_id" class="form-select" required>
                                <option value="">{{ __('Choose a role') }}</option>
                                @foreach($roles as $role)<option value="{{ $role->id }}" @selected((string) old('role_id') === (string) $role->id)>{{ $role->display_name }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label for="team-password" class="form-label required">{{ __('Initial password') }}</label>
                            <input id="team-password" name="password" type="password" class="form-control" autocomplete="new-password" minlength="8" required aria-describedby="team-password-help">
                            <div id="team-password-help" class="form-hint">{{ __('At least 8 characters. Share securely with the user.') }}</div>
                        </div>
                    </div>
                </div>
                <div class="card-footer"><button type="submit" class="btn btn-primary">{{ __('Create user') }}</button></div>
            </form>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><h2 class="card-title">{{ __('Your team') }}</h2></div>
            <div class="list-group list-group-flush">
                <div class="list-group-item d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="fw-medium d-flex align-items-center"><x-person-avatar :person="$user" />{{ $user->name }} <span class="text-secondary small ms-1">{{ __('(you)') }}</span></div>
                        <div class="text-secondary small">{{ __('Administrator') }}</div>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-sm">{{ __('Edit name') }}</a>
                </div>
                @forelse($teamMembers as $member)
                    <div class="list-group-item"><div class="fw-medium d-flex align-items-center"><x-person-avatar :person="$member" />{{ $member->name }}</div><div class="text-secondary small">{{ $member->role?->display_name }}</div></div>
                @empty
                    <div class="list-group-item text-secondary">{{ __('No team members yet. You can work on your own or add a user here.') }}</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
<div class="d-flex flex-wrap justify-content-between gap-2 mt-4">
    <a href="{{ route('onboarding.index', ['step' => 1]) }}" class="btn btn-outline-secondary">← {{ __('Back to company') }}</a>
    <a href="{{ route('onboarding.index', ['step' => 3]) }}" class="btn btn-primary">{{ __('Continue') }}</a>
</div>
