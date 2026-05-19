@extends('backend.layouts.app')
@section('title', 'Ticket Sale')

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
                    <li class="breadcrumb-item active">{{ tr('detail') }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row g-2 my-3">

        <div class="col-12 col-xl-4">
            <div class="card">
                <div class="card-body">
                    <p class="fs-5 text-black fw-bold">{{ tr('transaction_information') }}</p>
                    <div class="mb-3">
                        <label for="total" class="form-label">{{ tr('reference') }} ID</label>
                        <h5>#{{ $sale->code }}</h5>
                    </div>
                    <div class="mb-3">
                        <label for="total" class="form-label">{{ tr('customer') }}</label>
                        <h5>{{ $sale->customer_name }}</h5>
                    </div>
                    <div class="mb-3">
                        <label for="total" class="form-label">{{ tr('transaction_date') }}</label>
                        <h5>{{ dateFormatter($sale->transaction_date) }}</h5>
                    </div>
                    <div class="mb-3">
                        <label for="total" class="form-label">{{ tr('umkm_user') }}</label>
                        <h5>{{ $sale->user->name }}</h5>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">{{ tr('status') }}</label>
                        <h5>
                            <x-badge-status status="{{ $sale->status }}" />
                        </h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-8">
            <div class="card">
                <div class="card-body">
                    <p class="fs-5 text-black fw-bold">{{ tr('purchased_items') }}</p>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ tr('item') }}</th>
                                    <th>{{ tr('price') }}</th>
                                    <th>{{ tr('quantity') }}</th>
                                    <th>{{ tr('note') }}</th>
                                    <th>{{ tr('total') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sale->items as $x => $item)
                                    <tr>
                                        <td>{{ $x + 1 }}</td>
                                        <td>
                                            {{ $item->umkmProduct->name }}
                                        </td>
                                        <td>
                                            {{ formatRupiah($item->price) }}
                                        </td>
                                        <td>
                                            {{ formatRupiah($item->quantity, '') }}
                                        </td>
                                        <td>
                                            {{ $item->note }}
                                        </td>
                                        <td>
                                            {{ formatRupiah($item->total) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="5" class="text-end">Grand Total</th>
                                    <td>{{ formatRupiah($sale->total) }}</td>
                                </tr>
                                <tr>
                                    <th colspan="5" class="text-end">{{ tr('payment_amount') }}</th>
                                    <td>{{ formatRupiah($sale->payment_amount) }}</td>
                                </tr>
                                <tr>
                                    <th colspan="5" class="text-end">{{ tr('return_amount') }}</th>
                                    <td>{{ formatRupiah($sale->return_amount) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('umkm-product-sales.index') }}" class="btn btn-secondary">{{ tr('back') }}</a>
                </div>
            </div>
        </div>
    </div>

    <!-- / Content -->
@endsection
