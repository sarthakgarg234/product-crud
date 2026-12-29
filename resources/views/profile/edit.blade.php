@extends('layouts.app')

@section('title', __('Profile'))

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-0">{{ __('Profile') }}</h2>
    <p class="text-muted mb-0">{{ __('Manage your account') }}</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">

        {{-- Personal information --}}
        <div class="card app-card mb-4">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="avatar" style="width:56px;height:56px;font-size:1.4rem;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div>
                        <h5 class="fw-bold mb-0">{{ __('Personal information') }}</h5>
                        <small class="text-muted">{{ __('Member since :p0', ['p0' => auth()->user()->created_at->translatedFormat('M Y')]) }}</small>
                    </div>
                </div>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('Name') }}</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                                   class="form-control @error('name') is-invalid @enderror">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                {{ __('Email') }}
                                @if (auth()->user()->hasVerifiedEmail())
                                    <span class="badge bg-success-subtle text-success-emphasis ms-1">{{ __('Verified') }}</span>
                                @endif
                            </label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">{{ __('If you change your email, you\'ll need to verify it again.') }}</div>
                        </div>
                    </div>

                    <button class="btn btn-primary px-4 mt-4"><i class="bi bi-check2"></i> {{ __('Save changes') }}</button>
                </form>
            </div>
        </div>

        {{-- Change password --}}
        <div class="card app-card">
            <div class="card-body p-4 p-md-5">
                <h5 class="fw-bold mb-4">{{ __('Change password') }}</h5>

                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">{{ __('Current password') }}</label>
                            <input type="password" name="current_password"
                                   class="form-control @error('current_password') is-invalid @enderror">
                            @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('New password') }}</label>
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="{{ __('Min 8 characters, letters + numbers') }}">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('Confirm new password') }}</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <button class="btn btn-primary px-4 mt-4"><i class="bi bi-shield-check"></i> {{ __('Update password') }}</button>
                </form>
            </div>
        </div>

        <div class="card app-card mt-4">
            <div class="card-body p-4 p-md-5">
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-shield-lock text-primary me-1"></i> {{ __('Two-step verification') }}
                </h5>
                <p class="text-muted">{{ __('Get a 6-digit code by email every time you log in.') }}</p>

                @if (config('app.two_factor_all'))
                    <div class="alert alert-info border-0 mb-0">
                        {{ __('Two-step verification is required for all accounts.') }}
                    </div>
                @else
                    <form action="{{ route('profile.two-factor') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" role="switch" name="enabled" value="1"
                                id="twoFactorEnabled" @checked(auth()->user()->two_factor_enabled)>
                            <label class="form-check-label fw-semibold" for="twoFactorEnabled">
                                {{ __('Turn on two-step verification') }}
                            </label>
                        </div>

                        <div class="mb-3" style="max-width: 360px;">
                            <label class="form-label fw-semibold">{{ __('Current password') }}</label>
                            <input type="password" name="current_password"
                                class="form-control @error('current_password', 'twoFactor') is-invalid @enderror">
                            @error('current_password', 'twoFactor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button class="btn btn-primary px-4"><i class="bi bi-check2"></i> {{ __('Save') }}</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection