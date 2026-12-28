@extends('layouts.app')

@section('title', __('Products'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-0">{{ __('Products') }}</h2>
        <p class="text-muted mb-0">{{ __('Manage your inventory') }}</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> {{ __('New Product') }}
    </a>
</div>

<form id="filterForm" action="{{ route('products.index') }}" method="GET" class="card app-card mb-4">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-lg-3">
                <label class="form-label small text-muted mb-1">{{ __('Search') }}</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control" placeholder="{{ __('Search products...') }}">
            </div>

            @can('manage-users')
                <div class="col-6 col-lg-2">
                    <label class="form-label small text-muted mb-1">{{ __('Owner') }}</label>
                    <select name="owner" class="form-select">
                        <option value="mine" @selected(request('owner', 'mine') === 'mine')>{{ __('My products') }}</option>
                        <option value="all" @selected(request('owner') === 'all')>{{ __('All users') }}</option>
                        @foreach ($owners as $owner)
                            <option value="{{ $owner->id }}" @selected((string) request('owner') === (string) $owner->id)>
                                {{ $owner->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endcan
            <div class="col-6 col-lg-2">
                <label class="form-label small text-muted mb-1">{{ __('Category') }}</label>
                <select name="category" class="form-select">
                    <option value="">{{ __('All') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-lg-2">
                <label class="form-label small text-muted mb-1">{{ __('Sort by') }}</label>
                <select name="sort" class="form-select">
                    @foreach ([
                        'newest'     => __('Newest first'),
                        'oldest'     => __('Oldest first'),
                        'price_low'  => __('Price: low to high'),
                        'price_high' => __('Price: high to low'),
                        'stock_low'  => __('Stock: low to high'),
                        'stock_high' => __('Stock: high to low'),
                        'name'       => __('Name A-Z'),
                    ] as $value => $label)
                        <option value="{{ $value }}" @selected(request('sort', 'newest') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-4 col-lg-2">
                <label class="form-label small text-muted mb-1">{{ __('Min price') }}</label>
                <input type="number" step="0.01" min="0" name="min_price"
                       value="{{ request('min_price') }}" class="form-control" placeholder="0">
            </div>

            <div class="col-4 col-lg-2">
                <label class="form-label small text-muted mb-1">{{ __('Max price') }}</label>
                <input type="number" step="0.01" min="0" name="max_price"
                       value="{{ request('max_price') }}" class="form-control" placeholder="{{ __('Any') }}">
            </div>

            <div class="col-4 col-lg-1">
                <button type="button" id="resetFilters" class="btn btn-outline-secondary w-100" title="{{ __('Reset filters') }}">
                    <i class="bi bi-x-circle"></i>
                </button>
            </div>
        </div>
    </div>
</form>

<div id="bulkBar" class="card app-card border border-primary mb-3 d-none"
     style="position: sticky; top: 72px; z-index: 1020;">
    <div class="card-body py-2">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <strong class="me-2"><span id="bulkCount">0</span> {{ __('selected') }}</strong>

            <div class="input-group input-group-sm w-auto">
                <select id="bulkCategory" class="form-select">
                    <option value="">{{ __('Change category...') }}</option>
                    <option value="none">{{ __('- No category -') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <button type="button" class="btn btn-outline-primary" id="bulkCategoryApply">{{ __('Apply') }}</button>
            </div>

            <div class="input-group input-group-sm w-auto">
                <select id="bulkStockMode" class="form-select">
                    <option value="set">{{ __('Set stock to') }}</option>
                    <option value="add">{{ __('Add stock') }}</option>
                    <option value="subtract">{{ __('Subtract stock') }}</option>
                </select>
                <input type="number" min="0" id="bulkStockValue" class="form-control"
                       placeholder="{{ __('Qty') }}" style="max-width: 90px;">
                <button type="button" class="btn btn-outline-primary" id="bulkStockApply">{{ __('Apply') }}</button>
            </div>

            <button type="button" class="btn btn-sm btn-outline-danger" id="bulkDelete">
                <i class="bi bi-trash"></i> {{ __('Delete') }}
            </button>
            <button type="button" class="btn btn-sm btn-link text-muted ms-auto" id="bulkClear">{{ __('Clear') }}</button>
        </div>
    </div>
</div>

<div id="productTable">
    @include('products._table')
</div>
@endsection

@push('scripts')
<script>
    const form = document.getElementById('filterForm');
    const box = document.getElementById('productTable');
    let timer = null;
    let controller = null;

    async function loadTable(url = null) {
        const params = new URLSearchParams(new FormData(form));
        [...params.keys()].forEach(k => { if (!params.get(k)) params.delete(k); });
        const target = url || `${form.action}?${params.toString()}`;

        if (controller) controller.abort();
        controller = new AbortController();

        box.style.opacity = .5;
        try {
            const res = await fetch(target, {
                signal: controller.signal,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!res.ok) throw new Error('Request failed');
            box.innerHTML = await res.text();
            updateBulkBar(); // table naya aaya, selection reset
            history.replaceState(null, '', res.url);
        } catch (err) {
            if (err.name !== 'AbortError') showToast('Could not load products.', 'danger');
        }
        box.style.opacity = 1;
    }

    // Search / price: typing ke 350ms baad. Dropdowns: turant.
    form.querySelectorAll('input').forEach(el =>
        el.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => loadTable(), 350);
        })
    );
    form.querySelectorAll('select').forEach(el =>
        el.addEventListener('change', () => loadTable())
    );
    form.addEventListener('submit', e => { e.preventDefault(); loadTable(); });

    document.getElementById('resetFilters').addEventListener('click', () => {
        form.querySelectorAll('input').forEach(el => el.value = '');
        form.querySelectorAll('select').forEach(el => el.selectedIndex = 0);
        loadTable();
    });

    // Pagination links aur delete buttons (event delegation)
    box.addEventListener('click', async (e) => {
        const link = e.target.closest('.pagination a');
        if (link) {
            e.preventDefault();
            loadTable(link.href);
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }

        const btn = e.target.closest('.js-ajax-delete');
        if (!btn) return;

        const result = await confirmDelete(t('":p0" will be moved to Trash.', { p0: btn.dataset.name }), 'Yes, move to Trash');
        if (!result.isConfirmed) return;

        try {
            const res = await fetch(btn.dataset.url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            if (!res.ok) throw new Error('Delete failed');
            const data = await res.json();
            showToast(data.message, 'success');
            await loadTable(location.href);
        } catch (err) {
            showToast('Could not delete the product.', 'danger');
        }
    });
    // ---------- Bulk actions ----------
    const bulkBar = document.getElementById('bulkBar');
    const bulkCount = document.getElementById('bulkCount');

    const rowChecks = () => [...box.querySelectorAll('.row-check')];
    const selectedIds = () => rowChecks().filter(c => c.checked).map(c => c.value);

    function updateBulkBar() {
        const ids = selectedIds();
        const checks = rowChecks();
        const all = box.querySelector('#selectAll');

        bulkCount.textContent = ids.length;
        bulkBar.classList.toggle('d-none', ids.length === 0);

        if (all) {
            all.checked = checks.length > 0 && ids.length === checks.length;
            all.indeterminate = ids.length > 0 && ids.length < checks.length;
        }
    }

    box.addEventListener('change', (e) => {
        if (e.target.id === 'selectAll') {
            rowChecks().forEach(c => c.checked = e.target.checked);
        }
        if (e.target.matches('.row-check, #selectAll')) updateBulkBar();
    });

    async function sendBulk(payload) {
        const ids = selectedIds();
        if (!ids.length) return;

        try {
            const res = await fetch(@json(route('products.bulk')), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ ids, ...payload }),
            });
            const data = await res.json();

            if (!res.ok) {
                const firstError = data.errors ? Object.values(data.errors)[0][0] : data.message;
                throw new Error(firstError || 'Bulk action failed.');
            }

            showToast(data.message, 'success');
            await loadTable(location.href);
        } catch (err) {
            showToast(err.message || 'Bulk action failed.', 'danger');
        }
    }

    document.getElementById('bulkDelete').addEventListener('click', async () => {
        const n = selectedIds().length;
        const result = await confirmDelete(t(':p0 product(s) will be moved to Trash.', { p0: n }), 'Yes, move to Trash');
        if (result.isConfirmed) sendBulk({ action: 'delete' });
    });

    document.getElementById('bulkCategoryApply').addEventListener('click', () => {
        const value = document.getElementById('bulkCategory').value;
        if (value === '') return showToast('Choose a category first.', 'info');
        sendBulk({ action: 'category', category_id: value === 'none' ? null : value });
    });

    document.getElementById('bulkStockApply').addEventListener('click', () => {
        const value = document.getElementById('bulkStockValue').value;
        if (value === '') return showToast('Enter a stock quantity.', 'info');
        sendBulk({
            action: 'stock',
            stock_mode: document.getElementById('bulkStockMode').value,
            stock_value: parseInt(value, 10),
        });
    });

    document.getElementById('bulkClear').addEventListener('click', () => {
        rowChecks().forEach(c => c.checked = false);
        updateBulkBar();
    });
</script>
@endpush