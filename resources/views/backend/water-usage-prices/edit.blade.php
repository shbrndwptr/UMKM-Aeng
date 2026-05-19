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
            <a href="{{ route('water-usage-prices.index') }}">{{ tr('water_usage_prices') }}</a>
          </li>
          <li class="breadcrumb-item active">{{ tr('edit') }}</li>
        </ol>
      </nav>
    </div>
  </div>
<div class="card my-3">
    {{-- <div class="card-header">
        <div>
            <a class="btn btn-secondary" href="{{ route('water-usage-prices.index') }}"><i class="fas fa-arrow-left me-2"></i>Back</a>
        </div>
    </div> --}}
    <form action="{{ route('water-usage-prices.update', $waterUsagePrice->id) }}" method="POST" class="needs-validation">
      @csrf
      @method('PUT')
      <div class="card-body">
          @include('backend.water-usage-prices.form')
      </div>
      <div class="card-footer float-end">
        <a href="{{ route('water-usage-prices.index') }}" class="btn btn-secondary">{{ tr('back') }}</a>
        <button type="submit" class="btn btn-primary">{{ tr('submit') }}</button>
      </div>
    </form>
</div>
@endsection