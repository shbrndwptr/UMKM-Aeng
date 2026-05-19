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
                    <li class="breadcrumb-item active">{{ tr('detail') }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="card my-3">
        <div class="card-header d-flex align-items-center justify-content-between">
            Detail {{ tr('role_permissions', 1) }}
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Permission {{ tr('name') }}</th>
                            <th>{{ tr('view') }}</th>
                            <th>{{ tr('create') }}</th>
                            <th>{{ tr('update') }}</th>
                            <th>{{ tr('delete') }}</th>
                            {{-- <th>Approval</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        @foreach ($permissions as $name => $permission)
                            @if (strpos($name, 'dashboard') !== false)
                                <tr>
                                    <td>{{ $no }}</td>
                                    <td>{{ ucwords(str_replace('-', ' ', $name)) }}</td>
                                    <td
                                        class="{{ $role->hasPermissionTo('view_' . $name) ? ($role->hasPermissionTo('view_' . $name) ? 'text-primary' : 'text-danger') : 'text-danger' }}">
                                        {{ $role->hasPermissionTo('view_' . $name) ? ($role->hasPermissionTo('view_' . $name) ? 'Yes' : 'No') : 'No' }}
                                    </td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    {{-- <td>-</td> --}}
                                </tr>
                            @else
                                <tr>
                                    <td>{{ $no }}</td>
                                    <td>{{ ucwords(str_replace('-', ' ', $name)) }}</td>
                                    <td
                                        class="{{ $role->hasPermissionTo('view_' . $name) ? ($role->hasPermissionTo('view_' . $name) ? 'text-primary' : 'text-danger') : 'text-danger' }}">
                                        {{ $role->hasPermissionTo('view_' . $name) ? ($role->hasPermissionTo('view_' . $name) ? 'Yes' : 'No') : 'No' }}
                                    </td>
                                    <td
                                        class="{{ $role->hasPermissionTo('create_' . $name) ? ($role->hasPermissionTo('create_' . $name) ? 'text-primary' : 'text-danger') : 'text-danger' }}">
                                        {{ $role->hasPermissionTo('create_' . $name) ? ($role->hasPermissionTo('create_' . $name) ? 'Yes' : '-') : 'No' }}
                                    </td>
                                    <td
                                        class="{{ $role->hasPermissionTo('update_' . $name) ? ($role->hasPermissionTo('update_' . $name) ? 'text-primary' : 'text-danger') : 'text-danger' }}">
                                        {{ $role->hasPermissionTo('update_' . $name) ? ($role->hasPermissionTo('update_' . $name) ? 'Yes' : 'No') : 'No' }}
                                    </td>
                                    <td
                                        class="{{ $role->hasPermissionTo('delete_' . $name) ? ($role->hasPermissionTo('delete_' . $name) ? 'text-primary' : 'text-danger') : 'text-danger' }}">
                                        {{ $role->hasPermissionTo('delete_' . $name) ? ($role->hasPermissionTo('delete_' . $name) ? 'Yes' : 'No') : 'No' }}
                                    </td>
                                    {{-- @if (count($permission) > 4)
                                <td class="{{ $role->hasPermissionTo('approval_'.$name) ? ($role->hasPermissionTo('approval_'.$name) ? 'text-success':'text-danger'):'text-danger' }}">{{ $role->hasPermissionTo('approval_'.$name) ? ($role->hasPermissionTo('approval_'.$name) ? 'Yes':'No'):'No' }}</td>
                                @else
                                <td>-</td>
                                @endif --}}
                                </tr>
                            @endif
                            <?php $no++; ?>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- / Content -->
@endsection
