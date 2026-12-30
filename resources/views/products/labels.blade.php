@extends('layouts.app')

@section('title', __('Labels'))

@section('content')
<style>
    .label-grid {
        display: grid; gap: .75rem;
        grid-template-columns: repeat(auto-fill, minmax(var(--label-w, 220px), 1fr));
    }
    .label-card {
        background: #fff; color: #111; text-align: center;
        border: 1px dashed #9ca3af; border-radius: .5rem; padding: .6rem;
        break-inside: avoid;
    }
    .label-card .l-title { font-weight: 700; font-size: .85rem; line-height: 1.2; }
    .label-card .l-sub { font-size: .75rem; color: #4b5563; }
    .label-card .l-price { font-weight: 700; font-size: .95rem; margin: .15rem 0; }
    .label-card svg { max-width: 100%; height: auto; }
    .label-card img { width: 64px; height: 64px; }

    @media print {
        .sidebar, .topbar, .app-footer, .no-print, .sidebar-backdrop,
        .side-flyout, #netBanner, .toast-container { display: none !important; }
        .app-main { margin-left: 0 !important; }
        main { padding: 0 !important; }
        body { background: #fff !important; }
        .label-card { border-color: #d1d5db; }
    }
</style>

<div class="no-print">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-0">{{ __('Labels') }}</h2>
            <p class="text-muted mb-0">{{ $product->name }}</p>
        </div>

        <div class="d-flex flex-wrap align-items-end gap-2">
            <div>
                <label class="form-label small text-muted mb-1">{{ __('Copies per label') }}</label>
                <input type="number" id="copies" min="1" max="50" value="1" class="form-control" style="width: 110px;">
            </div>
            <div>
                <label class="form-label small text-muted mb-1">{{ __('Label size') }}</label>
                <select id="labelSize" class="form-select">
                    <option value="170">{{ __('Small') }}</option>
                    <option value="220" selected>{{ __('Medium') }}</option>
                    <option value="300">{{ __('Large') }}</option>
                </select>
            </div>
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="bi bi-printer"></i> {{ __('Print') }}
            </button>
            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>
        </div>
    </div>
</div>

<div id="labelGrid" class="label-grid"></div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
(function () {
    const items = @json($items);
    const grid = document.getElementById('labelGrid');
    const copiesInput = document.getElementById('copies');
    const sizeSelect = document.getElementById('labelSize');
    let timer = null;

    function text(className, value) {
        const el = document.createElement('div');
        el.className = className;
        el.textContent = value;
        return el;
    }

    async function render() {
        const copies = Math.min(50, Math.max(1, parseInt(copiesInput.value, 10) || 1));
        grid.style.setProperty('--label-w', sizeSelect.value + 'px');
        grid.replaceChildren();

        for (const item of items) {
            const qr = await QRCode.toDataURL(item.sku, { width: 128, margin: 0 });

            for (let c = 0; c < copies; c++) {
                const card = document.createElement('div');
                card.className = 'label-card';

                card.appendChild(text('l-title', item.title));
                if (item.subtitle) card.appendChild(text('l-sub', item.subtitle));
                card.appendChild(text('l-price', item.price));

                const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                try {
                    JsBarcode(svg, item.sku, { format: 'CODE128', height: 44, width: 1.6, fontSize: 12, margin: 0 });
                    card.appendChild(svg);
                } catch (e) {
                    card.appendChild(text('l-sub', item.sku)); // barcode me na aane wale akshar
                }

                const img = document.createElement('img');
                img.src = qr;
                img.alt = item.sku;
                card.appendChild(img);

                grid.appendChild(card);
            }
        }
    }

    [copiesInput, sizeSelect].forEach(el => el.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(render, 250);
    }));

    render();
})();
</script>
@endpush
