@extends('backend.layouts.app')

@section('content')
    <div class="card">
        <div class="card-body pb-0">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-style1">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">{{ tr('dashboard') }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('umkm-product-sales.index') }}">{{ tr('umkm_product_sales') }}</a>
                    </li>
                    <li class="breadcrumb-item active">{{ tr('create') }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="my-3">
        {{-- <div class="card-header">
        <div>
            <a class="btn btn-secondary" href="{{ route('umkm-product-sales.index') }}"><i class="fas fa-arrow-left me-2"></i>Back</a>
        </div>
    </div> --}}
        <form action="{{ route('umkm-product-sales.store') }}" method="POST" class="needs-validation">
            @csrf
            {{-- <div class="card-body"> --}}
            @include('backend.umkm.sales.form')
            {{-- </div> --}}
            {{-- <div class="card-footer float-end">
        <a href="{{ route('umkm-product-sales.index') }}" class="btn btn-secondary">{{ tr('back') }}</a>
        <button type="submit" class="btn btn-primary">{{ tr('submit') }}</button>
      </div> --}}
        </form>
    </div>
@endsection
