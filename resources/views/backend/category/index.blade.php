@extends('backend.layouts')

@section('backend_contains')


    <div class="content-wrapper">
        <div class="container py-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="bi bi-plus-circle"></i> Add New
                    </button>
                </div>
                <div>
                    <input type="text" id="searchInput" class="form-control" placeholder="Search category...">
                </div>
            </div>

            <!-- Category Table -->
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Thumbnail</th>
                        <th>Status</th>
                        <th>Featured</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="categoryTable">
                    @forelse ($categories as $key => $category)
                        <tr id="row-{{ $category->id }}">
                            <td>{{ $key + 1 }}</td>
                            <td class="name">{{ $category->name }}</td>
                            <td>
                                @if ($category->thumbnail)
                                    <img src="{{ asset('storage/' . $category->thumbnail) }}"
                                        alt="{{ $category->thumbnail_alt_text ?? $category->name }}" class="img-thumbnail"
                                        width="60">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td>{!! $category->status
                                ? '<span class="badge bg-success">Active</span>'
                                : '<span class="badge bg-danger">Inactive</span>' !!}</td>
                            <td>{!! $category->is_featured
                                ? '<span class="badge bg-info">Yes</span>'
                                : '<span class="badge bg-secondary">No</span>' !!}</td>
                            <td>
                                <button class="btn btn-sm btn-primary editBtn" data-id="{{ $category->id }}"
                                    data-name="{{ $category->name }}" data-status="{{ $category->status }}"
                                    data-featured="{{ $category->is_featured }}"
                                    data-meta_title="{{ $category->meta_title }}"
                                    data-meta_keywords="{{ $category->meta_keywords }}"
                                    data-meta_description="{{ $category->meta_description }}"
                                    data-thumbnail_alt_text="{{ $category->thumbnail_alt_text }}" data-bs-toggle="modal"
                                    data-bs-target="#editCategoryModal">
                                    Edit
                                </button>
                                <button class="btn btn-sm btn-danger deleteBtn"
                                    data-id="{{ $category->id }}">Delete</button>
                            </td>
                        </tr>
                          @empty
                        <tr>
                            <td colspan="6">
                                <div class="alert alert-danger text-center">No category Found</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form id="addCategoryForm" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- Name -->
                            <div class="col-md-12 mb-3">
                                <label>Name</label>
                                <input type="text" name="name" id="categoryName" class="form-control" required>
                            </div>

                            <!-- Hidden Slug -->
                            <input type="hidden" name="slug" id="categorySlug">

                            <!-- Thumbnail -->
                            <div class="col-md-6 mb-3">
                                <label>Thumbnail</label>
                                <input type="file" name="thumbnail" class="form-control" accept="image/*"
                                    onchange="previewImage(event)">
                                <img id="preview" class="mt-2 rounded" width="120" style="display:none;">
                            </div>

                            <!-- Thumbnail Alt Text -->
                            <div class="col-md-6 mb-3">
                                <label>Thumbnail Alt Text</label>
                                <input type="text" name="thumbnail_alt_text" class="form-control">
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
                                <select name="is_featured" class="form-select">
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
                        <button type="submit" class="btn btn-primary">Save Category</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Category Modal -->
    <div class="modal fade" id="editCategoryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form id="editCategoryForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="editId">
                <input type="hidden" name="slug" id="editSlug">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label>Name</label>
                                <input type="text" name="name" id="editName" class="form-control" required>
                            </div>

                            <!-- Thumbnail -->
                            <div class="col-md-6 mb-3">
                                <label>Thumbnail</label>
                                <input type="file" name="thumbnail" class="form-control" accept="image/*"
                                    onchange="previewEditImage(event)">
                                <img id="editPreview" class="mt-2 rounded" width="120" style="display:none;">
                            </div>

                            <!-- Thumbnail Alt Text -->
                            <div class="col-md-6 mb-3">
                                <label>Thumbnail Alt Text</label>
                                <input type="text" name="thumbnail_alt_text" id="editAltText" class="form-control">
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
                                <select name="is_featured" id="editFeatured" class="form-select">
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
                        <button type="submit" class="btn btn-primary">Update Category</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('backend_js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // IMAGE PREVIEW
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

        // AUTO SLUG GENERATION FOR ADD
        $('#categoryName').on('keyup', function() {
            let slug = $(this).val().toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            $('#categorySlug').val(slug);
        });

        // LIVE SEARCH
        $('#searchInput').on('keyup', function() {
            let value = $(this).val().toLowerCase();
            $("#categoryTable tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // ADD CATEGORY
        $('#addCategoryForm').submit(function(e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('dashboard.categories.store') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        toastr.success("Category added successfully!");

                        // Hide modal
                        var addModalEl = document.getElementById('addCategoryModal');
                        var addModal = bootstrap.Modal.getInstance(addModalEl) || new bootstrap.Modal(
                            addModalEl);
                        addModal.hide();

                        // Reset form
                        $('#addCategoryForm')[0].reset();
                        $('#preview').hide();

                        // Reload table dynamically or refresh page
                        location.reload();
                    }
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON?.errors;
                    if (errors) {
                        $.each(errors, function(k, v) {
                            toastr.error(v[0]);
                        });
                    } else {
                        toastr.error("Something went wrong!");
                    }
                }
            });
        });

        // OPEN EDIT MODAL
        $(document).on('click', '.editBtn', function() {
            let btn = $(this);
            $('#editId').val(btn.data('id'));
            $('#editName').val(btn.data('name'));
            $('#editSlug').val(btn.data('name').toLowerCase().replace(/[^a-z0-9\s-]/g, '').replace(/\s+/g, '-')
                .replace(/-+/g, '-'));
            $('#editStatus').val(btn.data('status'));
            $('#editFeatured').val(btn.data('featured'));
            $('#editMetaTitle').val(btn.data('meta_title'));
            $('#editMetaKeywords').val(btn.data('meta_keywords'));
            $('#editMetaDescription').val(btn.data('meta_description'));
            $('#editAltText').val(btn.data('thumbnail_alt_text'));

            let imgSrc = btn.closest('tr').find('img').attr('src');
            if (imgSrc) {
                $('#editPreview').attr('src', imgSrc).show();
            } else {
                $('#editPreview').hide();
            }
        });

        // UPDATE CATEGORY
        $('#editCategoryForm').submit(function(e) {
            e.preventDefault();
            let id = $('#editId').val();
            let formData = new FormData(this);
            formData.append('_method', 'PUT');

            $.ajax({
                url: "/dashboard/categories/" + id,
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message || "Category updated successfully!");
                        var editModal = bootstrap.Modal.getInstance(document.getElementById(
                            'editCategoryModal'));
                        if (editModal) editModal.hide();
                        location.reload();
                    }
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON?.errors;
                    if (errors) {
                        $.each(errors, function(k, v) {
                            toastr.error(v[0]);
                        });
                    } else {
                        toastr.error("Something went wrong!");
                    }
                }
            });
        });

        // DELETE CATEGORY WITH SWEET ALERT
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
                        url: "/dashboard/categories/" + id,
                        method: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message ||
                                    "Category deleted successfully!");
                                $('#row-' + id).remove();
                            } else {
                                toastr.error("Failed to delete category!");
                            }
                        },
                        error: function() {
                            toastr.error("Something went wrong!");
                        }
                    });
                }
            });
        });

        // CENTER TABLE CONTENT
        $('#categoryTable tr').find('td').addClass('align-middle text-center');
    </script>
@endpush


@push('backend_css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@endpush
