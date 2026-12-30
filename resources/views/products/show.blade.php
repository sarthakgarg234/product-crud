@extends('layouts.app')

@section('title', $product->name)

@section('content')
@if ($readonly ?? false)
    <div class="alert alert-warning border-0 d-flex align-items-center gap-2">
        <i class="bi bi-eye"></i>
        {{ __("You are viewing another user's product (read only).") }}
        <strong class="ms-1">{{ $product->user->name ?? '' }}</strong>
    </div>
@endif
@php
    $gallery = $product->images;
    $mainImage = $gallery->firstWhere('is_main', true) ?? $gallery->first();
@endphp

<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="card app-card">
            <div class="card-body p-4 p-md-5">

                @if ($mainImage)
                    <div class="show-img-wrap mb-3">
                        <img id="mainShowImg" src="{{ $mainImage->url }}" alt="{{ $product->name }}" class="show-img">
                    </div>

                    @if ($gallery->count() > 1)
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @foreach ($gallery as $img)
                                <button type="button"
                                        class="gallery-thumb {{ $img->id === $mainImage->id ? 'active' : '' }}"
                                        data-src="{{ $img->url }}">
                                    <img src="{{ $img->url }}" alt="">
                                </button>
                            @endforeach
                        </div>
                    @else
                        <div class="mb-4"></div>
                    @endif
                @endif

                <div class="d-flex align-items-center gap-3 mb-4">
                    @unless ($mainImage)
                        <span class="avatar" style="width:56px;height:56px;font-size:1.4rem;">
                            {{ strtoupper(substr($product->name, 0, 1)) }}
                        </span>
                    @endunless
                    <div>
                        <h3 class="fw-bold mb-1">{{ $product->name }}</h3>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            @if ($product->category)
                                <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis">
                                    {{ $product->category->name }}
                                </span>
                            @endif
                            <small class="text-muted">
                                {{ __('Added :p0', ['p0' => $product->created_at->diffForHumans()]) }}
                            </small>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-body-tertiary">
                            <small class="text-muted d-block">{{ __('Price') }}</small>
                            <span class="fs-4 fw-bold">@money($product->price)</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-body-tertiary">
                            <small class="text-muted d-block">{{ __('Stock') }}</small>
                            <span class="fs-4 fw-bold">{{ $product->stock }}</span>
                        </div>
                    </div>
                </div>

                <h6 class="fw-semibold">{{ __('Description') }}</h6>
                <p class="text-muted">{{ $product->description ?: __('No description provided.') }}</p>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    @if ($readonly ?? false)
                        <a href="{{ route('products.index', ['owner' => $product->user_id]) }}" class="btn btn-outline-secondary">
                            {{ __('Back') }}
                        </a>
                    @else
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
                            <i class="bi bi-pencil"></i> {{ __('Edit') }}
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">{{ __('Back') }}</a>

                        <form action="{{ route('products.destroy', $product) }}" method="POST"
                            class="js-confirm-delete ms-auto"
                            data-text="{{ __('":p0" will be moved to Trash.', ['p0' => $product->name]) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger"><i class="bi bi-trash"></i> {{ __('Delete') }}</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        @include('products._variants-card')

        {{-- Stock & price history --}}
        <div class="card app-card mt-4">
            <div class="card-body">
                <h6 class="fw-semibold mb-1">
                    <i class="bi bi-graph-up text-primary me-1"></i> {{ __('Stock & price history') }}
                </h6>

                @if (empty($priceChart['data']) && empty($stockChart['data']))
                    <p class="text-muted small mb-0">
                        {{ __('No history yet. It starts recording from the next price or stock change.') }}
                    </p>
                @else
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <div class="small text-muted mb-1">{{ __('Price') }}</div>
                            <div style="position: relative; height: 200px;"><canvas id="priceChart"></canvas></div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-muted mb-1">{{ __('Stock') }}</div>
                            <div style="position: relative; height: 200px;"><canvas id="stockChart"></canvas></div>
                        </div>
                    </div>
                @endif
            </div>

            @if ($recentChanges->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">{{ __('When') }}</th>
                                <th>{{ __('Item') }}</th>
                                <th>{{ __('Change') }}</th>
                                <th>{{ __('Difference') }}</th>
                                <th>{{ __('Source') }}</th>
                                <th class="pe-4">{{ __('By') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($recentChanges as $row)
                            @php
                                $isPrice = $row->field === 'price';
                                $fmt = fn ($v) => $isPrice ? \App\Support\Settings::money($v) : number_format($v);
                                $delta = is_null($row->old_value) ? null : $row->new_value - $row->old_value;
                            @endphp
                            <tr>
                                <td class="ps-4 text-muted text-nowrap">{{ $row->created_at->translatedFormat('d M Y, h:i A') }}</td>
                                <td>
                                    <span class="badge {{ $isPrice ? 'bg-info-subtle text-info-emphasis' : 'bg-primary-subtle text-primary-emphasis' }}">
                                        {{ $isPrice ? __('Price') : __('Stock') }}
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    {{ is_null($row->old_value) ? __('Initial') : $fmt($row->old_value) }}
                                    &rarr; <strong>{{ $fmt($row->new_value) }}</strong>
                                </td>
                                <td>
                                    @if (! is_null($delta))
                                        <span class="fw-semibold {{ $delta >= 0 ? 'text-success' : 'text-danger' }}">
                                            {{ $delta >= 0 ? '+' : '-' }}{{ $fmt(abs($delta)) }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">
                                        {{ __(ucfirst($row->source)) }}
                                    </span>
                                </td>
                                <td class="pe-4">{{ $row->user->name ?? __('System') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Activity history (kisne kya badla) --}}
        <div class="card app-card mt-4">
            <div class="card-body pb-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0">
                    <i class="bi bi-clock-history text-primary me-1"></i> {{ __('History') }}
                </h6>
                @if ($historyTotal > 10 && ! ($readonly ?? false))
                    <a href="{{ route('activity.index', ['product' => $product->id]) }}" class="small fw-semibold">
                        {{ __('View all (:p0)', ['p0' => $historyTotal]) }} <i class="bi bi-arrow-right"></i>
                    </a>
                @endif
            </div>

            <ul class="list-group list-group-flush rounded-4 mt-2">
                @forelse ($history as $activity)
                    @include('activity._item', ['activity' => $activity])
                @empty
                    <li class="list-group-item text-center py-4 text-muted bg-transparent">
                        {{ __('No history recorded for this product yet.') }}
                    </li>
                @endforelse
            </ul>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    // Gallery: chhoti image par click se badi image badalti hai
    document.querySelectorAll('.gallery-thumb').forEach(btn => btn.addEventListener('click', () => {
        document.getElementById('mainShowImg').src = btn.dataset.src;
        document.querySelectorAll('.gallery-thumb').forEach(b => b.classList.toggle('active', b === btn));
    }));
</script>

@if (! empty($priceChart['data']) || ! empty($stockChart['data']))
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    function chartColors() {
        const dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        return {
            text: dark ? '#cbd5e1' : '#4b5563',
            grid: dark ? 'rgba(255,255,255,.08)' : 'rgba(0,0,0,.06)',
        };
    }
    function applyChartDefaults() {
        const c = chartColors();
        Chart.defaults.color = c.text;
        Chart.defaults.borderColor = c.grid;
    }
    applyChartDefaults();

    function lineChart(id, labels, data, color, extra = {}) {
        return new Chart(document.getElementById(id), {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    data,
                    borderColor: color,
                    backgroundColor: color + '22',
                    fill: true,
                    tension: .3,
                    pointRadius: 3,
                    ...extra,
                }],
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
            },
        });
    }

    const priceChart = lineChart('priceChart', @json($priceChart['labels']), @json($priceChart['data']), '#6366f1');
    const stockChart = lineChart('stockChart', @json($stockChart['labels']), @json($stockChart['data']), '#10b981',
        { stepped: true, tension: 0 });

    window.addEventListener('themechange', () => {
        applyChartDefaults();
        priceChart.update();
        stockChart.update();
    });
</script>
@endif
@endpush
