@extends('layouts.app')

@section('title', __('Add User'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card app-card">
            <div class="card-body p-4 p-md-5">
                <h3 class="fw-bold mb-4">{{ __('Add New User') }}</h3>

                <form action="{{ route('users.store') }}" method="POST" autocomplete="off">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('Name') }}</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror" placeholder="John Doe">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('Email') }}</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror" placeholder="john@example.com">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('Password') }}</label>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="{{ __('Min 8 characters, letters + numbers') }}">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('Confirm password') }}</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   class="form-control" placeholder="{{ __('Repeat password') }}">
                        </div>

                        <div class="col-12 d-flex flex-wrap gap-2">
                            <button type="button" id="generatePassword" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-magic"></i> {{ __('Generate password') }}
                            </button>
                            <button type="button" id="copyPassword" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-clipboard"></i> {{ __('Copy') }}
                            </button>
                        </div>

                        <div class="col-12">
                            <div class="p-3 rounded-3 bg-body-tertiary">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           name="is_admin" value="1" id="is_admin"
                                           @checked($errors->any() ? old('is_admin') : false)>
                                    <label class="form-check-label fw-semibold" for="is_admin">{{ __('Administrator') }}</label>
                                    <div class="form-text">{{ __('Admins can manage all users.') }}</div>
                                </div>

                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           name="verified" value="1" id="verified"
                                           @checked($errors->any() ? old('verified') : true)>
                                    <label class="form-check-label fw-semibold" for="verified">{{ __('Email verified') }}</label>
                                    <div class="form-text">
                                        {{ __('If off, a verification email will be sent to the user.') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary px-4"><i class="bi bi-person-plus"></i> {{ __('Create user') }}</button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const pwd = document.getElementById('password');
    const pwdConfirm = document.getElementById('password_confirmation');

    // Random password: kam se kam 1 letter aur 1 number
    function generatePassword(length = 12) {
        const letters = 'abcdefghijkmnopqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ';
        const digits = '23456789';
        const all = letters + digits;
        const pick = (set) => set[crypto.getRandomValues(new Uint32Array(1))[0] % set.length];

        let result = pick(letters) + pick(digits);
        while (result.length < length) result += pick(all);

        return result.split('').sort(() => Math.random() - 0.5).join('');
    }

    document.getElementById('generatePassword').addEventListener('click', () => {
        const value = generatePassword();
        pwd.value = value;
        pwdConfirm.value = value;
        pwd.type = 'text';          // dikhao taaki admin note kar sake
        pwdConfirm.type = 'text';
    });

    document.getElementById('copyPassword').addEventListener('click', async () => {
        if (!pwd.value) return showToast('Enter or generate a password first.', 'info');
        try {
            await navigator.clipboard.writeText(pwd.value);
            showToast('Password copied to clipboard.');
        } catch (e) {
            showToast('Could not copy. Please copy it manually.', 'danger');
        }
    });
</script>
@endpush