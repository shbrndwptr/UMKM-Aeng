@extends('backend.layouts.app')
@section('title', 'Role & Permissions')

@section('content')
    <div class="card">
        <div class="card-body pb-0">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-style1">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">{{ tr('dashboard') }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('role-permissions.index') }}">{{ tr('role_permissions') }}</a>
                    </li>
                    <li class="breadcrumb-item active">{{ tr('edit') }}</li>
                </ol>
            </nav>
        </div>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="card my-3">
        <div class="card-header d-flex align-items-center justify-content-between">
            {{ tr('create') }} Role & Permission
        </div>
        <div class="card-body">
            <form class="needs-validation" action="{{ route('role-permissions.update', $role->id) }}" method="POST"
                novalidate>
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label is-required" for="bs-validation-name">Nama Role</label>
                    <input type="text" name="name" class="form-control" id="bs-validation-name"
                        placeholder="ex. Admin Staff" value="{{ $role->name }}" required />
                    <div class="valid-feedback">Looks good!</div>
                    <div class="invalid-feedback">Harap isi nama role.</div>
                </div>
                @foreach ($permissions as $name => $perm)
                    <div class="mb-3">
                        <label class="form-label" for="{{ $name }}">{{ ucwords(str_replace('-', ' ', $name)) }}
                            Permissions</label>
                        <div class="select2-primary">
                            <select class="basic-select2 form-control" id="{{ $name }}"
                                data-placeholder="Pilih Item" name="{{ $name }}[]" multiple="multiple">
                                <option></option>
                                @foreach ($perm as $item)
                                    <option value="{{ $item->name }}"
                                        {{ $role->hasPermissionTo($item->name) ? 'selected' : '' }}>
                                        {{ ucwords(explode('_', $item->name)[0] . ' ' . str_replace('-', ' ', explode('_', $item->name)[1])) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                @endforeach
                <div class="row text-end">
                    <div class="col-12">
                        <a href="{{ route('role-permissions.index') }}" class="btn btn-secondary">{{ tr('back') }}</a>
                        <button type="submit" class="btn btn-primary">{{ tr('submit') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- / Content -->
@endsection
