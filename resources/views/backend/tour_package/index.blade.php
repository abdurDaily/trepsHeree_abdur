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

        <form action="{{ route('dashboard.tour_package.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row  gx-4">

                {{-- Main Column --}}
                <div class="col-md-8">

                    {{-- Package Information --}}
                    <div class="card mb-3 shadow-sm bg-white">
                        <div class="card-body">
                            <h5 class="mb-3">Package Information</h5>

                            <div class="mb-3">
                                <label for="duration_id" class="form-label">Duration</label>
                                <select name="duration_id" id="duration_id"
                                    class="form-control @error('duration_id') is-invalid @enderror" required>
                                    <option value="">-- Select Duration --</option>
                                    @foreach ($durations as $duration)
                                        <option value="{{ $duration->id }}"
                                            {{ old('duration_id') == $duration->id ? 'selected' : '' }}>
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
                                <input type="text" name="title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}"
                                    required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="regular_price" class="form-label">Regular Price</label>
                                    <input type="number" step="0.01" name="regular_price" id="regular_price"
                                        class="form-control" value="{{ old('regular_price') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="sale_price" class="form-label">Sale Price</label>
                                    <input type="number" step="0.01" name="sale_price" id="sale_price"
                                        class="form-control" value="{{ old('sale_price') }}">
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
                                    @if (old('inclusions'))
                                        @foreach (old('inclusions') as $inc)
                                            <div class="input-group mb-2">
                                                <input type="text" name="inclusions[]" class="form-control"
                                                    value="{{ $inc }}">
                                                <button type="button" class="btn btn-danger remove-field">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="input-group mb-2">
                                            <input type="text" name="inclusions[]" class="form-control"
                                                placeholder="Ex: Meal Plan">
                                        </div>
                                    @endif
                                </div>
                                <button type="button" class="btn btn-primary btn-sm" id="add-inclusion">
                                    <i class="bi bi-plus-circle"></i> Add Inclusion
                                </button>
                            </div>

                            {{-- Exclusions --}}
                            <div class="mb-3">
                                <label class="form-label">Exclusions</label>
                                <div id="exclusion-wrapper">
                                    @if (old('exclusions'))
                                        @foreach (old('exclusions') as $exc)
                                            <div class="input-group mb-2">
                                                <input type="text" name="exclusions[]" class="form-control"
                                                    value="{{ $exc }}">
                                                <button type="button" class="btn btn-danger remove-field">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="input-group mb-2">
                                            <input type="text" name="exclusions[]" class="form-control"
                                                placeholder="Ex: Entry Ticket">
                                        </div>
                                    @endif
                                </div>
                                <button type="button" class="btn btn-primary btn-sm" id="add-exclusion">
                                    <i class="bi bi-plus-circle"></i> Add Exclusion
                                </button>
                            </div>

                            {{-- Daily Schedule --}}
                            <div class="mb-3">
                                <label class="form-label">Daily Schedule</label>
                                <div id="daily-schedule-wrapper">
                                    @if (old('daily_schedule'))
                                        @foreach (old('daily_schedule') as $i => $day)
                                            <div class="input-group mb-2">
                                                <span class="input-group-text">Day {{ $i + 1 }}</span>
                                                <input type="text" name="daily_schedule[]" class="form-control"
                                                    value="{{ $day }}">
                                                <button type="button" class="btn btn-danger remove-field">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="input-group mb-2">
                                            <span class="input-group-text">Day 1</span>
                                            <input type="text" name="daily_schedule[]" class="form-control"
                                                placeholder="Ex: City Tour & Dinner">
                                        </div>
                                    @endif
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
                            <img id="featured_preview"
                                src="{{ old('featured_img_path') ? asset(old('featured_img_path')) : asset('images/upload.webp') }}"
                                class="img-fluid"
                                style="cursor:pointer; max-height:250px; border:1px solid #ddd; border-radius:6px;"
                                alt="Click to upload">
                            <input type="file" id="featured_img_input" name="featured_img_path" accept="image/*"
                                style="display:none;">
                            <button type="button" id="remove_featured_img"
                                class="btn btn-danger position-absolute top-0 end-0 mt-2 me-2" style="display:none;">
                                <i class="bi bi-x-lg"></i>
                            </button>
                            @error('featured_img_path')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                            <input type="text" name="featured_img_alt" class="form-control mt-2"
                                placeholder="Image Alt Text" value="{{ old('featured_img_alt') }}">
                        </div>
                    </div>

                    {{-- Additional Images --}}
                    <div class="card mb-3 shadow-sm bg-white">
                        <div class="card-body">
                            <h5 class="mb-3">Additional Images</h5>
                            <input type="file" name="additional_images[]" id="additional_images" class="filepond"
                                multiple>
                            @if (old('additional_images'))
                                <div class="flex flex-wrap gap-2 mt-2">
                                    @foreach (old('additional_images') as $add)
                                        <img src="{{ asset($add) }}" class="w-20 h-20 object-cover rounded"
                                            alt="Additional Image">
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Location --}}
                    <div class="card mb-3 shadow-sm bg-white">
                        <div class="card-body">
                            <h5 class="mb-3">Location</h5>
                            <input type="text" name="location" id="location" class="form-control"
                                placeholder="Ex: Bali, Indonesia" value="{{ old('location') }}">
                        </div>
                    </div>

                    {{-- Extra Options --}}
                    <div class="card mb-3 shadow-sm bg-white">
                        <div class="card-body">
                            <h5 class="mb-3">Extra Options</h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured"
                                    {{ old('is_featured') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_featured">Featured?</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Save
                            Package</button>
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
                                <input type="text" name="meta_title" id="meta_title" class="form-control"
                                    value="{{ old('meta_title') }}">
                            </div>
                            <div class="mb-3">
                                <label for="meta_keywords" class="form-label">Meta Keywords</label>
                                <textarea name="meta_keywords" id="meta_keywords" rows="2" class="form-control">{{ old('meta_keywords') }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="meta_description" class="form-label">Meta Description</label>
                                <textarea name="meta_description" id="meta_description" rows="3" class="form-control">{{ old('meta_description') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Package Details --}}
                    <div class="card mb-3 shadow-sm bg-white">
                        <div class="card-body">
                            <h5 class="mb-3">Details</h5>
                            <div class="mb-3">
                                <label for="package_overview" class="form-label">Package Overview</label>
                                <textarea name="package_overview" id="package_overview" class="form-control" rows="2">{{ old('package_overview') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Package Description</label>
                                <textarea name="package_description" id="div_editor1" style="min-width:100%;">{!! old('package_description') !!}</textarea>
                                <input type="hidden" id="package_description" value="{{ old('package_description') }}">
                                @error('package_description')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Save
                                    Package</button>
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
@endpush

@push('backend_js')
    <script src="https://unpkg.com/filepond/dist/filepond.js"></script>
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script type="text/javascript" src="{{ asset('assets/js/rte.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/all_plugins.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Featured Image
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

            // FilePond for additional images
            FilePond.create(document.querySelector('input[name="additional_images[]"]'), {
                allowMultiple: true,
                storeAsFile: true,
                labelIdle: 'Drag & Drop additional images or <span class="filepond--label-action">Browse</span>'
            });

            // Dynamic Inclusions / Exclusions
            const inclusionWrapper = document.getElementById('inclusion-wrapper');
            const exclusionWrapper = document.getElementById('exclusion-wrapper');

            document.getElementById('add-inclusion').addEventListener('click', () => {
                const div = document.createElement('div');
                div.className = 'input-group mb-2';
                div.innerHTML =
                `<input type="text" name="inclusions[]" class="form-control" placeholder="Ex: Meal Plan">
                         <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>`;
                inclusionWrapper.appendChild(div);
            });

            document.getElementById('add-exclusion').addEventListener('click', () => {
                const div = document.createElement('div');
                div.className = 'input-group mb-2';
                div.innerHTML =
                `<input type="text" name="exclusions[]" class="form-control" placeholder="Ex: Entry Ticket">
                         <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>`;
                exclusionWrapper.appendChild(div);
            });

            // Remove fields
            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-field')) {
                    e.target.closest('.input-group').remove();
                    updateDayLabels();
                }
            });

            // Daily Schedule
            const dailyWrapper = document.getElementById('daily-schedule-wrapper');
            const addScheduleBtn = document.getElementById('add-daily-schedule');

            function updateDayLabels() {
                dailyWrapper.querySelectorAll('.input-group').forEach((group, index) => {
                    const span = group.querySelector('.input-group-text');
                    if (span) span.textContent = `Day ${index + 1}`;
                });
            }

            addScheduleBtn.addEventListener('click', () => {
                const div = document.createElement('div');
                div.className = 'input-group mb-2';
                div.innerHTML =
                `<span class="input-group-text">Day ${dailyWrapper.children.length + 1}</span>
                         <input type="text" name="daily_schedule[]" class="form-control" placeholder="Ex: Activity details">
                         <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>`;
                dailyWrapper.appendChild(div);
                updateDayLabels();
            });

            // Initialize RichTextEditor
            var editor1 = new RichTextEditor("#div_editor1");

            // Sync editor content to hidden input on form submit
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                document.getElementById('package_description').value = editor1.getHTMLCode();
            });

        });
    </script>
@endpush
