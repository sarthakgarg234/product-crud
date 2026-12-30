@php
    $hasVariants = $product->variants->isNotEmpty();

    $skuRows = $hasVariants
        ? $product->variants->map(fn ($v) => [
            'name'  => $v->name,
            'sku'   => $v->sku,
            'price' => $v->price ?? $product->price,
            'stock' => $v->stock,
        ])
        : collect([[
            'name'  => null,
            'sku'   => $product->sku,
            'price' => $product->price,
            'stock' => $product->stock,
        ]])->filter(fn ($row) => $row['sku']);
@endphp

@if ($skuRows->isNotEmpty())
    <div class="card app-card mt-4">
        <div class="card-body pb-0 d-flex justify-content-between align-items-center">
            <h6 class="fw-semibold mb-0">
                <i class="bi bi-upc-scan text-primary me-1"></i> {{ __('SKU & barcode') }}
            </h6>

            @unless ($readonly ?? false)
                <a href="{{ route('products.labels', $product) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-printer"></i> {{ __('Print labels') }}
                </a>
            @endunless
        </div>

        <div class="table-responsive">
            <table class="table table-sm mb-0 mt-2 align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">{{ __('Variant') }}</th>
                        <th>{{ __('SKU') }}</th>
                        <th>{{ __('Price') }}</th>
                        <th>{{ __('Stock') }}</th>
                        <th class="pe-4">{{ __('Barcode') }}</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($skuRows as $row)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $row['name'] ?? '-' }}</td>
                        <td><code>{{ $row['sku'] }}</code></td>
                        <td>@money($row['price'])</td>
                        <td>{{ $row['stock'] }}</td>
                        <td class="pe-4">
                            <svg class="js-barcode rounded" data-code="{{ $row['sku'] }}"
                                 style="background:#fff; padding:4px;"></svg>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <script>
        document.querySelectorAll('.js-barcode').forEach(svg => {
            try {
                JsBarcode(svg, svg.dataset.code, { format: 'CODE128', height: 36, width: 1.4, fontSize: 11, margin: 0 });
            } catch (e) {
                svg.replaceWith(document.createTextNode(svg.dataset.code));
            }
        });
    </script>
    @endpush
@endif
