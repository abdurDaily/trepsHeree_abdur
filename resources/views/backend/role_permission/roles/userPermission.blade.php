@extends('backend.layouts')

@section('backend_contains')
    <div class="container-fluid py-4">
        <form id="permissionForm" action="{{ route('dashboard.roles.permissions.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card shadow-sm rounded-4">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h4 class="mb-0">Permissions for {{ ucfirst($role->name) }} Role</h4>
                    <button type="submit" class="btn btn-primary" id="updateBtn">
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        <iconify-icon icon="mdi:content-save" width="20" height="20"></iconify-icon>
                        Update Permissions
                    </button>
                </div>

                <div class="card-body">
                    @php
                        $currentUser = auth()->user();

                        if ($currentUser->hasRole('admin')) {
                            $visiblePermissions = $permissions;
                        } elseif ($currentUser->hasRole('manager')) {
                            $allowedKeywords = [
                                'tour package',
                                'visa application',
                                'blog',
                                'banner',
                                'about',
                                'user message',
                                'order',
                            ];
                            $visiblePermissions = $permissions->filter(function ($p) use ($allowedKeywords) {
                                foreach ($allowedKeywords as $keyword) {
                                    if (str_contains($p->name, $keyword)) {
                                        return true;
                                    }
                                }
                                return false;
                            });
                        } elseif ($currentUser->hasRole('editor')) {
                            $allowedKeywords = ['blog', 'banner', 'about'];
                            $visiblePermissions = $permissions->filter(function ($p) use ($allowedKeywords) {
                                foreach ($allowedKeywords as $keyword) {
                                    if (str_contains($p->name, $keyword)) {
                                        return true;
                                    }
                                }
                                return false;
                            });
                        } else {
                            $visiblePermissions = collect([]);
                        }
                    @endphp

                    @if ($visiblePermissions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th colspan="2" width="5%" class="text-center">#</th>
                                        <th>Permission Name</th>
                                        <th>Description</th>
                                        <th width="15%" class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($visiblePermissions as $permission)
                                        <tr>
                                            <td class="text-center">
                                                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                                    class="form-check-input permission-checkbox"
                                                    id="permission_{{ $permission->id }}"
                                                    {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                            </td>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td>
                                                <label for="permission_{{ $permission->id }}"
                                                    class="form-label mb-0 fw-semibold">
                                                    {{ ucfirst(str_replace(['-', '_'], ' ', $permission->name)) }}
                                                </label>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $permission->description ?? 'Permission to ' . str_replace(['-', '_'], ' ', $permission->name) }}
                                                </small>
                                            </td>
                                            <td class="text-center">
                                                @if ($role->hasPermissionTo($permission->name))
                                                    <span class="badge bg-success">
                                                        <iconify-icon icon="mdi:check" width="16"
                                                            height="16"></iconify-icon>
                                                        Granted
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        <iconify-icon icon="mdi:close" width="16"
                                                            height="16"></iconify-icon>
                                                        Not Granted
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">
                                                <iconify-icon icon="mdi:shield-alert" width="48" height="48"
                                                    class="text-muted"></iconify-icon>
                                                <p class="text-muted mt-2">No permissions available for your role.</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <iconify-icon icon="mdi:information" width="20" height="20"
                                        class="text-info me-2"></iconify-icon>
                                    <small class="text-muted">
                                        Total: {{ $visiblePermissions->count() }} permissions |
                                        Granted: <span id="grantedCount">{{ $role->permissions->count() }}</span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <iconify-icon icon="mdi:lock" width="64" height="64" class="text-danger"></iconify-icon>
                            <h5 class="text-danger mt-3">Access Denied</h5>
                            <p class="text-muted">Sorry, you don't have permission to view or assign any permissions!</p>
                        </div>
                    @endif
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            const permissionCheckboxes = $('.permission-checkbox');
            const updateBtn = $('#updateBtn');
            const grantedCount = $('#grantedCount');

            // Store original state for reset
            const originalState = {};
            permissionCheckboxes.each(function() {
                originalState[$(this).val()] = $(this).is(':checked');
            });

            // Update UI
            function updateUI() {
                const checkedCount = permissionCheckboxes.filter(':checked').length;
                grantedCount.text(checkedCount);
                permissionCheckboxes.each(function() {
                    const row = $(this).closest('tr');
                    const badge = row.find('.badge');
                    if ($(this).is(':checked')) {
                        badge.removeClass('bg-secondary').addClass('bg-success').html(
                            '<iconify-icon icon="mdi:check" width="16" height="16"></iconify-icon> Granted'
                            );
                    } else {
                        badge.removeClass('bg-success').addClass('bg-secondary').html(
                            '<iconify-icon icon="mdi:close" width="16" height="16"></iconify-icon> Not Granted'
                            );
                    }
                });
            }

            // Checkbox change
            permissionCheckboxes.on('change', updateUI);

            // Form submit
            $('#permissionForm').on('submit', function(e) {
                e.preventDefault();
                const checkedPermissions = permissionCheckboxes.filter(':checked').length;
                if (!confirm(
                        `Are you sure you want to update permissions?\n${checkedPermissions} permission(s) will be granted.`
                        )) return;

                const spinner = updateBtn.find('.spinner-border');
                updateBtn.prop('disabled', true);
                spinner.removeClass('d-none');

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            permissionCheckboxes.each(function() {
                                originalState[$(this).val()] = $(this).is(':checked');
                            });
                            updateUI();
                        } else {
                            alert(response.message || 'Something went wrong');
                        }
                    },
                    error: function(xhr) {
                        alert('Something went wrong');
                    },
                    complete: function() {
                        updateBtn.prop('disabled', false);
                        spinner.addClass('d-none');
                    }
                });
            });

            updateUI();
        });
    </script>
@endpush
