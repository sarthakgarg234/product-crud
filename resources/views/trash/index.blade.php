@extends('layouts.app')

@section('title', __('Trash'))

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-0">{{ __('Trash') }}</h2>
        <p class="text-muted mb-0">{{ __('Deleted products can be restored') }}</p>
    </div>

    @if ($products->total() > 0)
        <form action="{{ route('trash.empty') }}" method="POST" class="js-confirm-delete"
              data-text="{{ __('All products in the trash will be permanently deleted.') }}">
            @csrf
            @method('DELETE')
            <button class="btn btn-outline-danger"><i class="bi bi-trash3"></i> {{ __('Empty trash') }}</button>
        </form>
    @endif
</div>

<div class="card app-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-4">{{ __('Product') }}</th>
                    <th class="d-none d-md-table-cell">{{ __('Category') }}</th>
                    <th>{{ __('Deleted') }}</th>
                    <th class="text-end pe-4">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-3">
                            @if ($product->image_url)
                                <img src="{{ $product->image_url }}" class="thumb" alt="{{ $product->name }}">
                            @else
                                <span class="avatar">{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                            @endif
                            <div>
                                <div class="fw-semibold">{{ $product->name }}</div>
                                <small class="text-muted">${{ number_format($product->price, 2) }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="d-none d-md-table-cell">{{ $product->category->name ?? '-' }}</td>
                    <td class="text-muted">{{ $product->deleted_at->diffForHumans() }}</td>
                    <td class="text-end pe-4 text-nowrap">
                        <form action="{{ route('trash.restore', $product) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-outline-success" title="{{ __('Restore') }}">
                                <i class="bi bi-arrow-counterclockwise"></i> {{ __('Restore') }}
                            </button>
                        </form>

                        <form action="{{ route('trash.force-delete', $product) }}" method="POST"
                              class="js-confirm-delete d-inline"
                              data-text="{{ __('":p0" will be permanently deleted.', ['p0' => $product->name]) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="{{ __('Delete forever') }}">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-5 text-muted">
                        <i class="bi bi-trash3 fs-1 d-block mb-2"></i>
                        {{ __('Trash is empty.') }}
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $products->links() }}
</div>
@endsection