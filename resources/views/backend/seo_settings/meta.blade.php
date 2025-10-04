@extends('backend.layouts')

@section('backend_contains')
<div class="container pb-4">
    
    <form action="{{ route('dashboard.footer.seo.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="page_slug" value="{{ $pageSlug ?? '' }}">

        {{-- META TAGS --}}
        <div class="card mb-4 shadow-sm border-0 rounded-4">
            <div class="card-header bg-light fw-bold">Meta Tags</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Meta Author</label>
                    <input type="text" name="meta_author" value="{{ old('meta_author', $seo->meta_author ?? '') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $seo->meta_title ?? '') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Meta Description</label>
                    <textarea name="meta_description" class="form-control">{{ old('meta_description', $seo->meta_description ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Meta Keywords</label>
                    <textarea name="meta_keywords" class="form-control">{{ old('meta_keywords', $seo->meta_keywords ?? '') }}</textarea>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Update Meta Tags</button>
                </div>
            </div>
        </div>

        {{-- OPEN GRAPH --}}
        <div class="card mb-4 shadow-sm border-0 rounded-4">
            <div class="card-header bg-light fw-bold">Open Graph (OG)</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">OG Title</label>
                    <input type="text" name="og_title" value="{{ old('og_title', $seo->og_title ?? '') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">OG Site Name</label>
                    <input type="text" name="og_site_name" value="{{ old('og_site_name', $seo->og_site_name ?? '') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">OG Description</label>
                    <textarea name="og_description" class="form-control">{{ old('og_description', $seo->og_description ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">OG URL</label>
                    <input type="url" name="og_url" value="{{ old('og_url', $seo->og_url ?? '') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">OG Type</label>
                    <input type="text" name="og_type" value="{{ old('og_type', $seo->og_type ?? 'website') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">OG Image</label>
                    <input type="file" name="og_image" id="og_image_input" class="d-none" accept="image/*">
                    <div class="position-relative mt-2" style="width:200px; cursor:pointer;" onclick="document.getElementById('og_image_input').click()">
                        <img id="og_image_preview" 
                             src="{{ !empty($seo->og_image_path) && file_exists(public_path($seo->og_image_path)) ? asset($seo->og_image_path) : asset('images/upload.webp') }}" 
                             class="img-thumbnail w-100">
                        <span class="position-absolute top-0 end-0 p-1 bg-danger rounded-circle" id="og_image_remove">
                            <iconify-icon icon="mdi:close" width="20" height="20" style="color:white;"></iconify-icon>
                        </span>
                    </div>
                </div>
                <div class="text-end mt-2">
                    <button type="submit" class="btn btn-primary">Update Open Graph</button>
                </div>
            </div>
        </div>

        {{-- TWITTER CARD --}}
        <div class="card mb-4 shadow-sm border-0 rounded-4">
            <div class="card-header bg-light fw-bold">Twitter Card</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Twitter Card</label>
                    <input type="text" name="twitter_card" value="{{ old('twitter_card', $seo->twitter_card ?? 'summary_large_image') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Twitter Title</label>
                    <input type="text" name="twitter_title" value="{{ old('twitter_title', $seo->twitter_title ?? '') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Twitter Description</label>
                    <textarea name="twitter_description" class="form-control">{{ old('twitter_description', $seo->twitter_description ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Twitter Image</label>
                    <input type="file" name="twitter_image" id="twitter_image_input" class="d-none" accept="image/*">
                    <div class="position-relative mt-2" style="width:200px; cursor:pointer;" onclick="document.getElementById('twitter_image_input').click()">
                        <img id="twitter_image_preview" 
                             src="{{ !empty($seo->twitter_image_path) && file_exists(public_path($seo->twitter_image_path)) ? asset($seo->twitter_image_path) : asset('images/upload.webp') }}" 
                             class="img-thumbnail w-100">
                        <span class="position-absolute top-0 end-0 p-1 bg-danger rounded-circle" id="twitter_image_remove">
                            <iconify-icon icon="mdi:close" width="20" height="20" style="color:white;"></iconify-icon>
                        </span>
                    </div>
                </div>
                <div class="text-end mt-2">
                    <button type="submit" class="btn btn-primary">Update Twitter Card</button>
                </div>
            </div>
        </div>

        {{-- OTHER SETTINGS --}}
        <div class="card mb-4 shadow-sm border-0 rounded-4">
            <div class="card-header bg-light fw-bold">Other Settings</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Canonical URL</label>
                    <input type="url" name="canonical_url" value="{{ old('canonical_url', $seo->canonical_url ?? '') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Robots Directives</label>
                    <input type="text" name="robots_directives" value="{{ old('robots_directives', $seo->robots_directives ?? 'index, follow') }}" class="form-control">
                </div>
                <div class="text-end mt-2">
                    <button type="submit" class="btn btn-primary">Update Other Settings</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('backend_css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>
@endpush

@push('backend_js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    // OG Image Preview
    const ogInput = document.getElementById('og_image_input');
    const ogPreview = document.getElementById('og_image_preview');
    const ogRemove = document.getElementById('og_image_remove');

    ogInput?.addEventListener('change', e => {
        if(e.target.files && e.target.files[0]){
            const reader = new FileReader();
            reader.onload = ev => ogPreview.src = ev.target.result;
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    ogRemove?.addEventListener('click', e => {
        e.stopPropagation();
        ogPreview.src = "{{ asset('images/upload.webp') }}";
        ogInput.value = null;
    });

    // Twitter Image Preview
    const twInput = document.getElementById('twitter_image_input');
    const twPreview = document.getElementById('twitter_image_preview');
    const twRemove = document.getElementById('twitter_image_remove');

    twInput?.addEventListener('change', e => {
        if(e.target.files && e.target.files[0]){
            const reader = new FileReader();
            reader.onload = ev => twPreview.src = ev.target.result;
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    twRemove?.addEventListener('click', e => {
        e.stopPropagation();
        twPreview.src = "{{ asset('images/upload.webp') }}";
        twInput.value = null;
    });

    // Toastr Notifications
    @if(session('success'))
        toastr.options = { "closeButton": true, "progressBar": true, "positionClass": "toast-top-right", "timeOut": "3000" };
        toastr.success("{{ session('success') }}");
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            toastr.options = { "closeButton": true, "progressBar": true, "positionClass": "toast-top-right", "timeOut": "5000" };
            toastr.error("{{ $error }}");
        @endforeach
    @endif
</script>
@endpush
