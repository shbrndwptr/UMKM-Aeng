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
                    <li class="breadcrumb-item active">{{ tr('create') }}</li>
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
            <form class="needs-validation" action="{{ route('role-permissions.store') }}" method="POST" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label is-required" for="bs-validation-name">{{ tr('name') }} Role</label>
                    <input type="text" name="name" class="form-control" id="bs-validation-name"
                        placeholder="ex. Admin Staff" value="{{ old('name') }}" required />
                    <div class="valid-feedback">Looks good!</div>
                    <div class="invalid-feedback">Harap isi nama role.</div>
                </div>
                @foreach ($permissions as $name => $perm)
                    <div class="mb-3">
                        <label class="form-label" for="{{ $name }}">{{ ucwords(str_replace('-', ' ', $name)) }}
                            Permissions</label>
                        <div class="select2-primary">
                            <select class="select2-custom form-control select2 select2-primary" id="{{ $name }}"
                                data-placeholder="Pilih Item" name="{{ $name }}[]" multiple="multiple">
                                <option></option>
                                @foreach ($perm as $item)
                                    <option value="{{ $item->name }}">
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
@push('script')
    <script type="text/javascript">
        $(function() {


            $(".select2-custom").select2({
                placeholder: $(this).attr('data-placeholder')
            });

            /*------------------------------------------
             --------------------------------------------
             Pass Header Token
             --------------------------------------------
             --------------------------------------------*/
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            /*------------------------------------------
            --------------------------------------------
            Render DataTable
            --------------------------------------------
            --------------------------------------------*/
            var table = $('#myTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('role-permissions.index') }}",
                bDestroy: true,
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'role',
                        name: 'role'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
                //   columnDefs: [
                //     {
                //         // For Responsive
                //         class{{ tr('name') }}: 'control',
                //         orderable: false,
                //         searchable: false,
                //         responsivePriority: 2,
                //         targets: 0,
                //         render: function (data, type, full, meta) {
                //             return data;
                //         }
                //     },
                //   ]
            });
        });
    </script>
@endpush
