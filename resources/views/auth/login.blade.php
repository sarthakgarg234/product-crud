@extends('layouts.auth')

@section('title', __('Login'))
@section('heading', __('Welcome back'))
@section('subheading', __('Sign in to manage your products'))

@section('content')
<form action="{{ route('login.submit') }}" method="POST" novalidate>
    @csrf

    <div class="mb-3">
        <label class="form-label fw-semibold">{{ __('Email') }}</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="you@example.com" autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">{{ __('Password') }}</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" id="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="{{ __('Your password') }}">
            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password">
                <i class="bi bi-eye"></i>
            </button>
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="text-end mb-4">
        <a href="{{ route('password.request') }}" class="small">{{ __('Forgot password?') }}</a>
    </div>

    <button class="btn btn-primary w-100 fw-semibold">
        <i class="bi bi-box-arrow-in-right me-1"></i> {{ __('Login') }}
    </button>

    <p class="text-center text-muted mt-4 mb-0">
        {{ __('Don\'t have an account?') }} <a href="{{ route('register') }}" class="fw-semibold">{{ __('Register') }}</a>
    </p>
</form>
@endsection