@extends('backend.layouts')

@section('backend_contains')
    @can('create user')
        <div class="content-wrapper">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header border-bottom bg-white text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Add New User + </h5>
                    <a href="{{ route('dashboard.user.add.show') }}" class="btn btn-primary ">
                        <i class="bi bi-arrow-left"></i> All Users
                    </a>
                </div>

                <div class="card-body mt-4">
                    <form action="{{ route('dashboard.user.add.store') }}" method="post" enctype="multipart/form-data"
                        class="needs-validation" novalidate>
                        @csrf

                        <div class="row g-4">
                            <!-- Profile Image -->
                            <div class="col-lg-4 text-center">
                                <label for="image" class="d-block">
                                    <img id="previewImage" class="img-fluid p-3 shadow-sm border"
                                        style="width: 180px; height: 180px; object-fit: cover; cursor: pointer;"
                                        src="{{ asset('images/upload.webp') }}" alt="Upload Image">
                                </label>
                                <input type="file" name="image" id="image" class="d-none"
                                    onchange="previewFile(event)">
                                <small class="text-muted d-block mt-2">Click to upload profile image</small>
                            </div>

                            <!-- User Information -->
                            <div class="col-lg-8">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label fw-semibold">User Name</label>
                                        <input type="text" name="name" id="name" class="form-control form-control-lg"
                                            placeholder="Enter user name" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label fw-semibold">Email</label>
                                        <input type="email" name="email" id="email" class="form-control form-control-lg"
                                            placeholder="Enter user email" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label fw-semibold">Password</label>
                                        <input type="password" name="password" id="password"
                                            class="form-control form-control-lg" placeholder="Enter password" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="confirm_password" class="form-label fw-semibold">Confirm Password</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation"
                                            class="form-control form-control-lg" placeholder="Confirm password" required>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-person-plus-fill"></i> Add User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @push('backend_js')
            <script>
                function previewFile(event) {
                    const input = event.target;
                    const preview = document.getElementById('previewImage');
                    const file = input.files[0];

                    if (file) {
                        const reader = new FileReader();
                        reader.onload = e => preview.src = e.target.result;
                        reader.readAsDataURL(file);
                    }
                }
            </script>
        @endpush
    @else
        <div class="text-center py-5">
            <iconify-icon icon="mdi:lock" width="64" height="64" class="text-danger"></iconify-icon>
            <h5 class="text-danger mt-3">Access Denied</h5>
            <p class="text-muted">Sorry, you don't have permission to view or assign any permissions!</p>
        </div>
    @endcan
@endsection
