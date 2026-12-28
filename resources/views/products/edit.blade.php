@extends('layouts.app')

@section('title', __('Edit Product'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card app-card">
            <div class="card-body p-4 p-md-5">
                <h3 class="fw-bold mb-4">{{ __('Edit Product') }}</h3>

                <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('products._form')

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary px-4"><i class="bi bi-check2"></i> {{ __('Update') }}</button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">{{ __('Cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection