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
                        <a href="{{ route('umkm-users.index') }}">{{ tr('umkm-users') }}</a>
                    </li>
                    <li class="breadcrumb-item active">{{ tr('edit') }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="card my-3">
        {{-- <div class="card-header">
        <div>
            <a class="btn btn-secondary" href="{{ route('umkm-users.index') }}"><i class="fas fa-arrow-left me-2"></i>Back</a>
        </div>
    </div> --}}
        <form action="{{ route('umkm-users.update', $umkmUser->id) }}" method="POST" class="needs-validation"  enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('backend.umkm.users.form')
            </div>
            <div class="card-footer float-end">
                <a href="{{ route('umkm-users.index') }}" class="btn btn-secondary">{{ tr('back') }}</a>
                <button type="submit" class="btn btn-primary">{{ tr('submit') }}</button>
            </div>
        </form>
    </div>
@endsection
