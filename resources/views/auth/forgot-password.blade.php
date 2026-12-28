@extends('layouts.auth')

@section('title', __('Forgot Password'))
@section('heading', __('Forgot password?'))
@section('subheading', "Enter your email and we'll send a reset link")

@section('content')
<form action="{{ route('password.email') }}" method="POST" novalidate>
    @csrf

    <div class="mb-4">
        <label class="form-label fw-semibold">{{ __('Email') }}</label>
        <div class="input-group has-validation">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="you@example.com" autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <button class="btn btn-primary w-100 fw-semibold">
        <i class="bi bi-send me-1"></i> {{ __('Send reset link') }}
    </button>

    <p class="text-center mt-4 mb-0">
        <a href="{{ route('login') }}"><i class="bi bi-arrow-left"></i> {{ __('Back to login') }}</a>
    </p>
</form>
@endsection