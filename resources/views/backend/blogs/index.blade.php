@extends('backend.layouts')

@section('backend_contains')
    <div class="content-wrapper">
        <div class="container py-3 bg-white rounded shadow-sm">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 id="formTitle">Add Blog</h4>
            </div>

            <form id="blogForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" id="blogId">

                {{-- Blog Title --}}
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" id="blogTitle" class="form-control" placeholder="Enter blog title"
                        required>
                </div>

                {{-- Category --}}
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" id="categorySelect" class="form-select" required>
                        <option value="">-- Select Category --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Rich Text Editor --}}
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" id="div_editor1" style="min-width:100%;">{!! old('content', '') !!}</textarea>
                </div>

                {{-- SEO Fields --}}
                <div class="mb-3">
                    <label class="form-label">Meta Title</label>
                    <input type="text" name="meta_title" id="metaTitle" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Meta Keywords</label>
                    <textarea name="meta_keywords" id="metaKeywords" class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Meta Description</label>
                    <textarea name="meta_description" id="metaDescription" class="form-control"></textarea>
                </div>

                {{-- Image Upload with Preview --}}
                <div class="mb-3">
                    <label class="form-label">Featured Image</label>
                    <input type="file" name="image" id="blogImage" class="form-control" accept="image/*,image/webp"
                        style="display:none;">
                    <div class="position-relative mt-2" style="max-width:300px;">
                        <img id="imagePreview" src="{{ asset('images/upload.webp') }}" class="img-fluid rounded"
                            style="cursor:pointer; width:50%;" alt="Click to upload">
                        <button type="button" id="removeImageBtn"
                            class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1"
                            style="display:none;">&times;</button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" id="submitBtn">Save Blog</button>
            </form>
        </div>
    </div>
@endsection

@push('backend_css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/rte_theme_default.css') }}" />
    <style>
        .select2-container--default .select2-selection--single {
            height: 42px;
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #ced4da;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 28px;
        }
    </style>
@endpush

@push('backend_js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.richtexteditor.com/rte.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script type="text/javascript" src="{{ asset('assets/js/rte.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/all_plugins.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('#categorySelect').select2({
                width: '100%'
            });

            // Initialize Rich Text Editor
            const rte = new RichTextEditor("#div_editor1");

            // Image preview
            $('#imagePreview').on('click', function() {
                $('#blogImage').trigger('click');
            });

            $('#blogImage').on('change', function() {
                const file = this.files[0];
                if (file) {
                    const allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif|\.webp)$/i;
                    if (!allowedExtensions.exec(file.name)) {
                        toastr.error('Invalid file type. Allowed: jpg, jpeg, png, gif, webp');
                        $(this).val('');
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#imagePreview').attr('src', e.target.result);
                        $('#removeImageBtn').show();
                    }
                    reader.readAsDataURL(file);
                }
            });

            $('#removeImageBtn').on('click', function() {
                $('#blogImage').val('');
                $('#imagePreview').attr('src', '{{ asset('images/upload.webp') }}');
                $(this).hide();
            });

            // Submit Blog Form via AJAX (Create/Update)
            $('#blogForm').submit(function(e) {
                e.preventDefault();

                let formData = new FormData(this);
                formData.set('content', rte.getHTML());

                let blogId = $('#blogId').val();
                let url = blogId ? "{{ url('dashboard/blogs') }}/" + blogId :
                    "{{ route('dashboard.blogs.store') }}";
                if (blogId) formData.append('_method', 'PUT');

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(res) {
                        if (res.success) {
                            toastr.success('Blog saved successfully!');
                            setTimeout(() => window.location.href = res.redirect_url, 1000);
                        }
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON?.errors;
                        if (errors) {
                            $.each(errors, function(k, v) {
                                toastr.error(v[0]);
                            });
                        } else {
                            toastr.error(xhr.responseJSON?.message || 'Something went wrong');
                        }
                    }
                });
            });

        });
    </script>
@endpush
