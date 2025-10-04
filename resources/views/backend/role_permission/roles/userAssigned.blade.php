@extends('backend.layouts')

@section('backend_contains')
    <div class="container-fluid py-4">
        <div class="card shadow-sm rounded-4">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h4 class="mb-0">Assign User to {{ ucFirst($role->name) }}</h4>
                <button class="btn btn-primary d-inline-flex align-items-center" data-bs-toggle="modal"
                    data-bs-target="#addUserModal">
                    <span class="d-none d-md-inline">Add User </span>
                    <span class="ms-2"><iconify-icon icon="uiw:user-add" width="20"
                            height="20"></iconify-icon></span>
                </button>
            </div>

            <div class="card-body">
                @role('admin')
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>User Name</th>
                                    <th>User Email</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($role->users as $user)
                                    <tr>
                                        <td width="10%" align="center">{{ $loop->iteration }}</td>
                                        <td>{{ str($user->name) }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td width="20%" class="text-center">
                                            <div class="btn-group">
                                                <form
                                                    action="{{ route('dashboard.roles.users.remove', [$role->id, $user->id]) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure you want to remove this user from the role?')">
                                                        <iconify-icon icon="mingcute:delete-line" width="24"
                                                            height="24"></iconify-icon>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">No users found for this role</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-danger">Sorry you don't have any access here!</p>
                @endrole
            </div>
        </div>
    </div>

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Add Users to {{ ucFirst($role->name) }} Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addUserForm" action="{{ route('dashboard.roles.users.assign', $role->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="users" class="form-label">Select Users</label>
                            <select name="users[]" id="users" class="form-control" multiple="multiple"
                                style="width: 100%;">
                                <!-- Options will be loaded via AJAX -->
                            </select>
                            <small class="form-text text-muted">Search users by name or email address</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                            Assign Users
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('backend_css')
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css"
        rel="stylesheet" />
@endpush

@push('backend_js')
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize Select2 for user selection
            $('#users').select2({
                theme: 'bootstrap-5',
                placeholder: 'Search and select users...',
                allowClear: true,
                dropdownParent: $('#addUserModal'),
                ajax: {
                    url: '{{ route('dashboard.users.search') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term,
                            role_id: {{ $role->id }}, // Exclude users already in this role
                            page: params.page || 1
                        };
                    },
                    processResults: function(data, params) {
                        params.page = params.page || 1;

                        return {
                            results: data.results.map(function(user) {
                                return {
                                    id: user.id,
                                    text: user.name + ' (' + user.email + ')'
                                };
                            }),
                        };
                    },
                    cache: true
                },
                minimumInputLength: 1,
                templateResult: function(user) {
                    if (user.loading) {
                        return user.text;
                    }

                    var parts = user.text.match(/^(.+) \((.+)\)$/);
                    if (parts) {
                        return $('<div><strong>' + parts[1] +
                            '</strong><br><small class="text-muted">' + parts[2] + '</small></div>');
                    }
                    return user.text;
                },
                templateSelection: function(user) {
                    return user.text;
                }
            });

            // Handle form submission
            $('#addUserForm').on('submit', function(e) {
                e.preventDefault();

                var selectedUsers = $('#users').val();
                if (!selectedUsers || selectedUsers.length === 0) {
                    alert('Please select at least one user');
                    return;
                }

                var submitBtn = $(this).find('button[type="submit"]');
                var spinner = submitBtn.find('.spinner-border');

                // Show loading state
                submitBtn.prop('disabled', true);
                spinner.removeClass('d-none');

                // Submit form via AJAX
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            // Show success message
                            location.reload(); // Reload page to show updated user list
                        } else {
                            alert('Error: ' + (response.message || 'Something went wrong'));
                        }
                    },
                    error: function(xhr) {
                        var errorMessage = 'Something went wrong';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        alert('Error: ' + errorMessage);
                    },
                    complete: function() {
                        // Hide loading state
                        submitBtn.prop('disabled', false);
                        spinner.addClass('d-none');
                    }
                });
            });

            // Reset form when modal is closed
            $('#addUserModal').on('hidden.bs.modal', function() {
                $('#users').val(null).trigger('change');
                $('#addUserForm')[0].reset();
            });
        });
    </script>
@endpush
