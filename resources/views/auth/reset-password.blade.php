@extends('layouts.auth')

@section('title', __('Reset Password'))
@section('heading', __('Set new password'))
@section('subheading', __('Choose a strong password'))

@section('content')
<form action="{{ route('password.update') }}" method="POST" novalidate>
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div class="mb-3">
        <label class="form-label fw-semibold">{{ __('Email') }}</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" value="{{ old('email', $email) }}"
                   class="form-control @error('email') is-invalid @enderror">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">{{ __('New password') }}</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" id="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="{{ __('Min 8 characters, letters + numbers') }}" autofocus>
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
        <i class="bi bi-check2-circle me-1"></i> {{ __('Reset password') }}
    </button>
</form>
@endsection