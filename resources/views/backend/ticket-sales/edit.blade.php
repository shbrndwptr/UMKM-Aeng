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
                        <a href="{{ route('ticket-sales.index') }}">{{ tr('ticket-sales') }}</a>
                    </li>
                    <li class="breadcrumb-item active">{{ tr('edit') }}</li>
                </ol>
            </nav>
        </div>
    </div>
    {{-- <div class="card my-3"> --}}
    {{-- <div class="card-header">
        <div>
            <a class="btn btn-secondary" href="{{ route('ticket-sales.index') }}"><i class="fas fa-arrow-left me-2"></i>Back</a>
        </div>
    </div> --}}
    <form action="{{ route('ticket-sales.update', $ticketSale->id) }}" method="POST" class="needs-validation">
        @csrf
        @method('PUT')
        {{-- <div class="card-body"> --}}
        @include('backend.tickets.form')
        {{-- </div> --}}
        {{-- <div class="card-footer float-end">
        <a href="{{ route('ticket-sales.index') }}" class="btn btn-secondary">{{ tr('back') }}</a>
        <button type="submit" class="btn btn-primary">{{ tr('submit') }}</button>
      </div> --}}
    </form>
    {{-- </div> --}}
@endsection
