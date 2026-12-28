@extends('layouts.auth')

@section('title', __('Verify Email'))
@section('heading', __('Verify your email'))
@section('subheading', __('One last step before you continue'))

@section('content')
<div class="text-center">
    <div class="mb-3" style="font-size: 3rem; color: #6366f1;">
        <i class="bi bi-envelope-check"></i>
    </div>

    <p class="text-muted">
        {{ __('We sent a verification link to') }}
        <strong class="text-dark">{{ auth()->user()->email }}</strong>{{ __('. Click the link in that email to activate your account.') }}
    </p>

    <p class="text-muted small">
        {{ __('Didn\'t get the email? Check your spam folder, or request a new link.') }}
    </p>

    <form action="{{ route('verification.send') }}" method="POST" class="mb-3">
        @csrf
        <button class="btn btn-primary w-100 fw-semibold">
            <i class="bi bi-arrow-repeat me-1"></i> {{ __('Resend verification email') }}
        </button>
    </form>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-link text-muted">
            <i class="bi bi-box-arrow-left me-1"></i> {{ __('Logout') }}
        </button>
    </form>
</div>
@endsection