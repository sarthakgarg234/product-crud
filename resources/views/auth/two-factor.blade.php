@extends('layouts.auth')

@section('title', __('Two-step verification'))
@section('heading', __("Verify it's you"))
@section('subheading', __('Enter the 6-digit code sent to :p0', ['p0' => $email]))

@section('content')
<form action="{{ route('two-factor.verify') }}" method="POST" id="otpForm" novalidate>
    @csrf

    <div class="mb-3">
        <label class="form-label fw-semibold">{{ __('Verification code') }}</label>
        <input type="text" name="code" id="code" inputmode="numeric" autocomplete="one-time-code"
               maxlength="6" pattern="[0-9]*" autofocus placeholder="______"
               class="form-control form-control-lg text-center @error('code') is-invalid @enderror"
               style="letter-spacing: .6rem; font-size: 1.6rem;">
        @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <button class="btn btn-primary w-100 fw-semibold">
        <i class="bi bi-shield-check me-1"></i> {{ __('Verify') }}
    </button>
</form>

<form action="{{ route('two-factor.resend') }}" method="POST" class="text-center mt-3">
    @csrf
    <button type="submit" id="resendBtn" class="btn btn-link" disabled>{{ __('Resend code') }}</button>
</form>

<p class="text-center mt-2 mb-0">
    <a href="{{ route('login') }}"><i class="bi bi-arrow-left"></i> {{ __('Back to login') }}</a>
</p>

<script>
    // Sirf ank rakho, 6 ank poore hote hi apne aap submit
    const codeInput = document.getElementById('code');
    codeInput.addEventListener('input', () => {
        codeInput.value = codeInput.value.replace(/\D/g, '').slice(0, 6);
        if (codeInput.value.length === 6) document.getElementById('otpForm').submit();
    });

    // "Resend" 60 second baad khulta hai (server bhi yehi rokta hai)
    const resendBtn = document.getElementById('resendBtn');
    const resendLabel = resendBtn.textContent.trim();
    const resendTemplate = @json(__('Resend code in :p0s'));
    let secondsLeft = 60;

    resendBtn.textContent = resendTemplate.replace(':p0', secondsLeft);
    const resendTimer = setInterval(() => {
        secondsLeft--;
        if (secondsLeft <= 0) {
            clearInterval(resendTimer);
            resendBtn.disabled = false;
            resendBtn.textContent = resendLabel;
            return;
        }
        resendBtn.textContent = resendTemplate.replace(':p0', secondsLeft);
    }, 1000);
</script>
@endsection
