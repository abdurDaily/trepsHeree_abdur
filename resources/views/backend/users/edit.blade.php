@extends('backend.layouts')

@section('backend_contains')
    <div class="content-wrapper">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">✏️ Edit User</h5>
                <a href="{{ route('dashboard.user.add.show') }}" class="btn btn-primary">
                    <i class="bi bi-arrow-left"></i> Back to Users
                </a>
            </div>

            <div class="card-body mt-4">
                <form action="{{ route('dashboard.user.add.update', $user->id) }}" method="post"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">
                        <!-- Profile Image -->
                        <div class="col-lg-4 text-center">
                            <label for="image" class="d-block">
                                <img id="previewImage" class="img-fluid p-3 shadow-sm border "
                                    style="width: 180px; height: 180px; object-fit: cover; cursor: pointer;"
                                    src="{{ $user->profile_image ? asset($user->profile_image) : asset('images/upload.webp') }}"
                                    alt="Profile Image">
                            </label>
                            <input type="file" name="image" id="image" class="d-none"
                                onchange="previewFile(event)">
                            <small class="text-muted d-block mt-2">Click to change profile image</small>
                        </div>

                        <!-- User Info -->
                        <div class="col-lg-8">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label fw-semibold">User Name</label>
                                    <input type="text" name="name" id="name" class="form-control form-control-lg"
                                        value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email" id="email" class="form-control form-control-lg"
                                        value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Old Password -->
                                <div class="col-md-6 mb-3">
                                    <label for="old_password" class="form-label fw-semibold">Old Password</label>
                                    <input type="password" name="old_password" id="old_password"
                                        class="form-control form-control-lg" placeholder="Enter old password">
                                    @error('old_password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- New Password -->
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label fw-semibold">New Password (leave blank if not changing)</label>
                                    <input type="password" name="password" id="password"
                                        class="form-control form-control-lg" placeholder="Enter new password">
                                    @error('password')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div class="col-md-6 mb-3">
                                    <label for="password_confirmation" class="form-label fw-semibold">Confirm New Password</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="form-control form-control-lg" placeholder="Confirm new password">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary btn-lg px-4">
                            <i class="bi bi-check-circle"></i> Update User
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
@endsection
