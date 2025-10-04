@extends('backend.layouts')

@section('backend_contains')
<div class="container pb-5">

    {{-- Page Header --}}
    <div class="mb-4">
        <h3 class="fw-bold text-dark">Edit Tour Images</h3>
        <p class="text-muted">Manage the main and additional images of your tour package in a professional and user-friendly way.</p>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('dashboard.tourimage.update', $image->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Tour Package --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Tour Package</label>
                    <select name="tourpackage_id" class="form-select select2" required>
                        @foreach ($tourpackages as $package)
                            <option value="{{ $package->id }}" {{ $package->id == $image->tourpackage_id ? 'selected' : '' }}>
                                {{ $package->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Parent Image --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Main Image</label>
                    <div class="mb-2">
                        @if($image->image)
                            <img src="{{ asset($image->image) }}" width="200" class="rounded shadow-sm mb-2">
                        @else
                            <p class="text-muted">No main image uploaded yet.</p>
                        @endif
                    </div>
                    <input type="file" name="parent_image" class="filepond-parent" accept="image/*">
                    <small class="text-muted d-block mt-1">Upload a new main image to replace the current one (optional).</small>
                </div>

                {{-- Additional Images --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Existing Additional Images</label>
                    <div class="d-flex flex-wrap gap-2 mt-2" id="additionalImagesWrapper">
                        @forelse($image->additional_images ?? [] as $img)
                            <div class="position-relative image-box">
                                <img src="{{ asset($img) }}" width="150" class="rounded shadow-sm">
                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 deleteAdditionalImageBtn" data-path="{{ $img }}">
                                    <span class="iconify" data-icon="mdi:trash-can-outline" data-width="16" data-height="16"></span>
                                </button>
                            </div>
                        @empty
                            <p class="text-muted">No additional images uploaded yet.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Upload New Additional Images --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Upload Additional Images</label>
                    <input type="file" name="images[]" id="additionalImagesUpload" class="filepond-additional" accept="image/*" multiple>
                    <small class="text-muted d-block mt-1">Upload one or more images to add to current additional images.</small>
                </div>

                {{-- Submit --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update Images</button>
                    <a href="{{ route('dashboard.tourimage.show') }}" class="btn btn-secondary">Back</a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('backend_css')
<link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.filepond--root {
    border-radius: 1rem;
    border: 2px dashed #ffe082;
    background-color: #fffdf5;
    padding: 0.5rem;
}
.filepond--drop-label {
    color: #856404;
    font-weight: 500;
    font-size: 0.95rem;
}
.filepond--panel-root {
    background-color: #fffdf5;
}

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

.image-box {
    display: inline-block;
    position: relative;
}
.image-box img {
    display: block;
    border-radius: 0.25rem;
}
</style>
@endpush

@push('backend_js')
<script src="https://unpkg.com/filepond/dist/filepond.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // FilePond: Parent Image
    FilePond.create(document.querySelector('input.filepond-parent'), {
        allowMultiple: false,
        instantUpload: false,
        storeAsFile: true,
        labelIdle: 'Drag & Drop or <span class="filepond--label-action">Browse Main Image</span>'
    });

    // FilePond: Additional Images
    FilePond.create(document.querySelector('input.filepond-additional'), {
        allowMultiple: true,
        instantUpload: false,
        storeAsFile: true,
        labelIdle: 'Drag & Drop or <span class="filepond--label-action">Browse Additional Images</span>'
    });

    // Select2
    $('.select2').select2({
        placeholder: 'Select a Package',
        allowClear: true
    });

    // Delete additional images via AJAX
    document.querySelectorAll('.deleteAdditionalImageBtn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const imagePath = btn.dataset.path;

            Swal.fire({
                title: 'Are you sure?',
                text: 'This image will be permanently deleted!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then(result => {
                if (result.isConfirmed) {
                    fetch(`{{ route('dashboard.tourimage.delete') }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ path: imagePath })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if(data.success){
                            toastr.success(data.message || 'Image deleted successfully!');
                            btn.closest('.image-box').remove();
                        } else {
                            toastr.error(data.message || 'Something went wrong');
                        }
                    })
                    .catch(err => toastr.error('Something went wrong'));
                }
            });
        });
    });

});
</script>
@endpush
