@extends('backend.layouts.app')

@section('title', 'Tickets')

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
                    <li class="breadcrumb-item active">{{ tr('list') }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card my-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-end gap-2">
            {{-- Left side: Create button --}}
            <div>
                @can('create_ticket-sales')
                    <a class="btn btn-primary" href="{{ route('ticket-sales.create') }}">
                        <i class="icon-base bx bx-plus me-2"></i>{{ tr('create') }} {{ tr('ticket_sales') }}
                    </a>
                @endcan
            </div>

            {{-- <form action="{{ route('ticket-sales.export') }}" target="_blank" method="GET" class="row g-2 justify-content-end">
                <div class="col-12 col-md-4">
                    <input type="date" id="date_start" name="date_start" placeholder="{{ tr('date_start') }}" class="form-control basic-flatpickr2"
                        value="{{ old('date_start', $date_start ?? '') }}">
                </div>
                <div class="col-12 col-md-4">
                    <input type="date" id="date_end" placeholder="{{ tr('date_end') }}" name="date_end" class="form-control basic-flatpickr2"
                        value="{{ old('date_end', $date_end ?? '') }}">
                </div>
                <div class="col-12 col-md-4">
                    <button type="submit" class="btn btn-success w-100 ">
                        <i class="icon-base bx bx-download me-2"></i>{{ tr('export') }}
                    </button>
                </div>
            </form> --}}
        </div>

        <div class="card-body">
            {{-- Search --}}
            <form action="{{ route('ticket-sales.index') }}" method="GET">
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

            {{-- Table --}}
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>{{ tr('reference') }}</th>
                            <th>{{ tr('date') }}</th>
                            <th>{{ tr('Staff') }}</th>
                            <th>{{ tr('amount') }}</th>
                            <th>Status</th>
                            <th>{{ tr('actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ticketSales as $x => $item)
                            <tr>
                                <td>{{ $x + 1 }}</td>
                                <td>{{ $item->code }}</td>
                                <td>{{ dateFormatter($item->created_at) }}</td>
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td>{{ formatRupiah($item->total) }}</td>
                                <td>
                                    <x-badge-status status="{{ $item->status }}" />
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item" href="{{ route('ticket-sales.show', $item->id) }}">
                                                <i class="icon-base bx bx-info-circle me-1"></i> Detail
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">{{ tr('data_not_available') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $ticketSales->links() }}
            </div>
        </div>
    </div>
@endsection
