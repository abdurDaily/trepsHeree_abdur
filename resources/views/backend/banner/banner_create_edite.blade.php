@extends('backend.layouts')

@section('backend_contains')
    {{-- @can('edit banner')  --}}
        <h1>Banner</h1>

        <form action="{{ route('dashboard.banner.update') }}" method="post" enctype="multipart/form-data" class="row">
            @csrf
            @method('PUT')

            <!--========== Banner start ================= -->
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-8">
                            <div class="row">
                                <!-- title -->
                                <div class="mb-3 col-lg-6">
                                    <label for="title" class="form-label input_required">Banner Title</label>
                                    <input type="text" name="title" id="title"
                                        value="{{ old('title', $banner?->title ?? '') }}" maxlength="255" required
                                        class="form-control" data-event="character-count">
                                    <div class="form-text">Required. Enter a clear and concise section banner title (max 255
                                        characters).</div>
                                    @error('title')
                                        <div class="form-text text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- colortitle -->
                                <div class="mb-3 col-lg-6">
                                    <label for="colortitle" class="form-label input_required">Banner Color Title</label>
                                    <input type="text" name="colortitle" id="colortitle"
                                        value="{{ old('colortitle', $banner?->colortitle ?? '') }}" maxlength="255" required
                                        class="form-control" data-event="character-count">
                                    <div class="form-text">Required. Enter a clear and concise section banner color title (max
                                        255 characters).</div>
                                    @error('colortitle')
                                        <div class="form-text text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- summary -->
                                <div class="col-md-12 mb-3">
                                    <label for="summary" class="form-label">Banner Summary</label>
                                    <textarea name="summary" id="summary" class="form-control" data-event="character-count" maxlength="250"
                                        rows="4">{{ old('summary', $banner?->summary ?? '') }}</textarea>
                                    <div class="form-text">Enter a Banner Summary (max 250 characters).</div>
                                    @error('summary')
                                        <div class="form-text text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Thumbnail upload -->
                        <div class="col-lg-4">
                            <div class="col-lg-12 mb-3">
                                <div class="input_box bg-light p-3 rounded text-center h-100">
                                    <label for="thumbnail" class="form-label d-block text-start">Thumbnail</label>
                                    <label for="thumbnail">
                                        <input type="file" name="thumbnail" id="thumbnail" class="d-none"
                                            onchange="img_upload_preview(event, 'thumbnail_image_preview')">
                                        <button type="button" class="btn btn-primary rounded-pill"
                                            onclick="document.getElementById('thumbnail').click();">
                                            Select Thumbnail
                                        </button>
                                        <div class="mt-3">
                                            <img src="{{ $banner?->thumbnail ? img_name($banner->thumbnail, 'upload') : asset('images/upload.webp') }}"
                                                alt="Thumbnail Preview" class="img_input_preview border rounded"
                                                id="thumbnail_image_preview"
                                                style="max-width: 100%; height: auto; object-fit: contain;">
                                        </div>
                                    </label>
                                    <div class="form-text">Optional. Upload a thumbnail (JPG, JPEG, PNG, or WEBP up to 1MB).
                                    </div>
                                    @error('thumbnail')
                                        <div class="form-text text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- thumbnail Alt Text -->
                            <div class="col-lg-12 mb-3">
                                <div class="input_box">
                                    <label for="thumbnail_alt_text" class="form-label">Thumbnail Alt Text</label>
                                    <input type="text" name="thumbnail_alt_text" id="thumbnail_alt_text"
                                        value="{{ old('thumbnail_alt_text', $banner?->thumbnail_alt_text ?? '') }}"
                                        maxlength="255" class="form-control">
                                    <div class="form-text">Optional. Describe the image for SEO and accessibility.</div>
                                    @error('thumbnail_alt_text')
                                        <div class="form-text text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--========== Banner end =================-->

            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">Meta Info</h2>
                    <hr>
                    <div class="row">
                        <!-- Meta Title -->
                        <div class="col-lg-6 mb-3">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" name="meta_title" id="meta_title"
                                value="{{ old('meta_title', $banner?->meta_title ?? '') }}" class="form-control"
                                maxlength="255">
                            <div class="form-text">Optional. SEO-friendly title.</div>
                            @error('meta_title')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Meta Keywords -->
                        <div class="col-lg-6 mb-3">
                            <label for="meta_keywords" class="form-label">Meta Keywords</label>
                            <input type="text" name="meta_keywords" id="meta_keywords"
                                value="{{ old('meta_keywords', $banner?->meta_keywords ?? '') }}" class="form-control"
                                maxlength="255">
                            <div class="form-text">Optional. Comma-separated keywords.</div>
                            @error('meta_keywords')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Meta Description -->
                        <div class="col-12 mb-3">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <textarea name="meta_description" id="meta_description" class="form-control">{{ old('meta_description', $banner?->meta_description ?? '') }}</textarea>
                            <div class="form-text">Optional. SEO description for search engines.</div>
                            @error('meta_description')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="d-flex gap-3">
                        <button type="submit" class="btn btn-primary px-5">Save</button>
                    </div>
                </div>
            </div>
        </form>
    {{-- @else
        <p class="text-danger text-center">sorry you don't have any right to acess the page</p>
    @endcan --}}
@endsection

@push('backend_js')
    <script>
        // Improved Image Upload Preview
        function img_upload_preview(event, preview_field) {
            let preview = document.getElementById(preview_field);
            let file = event.target.files[0];
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.onload = () => URL.revokeObjectURL(preview.src); // free memory
            }
        }
    </script>
@endpush
