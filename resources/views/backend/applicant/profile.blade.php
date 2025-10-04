@extends('backend.layouts')

@push('backend_css')
<style>
    /* Profile Card Header */
    .profile-header {
        background: linear-gradient(135deg, #1a6d91, #43a8c9);
        color: white;
        padding: 2rem;
        border-radius: 0.5rem 0.5rem 0 0;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    
    .profile-header h2 {
        font-weight: 700;
        color: white;
        margin-bottom: 0.5rem;
    }

    /* Form card */
    .profile-card {
        background: #fff;
        border-radius: 0.5rem;
        padding: 2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-top: -2rem;
    }

    /* Input icon */
    .input-group-text {
        background: #1a6d91;
        color: #fff;
        border: none;
    }

    .profile-card .form-control:focus {
        border-color: #1a6d91;
        box-shadow: 0 0 0 0.2rem rgba(26, 109, 145, 0.25);
    }

    .btn-custom {
        background-color: #1a6d91;
        color: #fff;
    }
    .btn-custom:hover {
        background-color: #155873;
        color: #fff;
    }
</style>
@endpush

@section('backend_contains')
<div class="container mb-5">
    {{-- Profile Header --}}
    <div class="profile-header">
        <h2>Update Profile</h2>
        <p>Keep your information up to date</p>
    </div>

    {{-- Success/Error Messages --}}
    @if(session('success'))
        <div class="alert alert-success mt-4">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger mt-4">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Profile Form --}}
    <div class="profile-card">
        <form action="{{ route('dashboard.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                {{-- Full Name --}}
                <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class='bx bx-user'></i></span>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </div>
                </div>

                {{-- Surname --}}
                <div class="col-md-6">
                    <label class="form-label">Surname</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class='bx bx-id-card'></i></span>
                        <input type="text" name="applicant_surname" value="{{ old('applicant_surname', $user->applicant_surname) }}" class="form-control">
                    </div>
                </div>

                {{-- Email --}}
                <div class="col-md-12">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class='bx bx-envelope'></i></span>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    </div>
                </div>

                {{-- Phone --}}
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class='bx bx-phone'></i></span>
                        <input type="text" name="applicant_phone" value="{{ old('applicant_phone', $user->applicant_phone) }}" class="form-control">
                    </div>
                </div>

                {{-- Alternate Phone --}}
                <div class="col-md-6">
                    <label class="form-label">Alternate Phone</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class='bx bx-phone-call'></i></span>
                        <input type="text" name="applicant_phone_alter" value="{{ old('applicant_phone_alter', $user->applicant_phone_alter) }}" class="form-control">
                    </div>
                </div>

                {{-- Address --}}
                <div class="col-md-12">
                    <label class="form-label">Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class='bx bx-map'></i></span>
                        <textarea name="applicant_address" rows="3" class="form-control">{{ old('applicant_address', $user->applicant_address) }}</textarea>
                    </div>
                </div>

                @role('admin')
                {{-- Remark --}}
                <div class="col-md-12">
                    <label class="form-label">Remark (Admin only)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class='bx bx-comment-detail'></i></span>
                        <textarea name="remark" rows="2" class="form-control">{{ old('remark', $user->remark) }}</textarea>
                    </div>
                </div>
                @endrole
            </div>

            {{-- Buttons --}}
            <div class="mt-4 d-flex justify-content-end gap-2">
                {{-- <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a> --}}
                <button type="submit" class="btn btn-custom">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection
