@extends('layouts.app')

@section('title', $user->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="card app-card">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="avatar" style="width:64px;height:64px;font-size:1.6rem;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                    <div>
                        <h3 class="fw-bold mb-1">{{ $user->name }}</h3>
                        <div class="text-muted">{{ $user->email }}</div>
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            @if ($user->is_admin)
                                <span class="badge bg-primary-subtle text-primary-emphasis">{{ __('Admin') }}</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary-emphasis">{{ __('User') }}</span>
                            @endif

                            @if ($user->email_verified_at)
                                <span class="badge bg-success-subtle text-success-emphasis">{{ __('Email verified') }}</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis">{{ __('Email not verified') }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    @foreach ([[__('Products'), $stats['products']], [__('In trash'), $stats['trashed']], [__('Categories'), $stats['categories']]] as [$label, $value])
                        <div class="col-4">
                            <div class="p-3 rounded-3 bg-body-tertiary text-center">
                                <small class="text-muted d-block">{{ $label }}</small>
                                <span class="fs-4 fw-bold">{{ $value }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="small text-muted">
                    {{ __('Joined :p0 (:p1)', ['p0' => $user->created_at->translatedFormat('d M Y, h:i A'), 'p1' => $user->created_at->diffForHumans()]) }}
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> {{ __('Edit') }}
                    </a>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
                </div>
            </div>
        </div>

        <div class="card app-card mt-4">
            <div class="card-body pb-0">
                <h6 class="fw-semibold mb-0">
                    <i class="bi bi-clock-history text-primary me-1"></i> {{ __('Recent activity') }}
                </h6>
            </div>
            <ul class="list-group list-group-flush rounded-4 mt-2">
                @forelse ($activities as $activity)
                    @include('activity._item', ['activity' => $activity, 'compact' => true])
                @empty
                    <li class="list-group-item text-center py-4 text-muted bg-transparent">
                        {{ __('No activity recorded for this user.') }}
                    </li>
                @endforelse
            </ul>
        </div>

    </div>
</div>
@endsection