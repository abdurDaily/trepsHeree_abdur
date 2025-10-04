@extends('backend.layouts')

@push('backend_css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <style>
        #doc-nav .active {
            background-color: #137092 !important;
            color: #fff !important;
            font-weight: 600;
            border-radius: .5rem;
        }

        .profile-card {
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .profile-label {
            font-weight: 500;
            color: #555;
        }

        .form-control {
            border-radius: .5rem;
        }

        .tab-pane h6 {
            margin-bottom: .75rem;
        }

        .nav-pills .nav-link {
            border-radius: .5rem;
            margin-bottom: .5rem;
        }

        .nav-pills .nav-link.active {
            background-color: #137092;
            color: #fff;
        }

        .btn-primary,
        .btn-success {
            border-radius: .5rem;
        }
    </style>
@endpush

@section('backend_contains')
    <x-profile />
@endsection



@push('backend_js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        @if (session('success'))
            toastr.success("{{ session('success') }}", '', {
                positionClass: 'toast-top-right',
                timeOut: 3000
            });
        @endif

        // Profile preview
        const profileInput = document.getElementById('profile_image');
        const profilePreview = document.getElementById('profilePreview');
        profileInput.addEventListener('change', function() {
            const [file] = profileInput.files;
            if (file) {
                profilePreview.src = URL.createObjectURL(file);
            }
        });
    </script>
@endpush
