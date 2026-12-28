@extends('layouts.app')

@section('title', __('Dashboard'))

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-0">{{ __('Dashboard') }}</h2>
    <p class="text-muted mb-0">{{ __('Overview of your inventory') }}</p>
</div>

@php
    $cards = [
        [__('Total Products'),   number_format($totalProducts),            'bi-box-seam',           '#6366f1'],
        [__('Total Stock Units'), number_format($totalStock),              'bi-stack',              '#0ea5e9'],
        [__('Stock Value'),      '$' . number_format($stockValue, 2),      'bi-cash-coin',          '#10b981'],
        [__('Out of Stock'),     number_format($outOfStock),               'bi-exclamation-octagon', '#ef4444'],
    ];
@endphp

<div class="row g-3 mb-4">
    @foreach ($cards as [$label, $value, $icon, $color])
        <div class="col-6 col-lg-3">
            <div class="card app-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon" style="background: {{ $color }}1a; color: {{ $color }};">
                        <i class="bi {{ $icon }}"></i>
                    </span>
                    <div>
                        <div class="text-muted small">{{ $label }}</div>
                        <div class="fs-4 fw-bold">{{ $value }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card app-card h-100">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">{{ __('Products by category') }}</h6>
                <div style="position: relative; height: 300px;">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card app-card h-100">
            <div class="card-body">
                <h6 class="fw-semibold mb-3">{{ __('Highest stock (top 8)') }}</h6>
                <div style="position: relative; height: 300px;">
                    <canvas id="stockChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card app-card">
    <div class="card-body pb-0">
        <h6 class="fw-semibold mb-0">
            <i class="bi bi-bell text-warning me-1"></i> {{ __('Low stock alerts') }}
            <small class="text-muted fw-normal">{{ __('(10 or fewer units)') }}</small>
        </h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 mt-2">
            <thead>
                <tr>
                    <th class="ps-4">{{ __('Product') }}</th>
                    <th class="d-none d-md-table-cell">{{ __('Category') }}</th>
                    <th>{{ __('Stock') }}</th>
                    <th class="text-end pe-4"></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($lowStock as $product)
                <tr>
                    <td class="ps-4 fw-semibold">{{ $product->name }}</td>
                    <td class="d-none d-md-table-cell">{{ $product->category->name ?? '-' }}</td>
                    <td>
                        @if ($product->stock === 0)
                            <span class="badge bg-danger-subtle text-danger-emphasis">{{ __('Out of stock') }}</span>
                        @else
                            <span class="badge bg-warning-subtle text-warning-emphasis">{{ __(':p0 left', ['p0' => $product->stock]) }}</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i> {{ __('Restock') }}
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">
                        <i class="bi bi-check-circle text-success fs-3 d-block mb-1"></i>
                        {{ __('All products are well stocked.') }}
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="card app-card mt-4">
    <div class="card-body pb-0 d-flex justify-content-between align-items-center">
        <h6 class="fw-semibold mb-0">
            <i class="bi bi-clock-history text-primary me-1"></i> {{ __('Recent activity') }}
        </h6>
        <a href="{{ route('activity.index') }}" class="small fw-semibold">
            {{ __('View all') }} <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <ul class="list-group list-group-flush rounded-4 mt-2">
        @forelse ($recentActivities as $activity)
            @include('activity._item', ['activity' => $activity, 'compact' => true])
        @empty
            <li class="list-group-item text-center py-4 text-muted bg-transparent">
                <i class="bi bi-clock-history fs-3 d-block mb-1"></i>
                {{ __('No activity yet.') }}
            </li>
        @endforelse
    </ul>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const palette = ['#6366f1', '#8b5cf6', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', '#ec4899', '#14b8a6'];

    function themeColors() {
        const dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        return {
            text: dark ? '#cbd5e1' : '#4b5563',
            grid: dark ? 'rgba(255,255,255,.08)' : 'rgba(0,0,0,.06)',
        };
    }

    function setChartDefaults() {
        const c = themeColors();
        Chart.defaults.color = c.text;
        Chart.defaults.borderColor = c.grid;
    }
    setChartDefaults();

    const categoryChart = new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: @json($categoryLabels),
            datasets: [{ data: @json($categoryCounts), backgroundColor: palette, borderWidth: 0 }],
        },
        options: {
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: { legend: { position: 'bottom' } },
        },
    });

    const stockChart = new Chart(document.getElementById('stockChart'), {
        type: 'bar',
        data: {
            labels: @json($topStockLabels),
            datasets: [{
                label: t('Stock'),
                data: @json($topStockValues),
                backgroundColor: '#6366f1',
                borderRadius: 6,
            }],
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } },
        },
    });

    // Dark mode toggle par charts ke colors badlo
    window.addEventListener('themechange', () => {
        setChartDefaults();
        categoryChart.update();
        stockChart.update();
    });
</script>
@endpush