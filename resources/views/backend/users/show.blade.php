@extends('backend.layouts')

@section('backend_contains')
    <div class="content-wrapper">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="mb-0">
                    <span><iconify-icon icon="oui:users" width="24" height="24"></iconify-icon></span>
                    All Users
                </h5>
                <div class="d-flex gap-2">
                    <!-- Search form -->
                    <form action="{{ route('dashboard.user.add.show') }}" method="GET" class="d-flex">
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="form-control form-control-sm me-2"
                               placeholder="🔍 Search by name/email">
                        <button type="submit" class="btn btn-sm btn-outline-secondary">Search</button>
                    </form>

                    <!-- Add user button -->
                    <a href="{{ route('dashboard.user.add.index') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-person-plus-fill"></i> Add New User
                    </a>
                </div>
            </div>

            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @elseif(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Profile</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Created</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $key => $user)
                                <tr>
                                    <td>{{ $users->firstItem() + $key }}</td>
                                    <td>
                                        <img src="{{ $user->profile_image ? asset($user->profile_image) : asset('images/upload.webp') }}"
                                            alt="profile" class="rounded-circle"
                                            style="width:50px; height:50px; object-fit:cover;">
                                    </td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->created_at->format('d M, Y') }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('dashboard.user.add.edit',$user->id) }}" class="btn btn-sm btn-info">
                                            <iconify-icon icon="basil:edit-outline" width="22" height="22"></iconify-icon>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger"
                                                onclick="confirmDelete({{ $user->id }})">
                                            <iconify-icon icon="tdesign:delete" width="22" height="22"></iconify-icon>
                                        </button>
                                        <form id="delete-form-{{ $user->id }}"
                                              action="{{ route('dashboard.user.add.delete', $user->id) }}"
                                              method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-danger">No users found 🙁</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3 d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
                    </small>
                    <div>
                        {{ $users->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('backend_js')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(userId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This user will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + userId).submit();
                }
            });
        }
    </script>
@endpush
