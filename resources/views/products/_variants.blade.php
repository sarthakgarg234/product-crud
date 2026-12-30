@php
    $variantRows = old('variants', isset($product)
        ? $product->variants->map(fn ($v) => [
            'id'    => $v->id,
            'name'  => $v->name,
            'sku'   => $v->sku,
            'price' => $v->price,
            'stock' => $v->stock,
        ])->all()
        : []);

    $variantErrors = collect($errors->getMessages())
        ->filter(fn ($messages, $key) => str_starts_with($key, 'variants'))
        ->flatten()
        ->unique();
@endphp

<div class="col-md-6">
    <label class="form-label fw-semibold">{{ __('SKU') }}</label>
    <input type="text" name="sku" id="productSku" value="{{ old('sku', $product->sku ?? '') }}"
           class="form-control @error('sku') is-invalid @enderror" placeholder="{{ __('e.g. MOUSE-001') }}">
    @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div class="form-text">{{ __('Used for the barcode. Leave empty if the product has variants.') }}</div>
</div>

<div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-1">
        <label class="form-label fw-semibold mb-0">{{ __('Variants') }}</label>
        <button type="button" class="btn btn-sm btn-outline-primary" id="addVariant">
            <i class="bi bi-plus-lg"></i> {{ __('Add variant') }}
        </button>
    </div>
    <div class="form-text mb-2">
        {{ __('Size, colour etc. Each variant has its own SKU, price and stock. Product stock becomes the total of all variants.') }}
    </div>

    @if ($variantErrors->isNotEmpty())
        <div class="text-danger small mb-2">
            @foreach ($variantErrors as $message)
                <div>{{ $message }}</div>
            @endforeach
        </div>
    @endif

    <div id="variantRows" class="d-flex flex-column gap-2"></div>
</div>

@push('scripts')
<script>
(function () {
    const initialRows = @json(array_values($variantRows));
    const MAX_VARIANTS = {{ \App\Http\Controllers\ProductController::MAX_VARIANTS }};

    const box = document.getElementById('variantRows');
    const addBtn = document.getElementById('addVariant');
    const stockInput = document.querySelector('input[name="stock"]');
    const productSku = document.getElementById('productSku');
    let index = 0;

    const slug = (text) => text.toUpperCase().replace(/[^A-Z0-9]+/g, '-').replace(/^-+|-+$/g, '');

    // Variants hon to product ka stock = jod (aur khud nahi badal sakte)
    function syncStock() {
        const rows = box.querySelectorAll('.variant-row');
        if (!stockInput) return;

        if (rows.length === 0) {
            stockInput.readOnly = false;
            return;
        }

        let total = 0;
        rows.forEach(row => { total += parseInt(row.querySelector('[data-field="stock"]').value || '0', 10) || 0; });
        stockInput.value = total;
        stockInput.readOnly = true;
    }

    function addRow(data = {}) {
        if (box.querySelectorAll('.variant-row').length >= MAX_VARIANTS) return;

        const i = index++;
        const row = document.createElement('div');
        row.className = 'row g-2 align-items-center variant-row';
        row.innerHTML = `
            <input type="hidden" name="variants[${i}][id]" data-field="id">
            <div class="col-md-4"><input type="text" name="variants[${i}][name]" data-field="name" class="form-control" required></div>
            <div class="col-md-3"><input type="text" name="variants[${i}][sku]" data-field="sku" class="form-control" required></div>
            <div class="col-md-2"><input type="number" step="0.01" min="0" name="variants[${i}][price]" data-field="price" class="form-control"></div>
            <div class="col-md-2"><input type="number" min="0" name="variants[${i}][stock]" data-field="stock" class="form-control" required></div>
            <div class="col-md-1 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger js-remove-variant"><i class="bi bi-x-lg"></i></button>
            </div>`;

        const f = (name) => row.querySelector(`[data-field="${name}"]`);
        f('id').value = data.id ?? '';
        f('name').value = data.name ?? '';
        f('name').placeholder = t('Variant name (e.g. M / Red)');
        f('sku').value = data.sku ?? '';
        f('sku').placeholder = t('SKU');
        f('price').value = data.price ?? '';
        f('price').placeholder = t('Price (optional)');
        f('stock').value = data.stock ?? 0;
        f('stock').placeholder = t('Stock');
        row.querySelector('.js-remove-variant').title = t('Remove');

        // Naam likhne ke baad SKU khali ho to suggest karo
        f('name').addEventListener('blur', () => {
            if (f('sku').value.trim() !== '' || f('name').value.trim() === '') return;
            const base = slug(productSku.value) || 'SKU';
            f('sku').value = base + '-' + slug(f('name').value);
        });

        box.appendChild(row);
        syncStock();
    }

    box.addEventListener('input', (e) => {
        if (e.target.matches('[data-field="stock"]')) syncStock();
    });

    box.addEventListener('click', (e) => {
        const btn = e.target.closest('.js-remove-variant');
        if (!btn) return;
        btn.closest('.variant-row').remove();
        syncStock();
    });

    addBtn.addEventListener('click', () => addRow());

    initialRows.forEach(row => addRow(row));
})();
</script>
@endpush
