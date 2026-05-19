@extends('backend.layouts.app')

@section('title', 'umkm_products')

@section('content')
    <div class="card">
        <div class="card-body pb-0">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-style1">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">{{ tr('dashboard') }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('umkm-products.index') }}">{{ tr('umkm_products') }}</a>
                    </li>
                    <li class="breadcrumb-item active">{{ tr('list') }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="card my-3">
        <div class="card-header">
            <div>
                <a class="btn btn-primary" href="{{ route('umkm-products.create') }}"><i
                        class="icon-base bx bx-plus me-2"></i>{{ tr('create') }} Product</a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('umkm-products.index') }}" method="GET">
                <div class="row justify-content-end mb-3">
                    <div class="col-12 col-lg-3">
                        <div class="input-group">
                            <input type="text" placeholder="{{ tr('search') }}" name="search"
                                value="{{ old('search', $search ?? '') }}" class="form-control form-search">
                            <button type="submit" class="btn btn-primary"><i class="icon-base bx bx-search"></i></button>
                        </div>
                    </div>
                </div>
            </form>
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>{{ tr('umkm') }}</th>
                            <th>{{ tr('item') }}</th>
                            <th>{{ tr('category') }}</th>
                            <th>{{ tr('price') }}</th>
                            <th>Status</th>
                            <th>{{ tr('actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $x => $item)
                            <tr>
                                <td>{{ $x + 1 }}</td>
                                <td>{{ $item->umkm->name }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->category->name }}</td>
                                <td>{{ formatRupiah($item->price) }}</td>
                                <td>
                                    <x-badge-status status="{{ $item->status }}" />
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
                                        <div class="dropdown-menu">

                                            @can('create_umkm-products')
                                                <a class="dropdown-item" href="{{ route('umkm-products.edit', $item->id) }}"><i
                                                        class="icon-base bx bx-edit-alt me-1"></i> {{ tr('edit') }}</a>
                                            @endcan
                                            @can('delete_umkm-products')
                                                <a href="{{ route('umkm-products.destroy', $item->id) }}"
                                                    class="dropdown-item btn-delete" type="submit"
                                                    data-confirm-delete="true"><i class="icon-base bx bx-trash me-1"></i>
                                                    {{ tr('delete') }}</a>
                                            @endcan
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">{{ tr('no_item_found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection
