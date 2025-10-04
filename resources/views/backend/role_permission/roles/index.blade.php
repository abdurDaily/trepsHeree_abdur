@extends('backend.layouts')

@section('backend_contains')
<div class="container-fluid py-4">
    <div class="card shadow-sm rounded-4">
        <div class="card-header">
            <h4>Roles Management</h4>
        </div>

        <div class="card-body">
            @php
                $currentUser = auth()->user();
                $allRoles = $roles;

                if ($currentUser->hasRole('admin')) {
                    $visibleRoles = $allRoles; // admin sees all
                } elseif ($currentUser->hasRole('manager')) {
                    $allowed = ['manager', 'editor', 'user'];
                    $visibleRoles = $allRoles->filter(fn($role) => in_array($role->name, $allowed));
                } elseif ($currentUser->hasRole('editor')) {
                    $allowed = ['user'];
                    $visibleRoles = $allRoles->filter(fn($role) => in_array($role->name, $allowed));
                } else {
                    $visibleRoles = collect([]);
                }
            @endphp

            @if($currentUser->hasRole('admin'))
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Add Role Form --}}
            <form action="{{ route('dashboard.roles.store') }}" method="POST" class="mb-4">
                @csrf
                <div class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control" placeholder="Enter new role name" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">
                            Add Role <iconify-icon icon="mdi:plus" width="20" height="20"></iconify-icon>
                        </button>
                    </div>
                </div>
            </form>
            @endif

            {{-- Roles Table --}}
            @if($visibleRoles->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Role</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($visibleRoles as $role)
                        <tr>
                            <td width="10%" align="center">{{ $loop->iteration }}</td>
                            <td>{{ str($role->name)->headline() }}</td>
                            <td width="20%" class="text-center">
                                <div class="btn-group">
                                    <a title="Add User to {{ $role->name }}" class="btn btn-sm btn-primary"
                                        href="{{ route('dashboard.users.roles.assignUser', $role->id) }}">
                                        <iconify-icon icon="uiw:user-add" width="20" height="20"></iconify-icon>
                                    </a>
                                    <a title="Permissions for {{ $role->name }}" class="btn btn-sm btn-warning text-dark"
                                        href="{{ route('dashboard.roles.permissions', $role->id) }}">
                                        <iconify-icon icon="fluent-mdl2:permissions" width="20" height="20"></iconify-icon>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3">No roles found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @else
                <p class="text-danger text-center">You don't have permission to view any roles!</p>
            @endif
        </div>
    </div>
</div>
@endsection
