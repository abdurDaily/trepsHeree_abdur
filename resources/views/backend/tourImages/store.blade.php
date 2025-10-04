@extends('backend.layouts')

@section('backend_contains')

<div class="container py-5">

    {{-- Page Header --}}
    <div class="mb-4">
        <h3 class="fw-bold text-dark">Upload Tour Package Images</h3>
        <p class="text-muted">Select a tour package, upload a main image, and optionally multiple additional images in a single step.</p>
    </div>

    {{-- Upload Form --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">
            <form id="imageUploadForm" method="POST" enctype="multipart/form-data" action="{{ route('dashboard.tourimage.store') }}">
                @csrf

                {{-- Tour Package Dropdown --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold text-dark">Select Tour Package</label>
                    <select name="tourpackage_id" id="tourpackage_id" class="form-select select2" required>
                        <option value="" selected disabled>-- Select a Package --</option>
                        @foreach($tourpackages as $package)
                            <option value="{{ $package->id }}">{{ $package->title }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block mt-1">Choose the tour package this image belongs to.</small>
                </div>

                {{-- Parent Image --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold text-dark">Main Image</label>
                    <input type="file" name="parent_image" id="parent_image" class="filepond" required>
                    <small class="text-muted d-block mt-1">Only one main image can be uploaded.</small>
                </div>

                {{-- Additional Images --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold text-dark">Additional Images</label>
                    <input type="file" name="additional_images[]" id="additional_images" class="filepond" multiple>
                    <small class="text-muted d-block mt-1">You can upload multiple additional images.</small>
                </div>

                {{-- Submit Button --}}
                <div>
                    <button type="submit" class="btn btn-warning fw-semibold rounded-3 shadow-sm">Upload Images</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('backend_css')
    {{-- FilePond CSS --}}
    <link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
    {{-- Select2 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        .filepond--root {
            border-radius:1rem;
            border:2px dashed #ffe082;
            background-color:#fffdf5;
            padding:0.5rem;
        }
        .filepond--drop-label {
            color:#856404;
            font-weight:500;
            font-size:0.95rem;
        }
        .filepond--panel-root {
            background-color:#fffdf5;
        }

        .card:hover { transform:translateY(-3px); transition:0.3s ease; }
        .btn-warning:hover { background-color:#ffca28; color:#212529; }

        .select2-container--default .select2-selection--single {
            height: 48px;
            padding: 0 0.75rem;
            border-radius: 0.5rem;
            border: 1px solid #dee2e6;
            background-color: #fff;
            box-shadow: 0 .125rem .25rem rgba(0,0,0,.075);
            display: flex;
            align-items: center;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: normal;
            color: #212529;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 48px;
            top: 0;
        }
        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default .select2-selection--single:focus,
        .select2-container--default .select2-selection--single:focus-within {
            border-color: #dee2e6;
            box-shadow: none;
            outline: none;
        }
    </style>
@endpush

@push('backend_js')
    {{-- FilePond JS --}}
    <script src="https://unpkg.com/filepond/dist/filepond.js"></script>
    {{-- Select2 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Parent Image (single)
            FilePond.create(document.querySelector('input[name="parent_image"]'), {
                allowMultiple: false,
                instantUpload: false,
                storeAsFile: true,
                labelIdle: 'Drag & Drop your main image or <span class="filepond--label-action">Browse</span>'
            });

            // Additional Images (multiple)
            FilePond.create(document.querySelector('input[name="additional_images[]"]'), {
                allowMultiple: true,
                instantUpload: false,
                storeAsFile: true,
                labelIdle: 'Drag & Drop additional images or <span class="filepond--label-action">Browse</span>'
            });

            // Initialize Select2
            $('.select2').select2({
                placeholder: '-- Select a Package --',
                allowClear: true
            });
        });
    </script>
@endpush
