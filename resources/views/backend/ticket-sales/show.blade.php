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
                        <a href="{{ route('ticket-sales.index') }}">{{ tr('ticket_sales') }}</a>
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
                        <h5>#{{ $ticketSale->code }}</h5>
                    </div>
                    <div class="mb-3">
                        <label for="total" class="form-label">{{ tr('transaction_date') }}</label>
                        <h5>{{ dateFormatter($ticketSale->transaction_date) }}</h5>
                    </div>
                    <div class="mb-3">
                        <label for="total" class="form-label">{{ tr('ticketing_staff') }}</label>
                        <h5>{{ $ticketSale->user->name }}</h5>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">{{ tr('status') }}</label>
                        <h5>
                            <x-badge-status status="{{ $ticketSale->status }}" />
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
                                    <th>{{ tr('total') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ticketSale->items as $x => $item)
                                    <tr>
                                        <td>{{ $x + 1 }}</td>
                                        <td>
                                            {{ $item->ticket->name }}
                                        </td>
                                        <td>
                                            {{ formatRupiah($item->price) }}
                                        </td>
                                        <td>
                                            {{ formatRupiah($item->quantity, '') }}
                                        </td>
                                        <td>
                                            {{ formatRupiah($item->total) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-end">Grand Total</th>
                                    <td>{{ formatRupiah($ticketSale->total) }}</td>
                                </tr>
                                <tr>
                                    <th colspan="4" class="text-end">{{ tr('payment_amount') }}</th>
                                    <td>{{ formatRupiah($ticketSale->payment_amount) }}</td>
                                </tr>
                                <tr>
                                    <th colspan="4" class="text-end">{{ tr('return_amount') }}</th>
                                    <td>{{ formatRupiah($ticketSale->return_amount) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <a href="{{ route('ticket-sales.index') }}" class="btn btn-secondary">{{ tr('back') }}</a>
                </div>
            </div>
        </div>
    </div>

    <!-- / Content -->
@endsection
