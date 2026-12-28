@extends('layouts.app')

@section('title', __('Edit User'))

@section('content')
@php $isSelf = $user->is(auth()->user()); @endphp

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card app-card">
            <div class="card-body p-4 p-md-5">
                <h3 class="fw-bold mb-4">{{ __('Edit User') }}</h3>

                <form action="{{ route('users.update', $user) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('Name') }}</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('Email') }}</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('New password') }}</label>
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="{{ __('Leave blank to keep current') }}">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('Confirm new password') }}</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>

                        <div class="col-12">
                            <div class="p-3 rounded-3 bg-body-tertiary">
                                <div class="form-check form-switch mb-2">
                                    @if ($isSelf)
                                        <input type="hidden" name="is_admin" value="1">
                                    @endif
                                    <input class="form-check-input @error('is_admin') is-invalid @enderror"
                                           type="checkbox" role="switch" name="is_admin" value="1" id="is_admin"
                                           @checked($errors->any() ? old('is_admin') : $user->is_admin)
                                           @disabled($isSelf)>
                                    <label class="form-check-label fw-semibold" for="is_admin">{{ __('Administrator') }}</label>
                                    <div class="form-text">
                                        {{ __('Admins can manage all users.') }}
                                        @if ($isSelf) {{ __('You can\'t remove your own admin access.') }} @endif
                                    </div>
                                    @error('is_admin') <div class="text-danger small">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           name="verified" value="1" id="verified"
                                           @checked($errors->any() ? old('verified') : (bool) $user->email_verified_at)>
                                    <label class="form-check-label fw-semibold" for="verified">{{ __('Email verified') }}</label>
                                    <div class="form-text">{{ __('Turn on to let the user in without the email link.') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary px-4"><i class="bi bi-check2"></i> {{ __('Update') }}</button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection