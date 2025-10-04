@extends('backend.layouts')

@section('backend_contains')
<div class="container pb-4">

    {{-- Toastr Success --}}
    @if (session('success'))
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                if (window.toastr) {
                    toastr.success(@json(session('success')));
                } else {
                    console.log('Success:', @json(session('success')));
                }
            });
        </script>
    @endif

    <form action="{{ route('dashboard.tour_package.update', $package->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row  gx-4">

            @php
                $inclusions = old('inclusions', json_decode($package->inclusions, true) ?? ['']);
                $exclusions = old('exclusions', json_decode($package->exclusions, true) ?? ['']);
                $daily_schedule = old('daily_schedule', json_decode($package->daily_schedule, true) ?? ['']);
                $additionalImages = json_decode($package->additional_images, true) ?? [];
            @endphp

            {{-- Main Column --}}
            <div class="col-md-8">

                {{-- Package Information --}}
                <div class="card mb-3 shadow-sm bg-white">
                    <div class="card-body">
                        <h5 class="mb-3">Package Information</h5>

                        <div class="mb-3">
                            <label for="duration_id" class="form-label">Duration</label>
                            <select name="duration_id" id="duration_id" class="form-control @error('duration_id') is-invalid @enderror" required>
                                <option value="">-- Select Duration --</option>
                                @foreach ($durations as $duration)
                                    <option value="{{ $duration->id }}" {{ old('duration_id', $package->duration_id) == $duration->id ? 'selected' : '' }}>
                                        {{ $duration->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('duration_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label">Package Title</label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $package->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="regular_price" class="form-label">Regular Price</label>
                                <input type="number" step="0.01" name="regular_price" id="regular_price" class="form-control" value="{{ old('regular_price', $package->regular_price) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="sale_price" class="form-label">Sale Price</label>
                                <input type="number" step="0.01" name="sale_price" id="sale_price" class="form-control" value="{{ old('sale_price', $package->sale_price) }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Inclusions / Exclusions / Daily Schedule --}}
                <div class="card mb-3 shadow-sm bg-white">
                    <div class="card-body">
                        <h5 class="mb-3">Inclusions, Exclusions & Daily Schedule</h5>

                        {{-- Inclusions --}}
                        <div class="mb-3">
                            <label class="form-label">Inclusions</label>
                            <div id="inclusion-wrapper">
                                @foreach ($inclusions as $inc)
                                    <div class="input-group mb-2">
                                        <input type="text" name="inclusions[]" class="form-control" value="{{ $inc }}" placeholder="Ex: Meal Plan">
                                        <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-primary btn-sm" id="add-inclusion">
                                <i class="bi bi-plus-circle"></i> Add Inclusion
                            </button>
                        </div>

                        {{-- Exclusions --}}
                        <div class="mb-3">
                            <label class="form-label">Exclusions</label>
                            <div id="exclusion-wrapper">
                                @foreach ($exclusions as $exc)
                                    <div class="input-group mb-2">
                                        <input type="text" name="exclusions[]" class="form-control" value="{{ $exc }}" placeholder="Ex: Entry Ticket">
                                        <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-primary btn-sm" id="add-exclusion">
                                <i class="bi bi-plus-circle"></i> Add Exclusion
                            </button>
                        </div>

                        {{-- Daily Schedule --}}
                        <div class="mb-3">
                            <label class="form-label">Daily Schedule</label>
                            <div id="daily-schedule-wrapper">
                                @foreach ($daily_schedule as $i => $day)
                                    <div class="input-group mb-2 schedule-item">
                                        <span class="input-group-text">Day {{ $i + 1 }}</span>
                                        <input type="text" name="daily_schedule[]" class="form-control" value="{{ $day }}">
                                        <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-primary btn-sm" id="add-daily-schedule">
                                <i class="bi bi-plus-circle"></i> Add Day
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Sidebar Column --}}
            <div class="col-md-4">

                {{-- Featured Image --}}
                <div class="card shadow-sm mb-3 bg-white">
                    <div class="card-body position-relative text-center">
                        <h5 class="mb-3 text-start">Featured Image</h5>
                        <img id="featured_preview" src="{{ $package->featured_img_path ? asset($package->featured_img_path) : asset('images/upload.webp') }}" class="img-fluid" style="cursor:pointer; max-height:250px; border:1px solid #ddd; border-radius:6px;" alt="Click to upload">
                        <input type="file" id="featured_img_input" name="featured_img_path" accept="image/*" style="display:none;">
                        <button type="button" id="remove_featured_img" class="btn btn-danger position-absolute top-0 end-0 mt-2 me-2" style="{{ $package->featured_img_path ? '' : 'display:none;' }}">
                            <i class="bi bi-x-lg"></i>
                        </button>
                        <input type="text" name="featured_img_alt" class="form-control mt-2" placeholder="Image Alt Text" value="{{ old('featured_img_alt', $package->featured_img_alt) }}">
                    </div>
                </div>

                {{-- Additional Images --}}
                <div class="card shadow-sm mb-3 bg-white">
                    <div class="card-body">
                        <h5 class="mb-3">Additional Images</h5>
                        <input type="file" name="additional_images[]" id="additional_images" class="filepond" multiple>

                        <div class="tour-image-wrapper mt-2" id="existing-images">
                            @if ($additionalImages)
                                @foreach ($additionalImages as $img)
                                    <div class="position-relative d-inline-block image-box" data-path="{{ $img }}">
                                        <img src="{{ asset($img) }}" class="tour-image-preview">
                                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 deleteExistingImageBtn"><i class="bi bi-x-lg"></i></button>
                                    </div>
                                @endforeach
                            @else
                                <span class="text-muted">No additional images uploaded.</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Location --}}
                <div class="card mb-3 shadow-sm bg-white">
                    <div class="card-body">
                        <h5 class="mb-3">Location</h5>
                        <input type="text" name="location" class="form-control" placeholder="Ex: Bali, Indonesia" value="{{ old('location', $package->location) }}">
                    </div>
                </div>

                {{-- Extra Options --}}
                <div class="card mb-3 shadow-sm bg-white">
                    <div class="card-body">
                        <h5 class="mb-3">Extra Options</h5>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" {{ old('is_featured', $package->is_featured) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">Featured?</label>
                        </div>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Update Package</button>
                </div>

            </div>

            {{-- Details Column --}}
            <div class="col-md-8">

                {{-- SEO --}}
                <div class="card mb-3 shadow-sm bg-white">
                    <div class="card-body">
                        <h5 class="mb-3">SEO</h5>
                        <div class="mb-3">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" name="meta_title" id="meta_title" class="form-control" value="{{ old('meta_title', $package->meta_title) }}">
                        </div>
                        <div class="mb-3">
                            <label for="meta_keywords" class="form-label">Meta Keywords</label>
                            <textarea name="meta_keywords" id="meta_keywords" rows="2" class="form-control">{{ old('meta_keywords', $package->meta_keywords) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <textarea name="meta_description" id="meta_description" rows="3" class="form-control">{{ old('meta_description', $package->meta_description) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Package Details --}}
                <div class="card mb-3 shadow-sm bg-white">
                    <div class="card-body">
                        <h5 class="mb-3">Details</h5>
                        <div class="mb-3">
                            <label for="package_overview" class="form-label">Package Overview</label>
                            <textarea name="package_overview" id="package_overview" class="form-control" rows="2">{{ old('package_overview', $package->package_overview) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Package Description</label>
                            <textarea name="package_description" id="div_editor1" style="min-width:100%;">{!! old('package_description', $package->package_description) !!}</textarea>
                            <input type="hidden" id="package_description" value="{{ old('package_description', $package->package_description) }}">
                            @error('package_description')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Update Package</button>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </form>
</div>
@endsection

@push('backend_css')
<link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
<link rel="stylesheet" href="{{ asset('assets/css/rte_theme_default.css') }}" />
<style>
    .tour-image-wrapper { max-width: 100%; overflow-x: auto; white-space: nowrap; padding-bottom: 5px; }
    .tour-image-wrapper img { width: 80px; height: 80px; object-fit: cover; display: inline-block; margin-right: 8px; border-radius: 0.25rem; cursor: pointer; }
    .position-relative { display: inline-block; }
    .image-box { display: inline-block; position: relative; }
</style>
@endpush

@push('backend_js')
<script src="https://unpkg.com/filepond/dist/filepond.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript" src="{{ asset('assets/js/rte.js') }}"></script>
<script type="text/javascript" src="{{ asset('assets/js/all_plugins.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // FilePond init
    FilePond.create(document.querySelector('input[name="additional_images[]"]'), {
        allowMultiple: true,
        storeAsFile: true
    });

    // Featured Image Preview
    const featuredPreview = document.getElementById('featured_preview');
    const featuredInput = document.getElementById('featured_img_input');
    const removeBtn = document.getElementById('remove_featured_img');
    featuredPreview.addEventListener('click', () => featuredInput.click());
    featuredInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                featuredPreview.src = e.target.result;
                removeBtn.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
    removeBtn.addEventListener('click', () => {
        featuredPreview.src = "{{ asset('images/upload.webp') }}";
        featuredInput.value = '';
        removeBtn.style.display = 'none';
    });

    // Dynamic inclusions/exclusions/schedule
    function setupAddRemove(wrapperId, addBtnId, placeholder, type='text') {
        const wrapper = document.getElementById(wrapperId);
        document.getElementById(addBtnId).addEventListener('click', () => {
            const div = document.createElement('div');
            div.className = 'input-group mb-2';
            div.innerHTML = `<input type="${type}" name="${wrapperId.replace('-wrapper','')}[]" class="form-control" placeholder="${placeholder}">
            <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>`;
            wrapper.appendChild(div);
        });
    }
    setupAddRemove('inclusion-wrapper','add-inclusion','Ex: Meal Plan');
    setupAddRemove('exclusion-wrapper','add-exclusion','Ex: Entry Ticket');

    const dailyWrapper = document.getElementById('daily-schedule-wrapper');
    document.getElementById('add-daily-schedule').addEventListener('click', () => {
        const div = document.createElement('div');
        div.className = 'input-group mb-2 schedule-item';
        div.innerHTML = `<span class="input-group-text">Day ${dailyWrapper.children.length+1}</span>
        <input type="text" name="daily_schedule[]" class="form-control" placeholder="Ex: Activity details">
        <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>`;
        dailyWrapper.appendChild(div);
    });

    document.addEventListener('click', function(e) {
        if(e.target.closest('.remove-field')){
            e.target.closest('.input-group').remove();
            dailyWrapper.querySelectorAll('.schedule-item').forEach((group,index)=>{
                group.querySelector('.input-group-text').textContent = `Day ${index+1}`;
            });
        }
    });

    // RichTextEditor
    var editor1 = new RichTextEditor("#div_editor1");
    document.querySelector('form').addEventListener('submit', function() {
        document.getElementById('package_description').value = editor1.getHTMLCode();
    });

    // Delete existing additional images
    document.querySelectorAll('.deleteExistingImageBtn').forEach(btn => {
        btn.addEventListener('click', function(){
            const imageBox = this.closest('.image-box');
            const imagePath = imageBox.dataset.path;
            Swal.fire({
                title:'Are you sure?',
                text:'This image will be permanently deleted!',
                icon:'warning',
                showCancelButton:true,
                confirmButtonColor:'#3085d6',
                cancelButtonColor:'#d33',
                confirmButtonText:'Yes, delete it!'
            }).then(result=>{
                if(result.isConfirmed){
                    fetch(`{{ route('dashboard.tour_package.additional_image.delete') }}`,{
                        method:'POST',
                        headers:{
                            'Content-Type':'application/json',
                            'X-CSRF-TOKEN':'{{ csrf_token() }}'
                        },
                        body:JSON.stringify({ path:imagePath, package_id:{{ $package->id }} })
                    })
                    .then(res=>res.json())
                    .then(data=>{
                        if(data.success){
                            toastr.success(data.message||'Image deleted successfully!');
                            imageBox.remove();
                        } else {
                            toastr.error(data.message||'Something went wrong');
                        }
                    })
                    .catch(err=>toastr.error('Something went wrong'));
                }
            });
        });
    });

});
</script>
@endpush
