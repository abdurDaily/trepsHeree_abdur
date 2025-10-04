@extends('backend.layouts')

@section('backend_contains')
<div class="content-wrapper">
    <div class="container py-4 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCountryModal">
                    <i class="bi bi-plus-circle"></i> Add New
                </button>
            </div>
            <div>
                <input type="text" id="searchInput" class="form-control" placeholder="Search country...">
            </div>
        </div>

        <!-- Countries Table -->
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Country Name</th>
                    <th>Image</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="countryTable">
                @forelse ($countries as $key => $country)
                <tr id="row-{{ $country->id }}">
                    <td>{{ $key + 1 }}</td>
                    <td class="name">{{ $country->country_name }}</td>
                    <td>
                        @if ($country->image)
                        <img src="{{ asset('storage/' . $country->image) }}" 
                             alt="{{ $country->img_alt_text ?? $country->country_name }}" 
                             class="img-thumbnail" width="60">
                        @else
                        <span class="text-muted">No Image</span>
                        @endif
                    </td>
                    <td>{!! $country->status
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>' !!}</td>
                    <td>{!! $country->feature
                        ? '<span class="badge bg-info">Yes</span>'
                        : '<span class="badge bg-secondary">No</span>' !!}</td>
                    <td>
                        <button class="btn btn-sm btn-primary editBtn"
                            data-id="{{ $country->id }}"
                            data-name="{{ $country->country_name }}"
                            data-status="{{ $country->status }}"
                            data-featured="{{ $country->feature }}"
                            data-meta_title="{{ $country->meta_title }}"
                            data-meta_keywords="{{ $country->meta_keywords }}"
                            data-meta_description="{{ $country->meta_description }}"
                            data-img_alt_text="{{ $country->img_alt_text }}"
                            data-bs-toggle="modal" data-bs-target="#editCountryModal">
                            Edit
                        </button>
                        <button class="btn btn-sm btn-danger deleteBtn"
                            data-id="{{ $country->id }}">Delete</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="alert alert-danger text-center">No Country Found</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Country Modal -->
<div class="modal fade" id="addCountryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="addCountryForm" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Country</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Country Name -->
                        <div class="col-md-12 mb-3">
                            <label>Country Name</label>
                            <input type="text" name="country_name" class="form-control" required>
                        </div>

                        <!-- Image -->
                        <div class="col-md-6 mb-3">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                            <img id="preview" class="mt-2 rounded" width="120" style="display:none;">
                        </div>

                        <!-- Image Alt Text -->
                        <div class="col-md-6 mb-3">
                            <label>Image Alt Text</label>
                            <input type="text" name="img_alt_text" class="form-control">
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <!-- Featured -->
                        <div class="col-md-6 mb-3">
                            <label>Featured</label>
                            <select name="feature" class="form-select">
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        <!-- Meta Title -->
                        <div class="col-md-12 mb-3">
                            <label>Meta Title</label>
                            <input type="text" name="meta_title" class="form-control">
                        </div>

                        <!-- Meta Keywords -->
                        <div class="col-md-12 mb-3">
                            <label>Meta Keywords</label>
                            <textarea name="meta_keywords" class="form-control"></textarea>
                        </div>

                        <!-- Meta Description -->
                        <div class="col-md-12 mb-3">
                            <label>Meta Description</label>
                            <textarea name="meta_description" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save Country</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Country Modal -->
<div class="modal fade" id="editCountryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="editCountryForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" id="editId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Country</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <!-- Country Name -->
                        <div class="col-md-12 mb-3">
                            <label>Country Name</label>
                            <input type="text" name="country_name" id="editName" class="form-control" required>
                        </div>

                        <!-- Image -->
                        <div class="col-md-6 mb-3">
                            <label>Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*" onchange="previewEditImage(event)">
                            <img id="editPreview" class="mt-2 rounded" width="120" style="display:none;">
                        </div>

                        <!-- Image Alt Text -->
                        <div class="col-md-6 mb-3">
                            <label>Image Alt Text</label>
                            <input type="text" name="img_alt_text" id="editAltText" class="form-control">
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" id="editStatus" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <!-- Featured -->
                        <div class="col-md-6 mb-3">
                            <label>Featured</label>
                            <select name="feature" id="editFeature" class="form-select">
                                <option value="0">No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>

                        <!-- Meta Title -->
                        <div class="col-md-12 mb-3">
                            <label>Meta Title</label>
                            <input type="text" name="meta_title" id="editMetaTitle" class="form-control">
                        </div>

                        <!-- Meta Keywords -->
                        <div class="col-md-12 mb-3">
                            <label>Meta Keywords</label>
                            <textarea name="meta_keywords" id="editMetaKeywords" class="form-control"></textarea>
                        </div>

                        <!-- Meta Description -->
                        <div class="col-md-12 mb-3">
                            <label>Meta Description</label>
                            <textarea name="meta_description" id="editMetaDescription" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update Country</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('backend_css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@endpush

@push('backend_js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Image Preview
    function previewImage(event) {
        let reader = new FileReader();
        reader.onload = function() {
            $('#preview').attr('src', reader.result).show();
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    function previewEditImage(event) {
        let reader = new FileReader();
        reader.onload = function() {
            $('#editPreview').attr('src', reader.result).show();
        };
        reader.readAsDataURL(event.target.files[0]);
    }

    // LIVE SEARCH
    $('#searchInput').on('keyup', function() {
        let value = $(this).val().toLowerCase();
        $("#countryTable tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    // ADD COUNTRY
    $('#addCountryForm').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('dashboard.countries.store') }}",
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    toastr.success("Country added successfully!");
                    var addModal = bootstrap.Modal.getInstance(document.getElementById('addCountryModal'));
                    if (addModal) addModal.hide();
                    $('#addCountryForm')[0].reset();
                    $('#preview').hide();
                    location.reload();
                }
            },
            error: function(xhr) {
                console.log(xhr.responseJSON);
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    $.each(errors, function(k, v) {
                        toastr.error(v[0]);
                    });
                } else {
                    toastr.error(xhr.responseJSON?.message || "Something went wrong!");
                }
            }
        });
    });

    // OPEN EDIT MODAL
    $(document).on('click', '.editBtn', function() {
        let btn = $(this);
        $('#editId').val(btn.data('id'));
        $('#editName').val(btn.data('name'));
        $('#editStatus').val(btn.data('status'));
        $('#editFeature').val(btn.data('featured'));
        $('#editMetaTitle').val(btn.data('meta_title'));
        $('#editMetaKeywords').val(btn.data('meta_keywords'));
        $('#editMetaDescription').val(btn.data('meta_description'));
        $('#editAltText').val(btn.data('img_alt_text'));

        let imgSrc = btn.closest('tr').find('img').attr('src');
        if (imgSrc) {
            $('#editPreview').attr('src', imgSrc).show();
        } else {
            $('#editPreview').hide();
        }
    });

    // UPDATE COUNTRY
    $('#editCountryForm').submit(function(e) {
        e.preventDefault();
        let id = $('#editId').val();
        let formData = new FormData(this);
        formData.append('_method', 'PUT');

        $.ajax({
            url: "/dashboard/countries/" + id,
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message || "Country updated successfully!");
                    var editModal = bootstrap.Modal.getInstance(document.getElementById('editCountryModal'));
                    if (editModal) editModal.hide();
                    location.reload();
                }
            },
            error: function(xhr) {
                console.log(xhr.responseJSON);
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    $.each(errors, function(k, v) {
                        toastr.error(v[0]);
                    });
                } else {
                    toastr.error(xhr.responseJSON?.message || "Something went wrong!");
                }
            }
        });
    });

    // DELETE COUNTRY
    $(document).on('click', '.deleteBtn', function() {
        let id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/dashboard/countries/" + id,
                    method: "DELETE",
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message || "Country deleted successfully!");
                            $('#row-' + id).remove();
                        } else {
                            toastr.error("Failed to delete country!");
                        }
                    },
                    error: function() {
                        toastr.error("Something went wrong!");
                    }
                });
            }
        });
    });

    // Center table cells
    $('#countryTable tr').find('td').addClass('align-middle text-center');
</script>
@endpush
