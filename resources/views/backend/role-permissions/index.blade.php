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
                    <li class="breadcrumb-item active">{{ tr('list') }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="card my-3">
        <div class="card-header d-flex align-items-center justify-content-between">
            @can('create_role-permissions')
                <a href="{{ route('role-permissions.create') }}" class="btn btn-primary"><i
                        class="icon-base bx bx-plus me-2"></i>{{ tr('create') }} {{ tr('role') }}</a>
            @endcan
        </div>
        <div class="card-body">
            <div class="table-responsive text-nowrap">
                <table class="table" id="myTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            {{-- <th>{{ tr('type') }}</th> --}}
                            <th>{{ tr('name') }}</th>
                            <th>{{ tr('actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $x => $item)
                            <tr>
                                <td>{{ $x + 1 }}</td>
                                {{-- <td>{{ $item->guard_name == 'web' ? "Admin":"UMKM" }}</td> --}}
                                <td>{{ $item->name }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                            data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
                                        <div class="dropdown-menu">
                                            @if ($item->id != 1 || strtolower($item->name) !== 'superadmin')
                                                <a class="dropdown-item"
                                                    href="{{ route('role-permissions.edit', $item->id) }}"><i
                                                        class="icon-base bx bx-edit-alt me-1"></i> {{ tr('edit') }}</a>
                                            @endif
                                            @if ($item->name != 'Superadmin')
                                                <a href="{{ route('role-permissions.destroy', $item->id) }}"
                                                    class="dropdown-item btn-delete" type="submit"
                                                    data-confirm-delete="true"><i class="icon-base bx bx-trash me-1"></i>
                                                    {{ tr('delete') }}</a>
                                                {{-- <form action="{{ route('role-permissions.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                        </form> --}}
                                            @endif
                                            <a href="{{ route('role-permissions.show', $item->id) }}"
                                                class="dropdown-item"><i class="icon-base bx bx-info-circle me-1"></i>
                                                Detail</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3 float-end">
                {{ $data->links() }}
            </div>
        </div>
    </div>
    <!-- / Content -->
@endsection
@push('script')
    <script type="text/javascript">
        $(function() {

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
