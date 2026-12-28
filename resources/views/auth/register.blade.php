@extends('layouts.auth')

@section('title', __('Register'))
@section('heading', __('Create account'))
@section('subheading', __('It only takes a minute'))

@section('content')
<form action="{{ route('register.submit') }}" method="POST" novalidate>
    @csrf

    <div class="mb-3">
        <label class="form-label fw-semibold">{{ __('Full name') }}</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" name="name" value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="John Doe" autofocus>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">{{ __('Email') }}</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="you@example.com">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">{{ __('Password') }}</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" id="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="{{ __('Min 8 characters, letters + numbers') }}">
            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password">
                <i class="bi bi-eye"></i>
            </button>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">{{ __('Confirm password') }}</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
            <input type="password" name="password_confirmation" id="password_confirmation"
                   class="form-control" placeholder="{{ __('Repeat password') }}">
            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password_confirmation">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <button class="btn btn-primary w-100 fw-semibold">
        <i class="bi bi-person-plus me-1"></i> {{ __('Register') }}
    </button>

    <p class="text-center text-muted mt-4 mb-0">
        {{ __('Already have an account?') }} <a href="{{ route('login') }}" class="fw-semibold">{{ __('Login') }}</a>
    </p>
</form>
@endsection