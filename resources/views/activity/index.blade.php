@extends('layouts.app')

@section('title', __('Activity Log'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-0">{{ __('Activity Log') }}</h2>
        <p class="text-muted mb-0">{{ __('A history of everything that changed') }}</p>
    </div>

    <form method="GET" class="d-flex gap-2">
        @if (request()->filled('product'))
            <input type="hidden" name="product" value="{{ request('product') }}">
        @endif

        <select name="type" class="form-select" onchange="this.form.submit()">
            <option value="">{{ __('All types') }}</option>
            <option value="product"  @selected(request('type') === 'product')>{{ __('Products') }}</option>
            <option value="category" @selected(request('type') === 'category')>{{ __('Categories') }}</option>
            <option value="account"  @selected(request('type') === 'account')>{{ __('Account') }}</option>
        </select>

        <select name="action" class="form-select" onchange="this.form.submit()">
            <option value="">{{ __('All actions') }}</option>
            @foreach (['created' => __('Created'), 'updated' => __('Updated'), 'deleted' => __('Deleted'),
                       'restored' => __('Restored'), 'force_deleted' => __('Permanently deleted')] as $value => $label)
                <option value="{{ $value }}" @selected(request('action') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </form>
</div>

@if (request()->filled('product'))
    <div class="alert alert-info border-0 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-funnel me-1"></i> {{ __('Showing the history of a single product.') }}</span>
        <a href="{{ route('activity.index') }}" class="alert-link">{{ __('Clear') }}</a>
    </div>
@endif

<div class="card app-card">
    <ul class="list-group list-group-flush rounded-4">
        @forelse ($activities as $activity)
            @include('activity._item', ['activity' => $activity])
        @empty
            <li class="list-group-item text-center py-5 text-muted bg-transparent">
                <i class="bi bi-clock-history fs-1 d-block mb-2"></i>
                {{ __('No activity yet.') }}
            </li>
        @endforelse
    </ul>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $activities->links() }}
</div>
@endsection