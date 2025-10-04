@extends('backend.layouts')

@section('backend_contains')
<div class="container pb-5">
    <div class="mb-4">
        <h3 class="fw-bold text-dark">All Tour Images</h3>
        <p class="text-muted">
            Manage main and additional images of your tour packages. Deleting the main image will reload the page to reflect changes automatically.
        </p>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle text-center table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Package Name</th>
                            <th>Images</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($packages as $package)
                        <tr data-package-id="{{ $package->id }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($package->title, 25) }}</td>
                            <td>
                                <div class="tour-image-wrapper">
                                    @forelse($package->images as $img)
                                        @php
                                            $allImages = collect([$img->image]);
                                            if($img->additional_images){
                                                $allImages = $allImages->merge($img->additional_images);
                                            }
                                        @endphp
                                        @foreach($allImages as $imagePath)
                                            <div class="position-relative d-inline-block image-box">
                                                <img src="{{ asset($imagePath) }}" 
                                                     alt="{{ $img->alt ?? 'Tour Image' }}"
                                                     class="tour-image-preview"
                                                     data-bs-toggle="modal" data-bs-target="#imageModal"
                                                     data-image="{{ asset($imagePath) }}"
                                                     data-alt="{{ $img->alt ?? 'Tour Image' }}">

                                                      @role(['manager', 'admin', 'editor'])
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 deleteImageBtn" 
                                                        data-path="{{ $imagePath }}"
                                                        data-package-id="{{ $package->id }}">
                                                    <span class="iconify" data-icon="mdi:trash-can-outline" data-width="16" data-height="16"></span>
                                                </button>
                                                @endrole
                                            </div>
                                        @endforeach
                                    @empty
                                        <span class="text-muted">No images</span>
                                    @endforelse
                                </div>
                            </td>
                            <td>{{ $package->created_at->format('d M, Y') }}</td>
                           
                           
                            <td class="action-column">

                                 @role(['editor', 'admin'])

                                @if($package->images->isNotEmpty())
                                    <a href="{{ route('dashboard.tourimage.edit', $package->images->first()->id) }}" 
                                       class="btn btn-sm btn-warning editBtn">
                                        <span class="iconify" data-icon="mdi:pencil" data-width="18" data-height="18"></span> Edit
                                    </a>
                                @else
                                    <span class="text-muted no-image-text">No image</span>
                                @endif

                                @endrole
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No images uploaded yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3 d-flex justify-content-end">
                {{ $packages->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

{{-- Image Preview Modal --}}
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalTitle">Image Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="imageModalPreview" src="" class="img-fluid rounded" alt="Tour Image">
            </div>
        </div>
    </div>
</div>
@endsection

@push('backend_css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<style>
.tour-image-wrapper {
    max-width: 400px;
    overflow-x: auto;
    white-space: nowrap;
    padding-bottom: 5px;
}
.tour-image-wrapper img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    display: inline-block;
    margin-right: 8px;
    border-radius: 0.25rem;
    cursor: pointer;
}
.position-relative {
    display: inline-block;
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
<script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    @if(session('success'))
        toastr.success(@json(session('success')));
    @endif

    // Image preview
    document.querySelectorAll('.tour-image-preview').forEach(img => {
        img.addEventListener('click', function() {
            document.getElementById('imageModalPreview').src = this.dataset.image;
            document.getElementById('imageModalPreview').alt = this.dataset.alt;
            document.getElementById('imageModalTitle').textContent = this.dataset.alt;
        });
    });

    // Delete image via AJAX
    document.querySelectorAll('.deleteImageBtn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const imagePath = btn.dataset.path;

            Swal.fire({
                title: 'Are you sure?',
                text: "This image will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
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
                            if(data.deleted_parent){
                                // reload page if parent image deleted
                                location.reload();
                            } else {
                                btn.closest('.image-box').remove();
                            }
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
