@extends('layouts.app')

@section('title', __('Settings'))

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-0">{{ __('Settings') }}</h2>
    <p class="text-muted mb-0">{{ __('Customize how your inventory looks and behaves') }}</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card app-card">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('Currency symbol') }}</label>
                            <input type="text" name="currency" id="currency" maxlength="4"
                                   value="{{ old('currency', \App\Support\Settings::currency()) }}"
                                   class="form-control @error('currency') is-invalid @enderror">
                            @error('currency') <div class="invalid-feedback">{{ $message }}</div> @enderror

                            <div class="d-flex flex-wrap gap-1 mt-2">
                                @foreach (['₹', '$', '€', '£', '¥'] as $symbol)
                                    <button type="button" class="btn btn-sm btn-outline-secondary js-currency"
                                            data-symbol="{{ $symbol }}">{{ $symbol }}</button>
                                @endforeach
                            </div>

                            <div class="form-text mt-2">
                                {{ __('Preview') }}: <strong id="currencyPreview"></strong>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('Low stock limit') }}</label>
                            <input type="number" name="low_stock_limit" min="0"
                                   value="{{ old('low_stock_limit', \App\Support\Settings::lowStock()) }}"
                                   class="form-control @error('low_stock_limit') is-invalid @enderror">
                            @error('low_stock_limit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">
                                {{ __('Products with this many units or fewer are shown as low stock.') }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('Products per page') }}</label>
                            <input type="number" name="per_page" min="5" max="100"
                                   value="{{ old('per_page', \App\Support\Settings::perPage()) }}"
                                   class="form-control @error('per_page') is-invalid @enderror">
                            @error('per_page') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <button class="btn btn-primary px-4 mt-4"><i class="bi bi-check2"></i> {{ __('Save') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const currencyInput = document.getElementById('currency');
    const preview = document.getElementById('currencyPreview');

    function updatePreview() {
        const symbol = currencyInput.value || '$';
        // ₹ ke liye Bharat wala grouping (12,34,567.50), baaki ke liye 1,234,567.50
        const locale = symbol === '₹' ? 'en-IN' : 'en-US';
        preview.textContent = symbol + new Intl.NumberFormat(locale, {
            minimumFractionDigits: 2, maximumFractionDigits: 2,
        }).format(1234567.5);
    }

    document.querySelectorAll('.js-currency').forEach(btn => btn.addEventListener('click', () => {
        currencyInput.value = btn.dataset.symbol;
        updatePreview();
    }));
    currencyInput.addEventListener('input', updatePreview);
    updatePreview();
</script>
@endpush
