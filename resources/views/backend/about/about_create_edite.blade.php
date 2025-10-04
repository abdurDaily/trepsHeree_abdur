@extends('backend.layouts')

@section('backend_contains')
    <div class="container pb-4">
        <h1>About Us</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('dashboard.about.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- About Info -->
            <div class="card mb-3 p-3">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="mb-3">
                            <label for="title" class="form-label">About Title</label>
                            <input type="text" name="title" id="title" class="form-control"
                                value="{{ old('title', $about->title ?? '') }}" maxlength="255">
                        </div>

                        <div class="mb-3">
                            <label for="colortitle" class="form-label">Color Title</label>
                            <input type="text" name="colortitle" id="colortitle" class="form-control"
                                value="{{ old('colortitle', $about->colortitle ?? '') }}" maxlength="255">
                        </div>

                        <div class="mb-3">
                            <label for="thumbnail_alt_text" class="form-label">Thumbnail Alt Text</label>
                            <input type="text" name="thumbnail_alt_text" id="thumbnail_alt_text" class="form-control"
                                value="{{ old('thumbnail_alt_text', $about->thumbnail_alt_text ?? '') }}" maxlength="255">
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="mb-3 text-center">
                            <img src="{{ isset($about) ? img_name($about->thumbnail, 'upload') : img_name(null, 'upload') }}"
                                id="thumbnail_preview" class="img-fluid mb-2" style="cursor:pointer; max-height:250px;">
                            <input type="file" name="thumbnail" id="thumbnail" class="d-none"
                                onchange="previewImage(event, 'thumbnail_preview')">
                            <button type="button" class="btn btn-primary btn-sm"
                                onclick="document.getElementById('thumbnail').click();">Select Thumbnail</button>
                            <div class="form-text">Optional. JPG, JPEG, PNG, WEBP max 1MB.</div>
                        </div>


                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">About Us</label>
                    <textarea name="summary" id="div_editor1">{{ old('summary', $about->summary ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mission</label>
                    <textarea name="mission" id="div_editor2">{{ old('mission', $about->mission ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Vision</label>
                    <textarea name="vision" id="div_editor3">{{ old('vision', $about->vision ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Values</label>
                    <textarea name="values" id="div_editor4">{{ old('values', $about->values ?? '') }}</textarea>
                </div>
            </div>

            <!-- SEO Info -->
            <div class="card mb-3 p-3">
                <h5>SEO Meta Info</h5>
                <div class="row">
                    <div class="col-lg-6 mb-3">
                        <label for="meta_title" class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" id="meta_title" class="form-control"
                            value="{{ old('meta_title', $about->meta_title ?? '') }}" maxlength="255">
                    </div>
                    <div class="col-lg-6 mb-3">
                        <label for="meta_keywords" class="form-label">Meta Keywords</label>
                        <input type="text" name="meta_keywords" id="meta_keywords" class="form-control"
                            value="{{ old('meta_keywords', $about->meta_keywords ?? '') }}" maxlength="255">
                    </div>
                    <div class="col-12 mb-3">
                        <label for="meta_description" class="form-label">Meta Description</label>
                        <textarea name="meta_description" id="meta_description" class="form-control">{{ old('meta_description', $about->meta_description ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary px-5">Save</button>
        </form>
    </div>
@endsection

@push('backend_css')
    <link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/css/rte_theme_default.css') }}" />
@endpush
@push('backend_js')
    <script type="text/javascript" src="{{ asset('assets/js/rte.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/all_plugins.js') }}"></script>


    <script>
        // Initialize Rich Text Editor
        const rte = new RichTextEditor("#div_editor1");
        const rte2 = new RichTextEditor("#div_editor2");
        const rte3 = new RichTextEditor("#div_editor3");
        const rte4 = new RichTextEditor("#div_editor4");

        // Image preview function
        function previewImage(event, previewId) {
            let preview = document.getElementById(previewId);
            preview.src = URL.createObjectURL(event.target.files[0]);
        }
    </script>
@endpush
