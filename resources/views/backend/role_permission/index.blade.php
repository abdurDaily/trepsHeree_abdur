@extends('backend.layouts')

@section('backend_contains')
<div class="container-fluid py-4">
    <div class="card shadow-sm rounded-4">
        <div class="card-header">
            <h4>Users Management</h4>
        </div>


        <div class="card-body">
            @role('admin')

            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Roles</th>
                            <th>Permissions</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <form action="{{ route('dashboard.users.updateRolesPermissions', $user->id) }}"
                                method="POST">
                                @csrf
                                @method('PUT')
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>

                                {{-- Roles checkboxes --}}
                                <td>
                                    @foreach($roles as $role)
                                    <div class="form-check">
                                        <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                            class="form-check-input" {{ $user->hasRole($role->name) ? 'checked' : '' }}>
                                        <label class="form-check-label">{{ $role->name }}</label>
                                    </div>
                                    @endforeach
                                </td>

                                {{-- Permissions checkboxes --}}
                                <td>
                                    @foreach($permissions as $permission)
                                    @php
                                    $isChecked = false;

                                    if ($user->hasRole('admin')) {
                                    // Admin gets everything checked
                                    $isChecked = true;
                                    } elseif ($user->hasRole('manager') && Str::contains($permission->name, 'delete')) {
                                    $isChecked = true;
                                    } elseif ($user->hasRole('editor') && Str::contains($permission->name, 'edit')) {
                                    $isChecked = true;
                                    } elseif ($user->hasRole('user') && Str::contains($permission->name, 'view')) {
                                    $isChecked = true;
                                    }
                                    @endphp

                                    <div class="form-check">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                            class="form-check-input" {{ $isChecked ? 'checked' : '' }}>
                                        <label class="form-check-label">{{ $permission->name }}</label>
                                    </div>
                                    @endforeach
                                </td>


                                <td>
                                    @role(['admin' ])
                                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                    @else
                                    <p>No Access for you</p>
                                    @endrole
                                </td>
                            </form>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-danger">Sorry you don't have any access here!</p>
            @endrole
        </div>

    </div>
</div>
@endsection