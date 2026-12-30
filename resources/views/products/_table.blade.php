@php $lowLimit = \App\Support\Settings::lowStock(); @endphp

<div class="card app-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    @unless ($foreign)
                        <th class="ps-4" style="width: 44px;">
                            <input type="checkbox" class="form-check-input" id="selectAll" title="{{ __('Select all') }}">
                        </th>
                    @endunless
                    <th @if ($foreign) class="ps-4" @endif>{{ __('Product') }}</th>
                    @if ($foreign)
                        <th>{{ __('Owner') }}</th>
                    @endif
                    <th class="d-none d-md-table-cell">{{ __('Category') }}</th>
                    <th>{{ __('Price') }}</th>
                    <th>{{ __('Stock') }}</th>
                    <th class="text-end pe-4">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    @unless ($foreign)
                        <td class="ps-4">
                            <input type="checkbox" class="form-check-input row-check" value="{{ $product->id }}"
                                   aria-label="Select {{ $product->name }}">
                        </td>
                    @endunless
                    <td @if ($foreign) class="ps-4" @endif>
                        <div class="d-flex align-items-center gap-3">
                            @if ($product->image_url)
                                <img src="{{ $product->image_url }}" class="thumb" alt="{{ $product->name }}">
                            @else
                                <span class="avatar">{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                            @endif
                            <div>
                                <div class="fw-semibold">
                                    {{ $product->name }}
                                    @if ($product->variants_count)
                                        <span class="badge bg-info-subtle text-info-emphasis ms-1">
                                            {{ __(':p0 variants', ['p0' => $product->variants_count]) }}
                                        </span>
                                    @endif
                                </div>
                                <small class="text-muted">
                                    @if ($product->sku)
                                        {{ __('SKU') }}: {{ $product->sku }}
                                    @else
                                        {{ Str::limit($product->description, 40) }}
                                    @endif
                                </small>
                            </div>
                        </div>
                    </td>
                    @if ($foreign)
                        <td>
                            <span class="badge bg-warning-subtle text-warning-emphasis">
                                <i class="bi bi-person"></i> {{ $product->user->name ?? '-' }}
                            </span>
                        </td>
                    @endif
                    <td class="d-none d-md-table-cell">
                        @if ($product->category)
                            <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis">
                                {{ $product->category->name }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="fw-semibold">@money($product->price)</td>
                    <td>
                        @if ($product->stock > $lowLimit)
                            <span class="badge bg-success-subtle text-success-emphasis">{{ __(':p0 in stock', ['p0' => $product->stock]) }}</span>
                        @elseif ($product->stock > 0)
                            <span class="badge bg-warning-subtle text-warning-emphasis">{{ __(':p0 left', ['p0' => $product->stock]) }}</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger-emphasis">{{ __('Out of stock') }}</span>
                        @endif
                    </td>
                    <td class="text-end pe-4 text-nowrap">
                        @if ($foreign)
                            <a href="{{ route('admin.products.show', $product->id) }}"
                               class="btn btn-sm btn-outline-secondary" title="{{ __('View') }}">
                                <i class="bi bi-eye"></i>
                            </a>
                        @else
                            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('View') }}">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Edit') }}">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger js-ajax-delete"
                                    data-url="{{ route('products.destroy', $product) }}"
                                    data-name="{{ $product->name }}" title="{{ __('Delete') }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        {{ __('No products found.') }}
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-4">
    <small class="text-muted">
        @if ($products->total() > 0)
            {{ __('Showing :p0-:p1 of :p2 products', ['p0' => $products->firstItem(), 'p1' => $products->lastItem(), 'p2' => $products->total()]) }}
        @endif
    </small>
    {{ $products->links() }}
</div>
