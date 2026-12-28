@extends('layouts.app')

@section('title', __('Categories'))

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-0">{{ __('Categories') }}</h2>
    <p class="text-muted mb-0">{{ __('Group your products') }}</p>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card app-card">
            <div class="card-body p-4">
                <h6 class="fw-semibold mb-3">{{ __('Add category') }}</h6>
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="{{ __('e.g. Electronics') }}">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <button class="btn btn-primary w-100 mt-3"><i class="bi bi-plus-lg"></i> {{ __('Add') }}</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card app-card">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">{{ __('Name') }}</th>
                            <th>{{ __('Products') }}</th>
                            <th class="text-end pe-4">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $category->name }}</td>
                            <td>
                                <a href="{{ route('products.index', ['category' => $category->id]) }}"
                                   class="badge rounded-pill bg-primary-subtle text-primary-emphasis text-decoration-none">
                                    {{ __(':p0 products', ['p0' => $category->products_count]) }}
                                </a>
                            </td>
                            <td class="text-end pe-4">
                                <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                      class="js-confirm-delete d-inline"
                                      data-text="{{ __('Products in ":p0" will become uncategorized.', ['p0' => $category->name]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">
                                <i class="bi bi-tags fs-1 d-block mb-2"></i>
                                {{ __('No categories yet. Add your first one.') }}
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection