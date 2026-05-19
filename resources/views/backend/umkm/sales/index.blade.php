@extends('backend.layouts.app')

@section('title', tr('umkm_product_sales'))

@section('content')
    <div class="card">
        <div class="card-body pb-0">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-style1">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">{{ tr('dashboard') }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('umkm-product-sales.index') }}">{{ tr('umkm_sales') }}</a>
                    </li>
                    <li class="breadcrumb-item active">{{ tr('list') }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="card my-3">
        <div class="card-header">

            @can('create_umkm-product-sales')
                <div>
                    <a class="btn btn-primary" href="{{ route('umkm-product-sales.create') }}"><i
                            class="icon-base bx bx-plus me-2"></i>{{ tr('create') }} {{ tr('data') }}</a>
                </div>
            @endcan
        </div>
        <div class="card-body">
            <form action="{{ route('umkm-product-sales.index') }}" method="GET">
                <div class="row justify-content-end mb-3 g-2">
                    <div class="col-12 col-md-2">
                        {{-- <label for="date_start" class="form-label mb-0 small">{{ tr('start_date') }}</label> --}}
                        <input type="date" id="date_start" name="date_start" placeholder="{{ tr('date_start') }}"
                            class="form-control basic-flatpickr2" value="{{ old('date_start', $date_start ?? '') }}">
                    </div>
                    <div class="col-12 col-md-2">
                        {{-- <label for="date_end" class="form-label mb-0 small">{{ tr('end_date') }}</label> --}}
                        <input type="date" id="date_end" placeholder="{{ tr('date_end') }}" name="date_end"
                            class="form-control basic-flatpickr2" value="{{ old('date_end', $date_end ?? '') }}">
                    </div>
                    <div class="col-12 col-lg-2">
                        <input type="text" placeholder="{{ tr('search') }}" name="search"
                            value="{{ old('search', $search ?? '') }}" class="form-control form-search">
                        {{-- <div class="input-group"> --}}
                        {{-- <button type="submit" class="btn btn-primary"><i class="icon-base bx bx-search"></i></button> --}}
                        {{-- </div> --}}
                    </div>
                    <div class="col-12 col-md-2 text-end">
                        <button type="submit" name="action" value="filter" class="btn btn-primary">
                            {{ __('Filter') }}
                        </button>

                        <button type="submit" name="action" value="export" class="btn btn-success">
                            <i class="icon-base bx bx-download me-2"></i>{{ tr('export') }}
                        </button>
                    </div>
                </div>
            </form>
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>{{ tr('customer') }}</th>
                            <th>{{ tr('umkm') }}</th>
                            <th>{{ tr('date') }}</th>
                            <th>{{ tr('amount') }}</th>
                            <th>Status</th>
                            <th>{{ tr('actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sales as $x => $item)
                            <tr>
                                <td>{{ $x + 1 }}</td>
                                <td>{{ $item->customer_name }}</td>
                                <td>{{ $item->umkm->name }}</td>
                                <td>{{ dateFormatter($item->transaction_date, 'd F Y, H:i') }}</td>
                                <td>{{ formatRupiah($item->total) }}</td>
                                <td>
                                    <x-badge-status status="{{ $item->status }}" />
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
                                        <div class="dropdown-menu">
                                            @if ($item->status == 'Unpaid')
                                                @can('update_umkm-product-sales')
                                                    <a class="dropdown-item"
                                                        href="{{ route('umkm-product-sales.edit', $item->id) }}"><i
                                                            class="icon-base bx bx-edit-alt me-1"></i> {{ tr('edit') }}</a>
                                                @endcan
                                            @endif
                                            {{-- <a href="{{ route('umkm-product-sales.destroy', $item->id) }}"
                                                        class="dropdown-item btn-delete" type="submit"
                                                        data-confirm-delete="true"><i class="icon-base bx bx-trash me-1"></i>
                                                        {{ tr('delete') }}</a> --}}
                                            <a class="dropdown-item"
                                                href="{{ route('umkm-product-sales.show', $item->id) }}"><i
                                                    class="icon-base bx bx-info-circle me-1"></i> Detail</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">{{ tr('no_data_found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $sales->links() }}
            </div>
        </div>
    </div>
@endsection
