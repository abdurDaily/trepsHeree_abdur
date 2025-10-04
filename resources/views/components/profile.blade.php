<div class="row gb-4">
    <!-- Left: Profile Form + Avatar -->
    <div class="col-md-12">
        <div class="card profile-card p-4 h-100">
            <h5 class="mb-3">Edit Profile</h5>

            <div class="card mt-4 profile-card p-4">
                <form action="{{ route('dashboard.home.updateProfileAndDocuments') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="row g-4">
                        <!-- Left: Profile fields -->
                        <div class="col-md-8">
                            @php
                                $profileFields = [
                                    'name' => 'Name',
                                    'email' => 'Email',
                                    'applicant_surname' => 'Surname',
                                    'applicant_phone' => 'Primary Phone',
                                    'applicant_phone_alter' => 'Alternate Phone',
                                    'applicant_address' => 'Address',
                                ];
                            @endphp

                            @foreach ($profileFields as $field => $label)
                                <div class="row mb-3">
                                    <div class="col-md-4 profile-label">{{ $label }}:</div>
                                    <div class="col-md-8">
                                        <input type="{{ $field == 'email' ? 'email' : 'text' }}"
                                            name="{{ $field }}" class="form-control"
                                            value="{{ old($field, Auth::user()->$field) }}">
                                    </div>
                                </div>
                            @endforeach


                            <div class="row mb-3">
                                <div class="col-md-4 profile-label">Remark:</div>
                                <div class="col-md-8">
                                    <b class="text-success">{{ Auth::user()->remark ?? 'N/A' }}</b>
                                </div>
                            </div>


                        </div>

                        <!-- Right: Avatar -->
                        <div class="col-md-4 text-center">
                            <div class="position-relative mb-3">
                                <img id="profilePreview" style="width:150px; border-radius:50%;"
                                    src="{{ Auth::user()->profile_image ? asset('storage/' . Auth::user()->profile_image) : 'https://api.dicebear.com/9.x/initials/svg?seed=' . urlencode(Auth::user()->name) }}"
                                    alt="Avatar" class="profile-avatar mb-2">

                                <label for="profile_image" class="btn btn-sm btn-primary position-absolute"
                                    style="bottom:0; left:50%; transform:translateX(-50%)">
                                    Change
                                </label>
                                <input type="file" name="profile_image" id="profile_image" accept="image/*" hidden>
                            </div>

                            <h5 class="fw-bold mt-2">{{ Str::ucfirst(Auth::user()->name) }}</h5>
                            <p class="text-muted mb-1">{{ Auth::user()->email }}</p>
                            <p class="text-muted">{{ Auth::user()->applicant_phone ?? 'No Phone' }}</p>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary px-4">Update Profile & Image</button>
                    </div>
                </form>
            </div>

            <!-- Change Password -->
            <div class="card mt-4 profile-card p-4">
                <h5>Change Password</h5>
                <form action="{{ route('dashboard.home.updatePassword') }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-4 profile-label">Current Password:</div>
                        <div class="col-md-8">
                            <input type="password" name="current_password" class="form-control" required>
                            @error('current_password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 profile-label">New Password:</div>
                        <div class="col-md-8">
                            <input type="password" name="new_password" class="form-control" required>
                            @error('new_password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 profile-label">Confirm New Password:</div>
                        <div class="col-md-8">
                            <input type="password" name="new_password_confirmation" class="form-control" required>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4">Update Password</button>
                    </div>
                </form>
            </div>


        </div>
    </div>
</div>
