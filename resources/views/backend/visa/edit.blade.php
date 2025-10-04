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

    <form action="{{ route('dashboard.visa.update', $visa->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row gx-4">

            {{-- Left Column --}}
            <div class="col-lg-8 col-12">

                {{-- Basic Info --}}
                <div class="card mb-3 shadow-sm">
                    <div class="card-header d-flex justify-content-between">
                        <h5 class="mb-0">Visa Information</h5>
                        <a href="{{ route('dashboard.visa.list') }}" class="btn btn-primary">Show All</a>
                    </div>
                    <div class="card-body">

                        {{-- Country --}}
                        <div class="mb-3">
                            <label for="country_id" class="form-label">Country</label>
                            <select name="country_id" id="country_id" class="form-select select2" required>
                                <option value="">-- Select Country --</option>
                                @foreach ($countries as $country)
                                <option value="{{ $country->id }}" {{ old('country_id', $visa->country_id) == $country->id ? 'selected' : '' }}>
                                    {{ $country->country_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Title & Slug --}}
                        <div class="mb-3">
                            <label class="form-label">Visa Title</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $visa->title) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Slug (SEO URL)</label>
                            <input type="text" name="slug" class="form-control" value="{{ old('slug', $visa->slug) }}" required>
                        </div>

                        {{-- Visa Types --}}
                        <div class="mb-3">
                            <label class="form-label">Visa Type</label>
                            <div id="visa-type-wrapper">
                                @php $visa_types = old('visa_type', $visa->visa_type ?? ['']); @endphp
                                @foreach ($visa_types as $type)
                                <div class="input-group mb-2">
                                    <input type="text" name="visa_type[]" class="form-control" value="{{ $type }}">
                                    <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" class="btn btn-primary btn-sm" id="add-visa-type"><i class="bi bi-plus-circle"></i> Add Type</button>
                        </div>

                        {{-- Validity, Stay Duration, Processing Time --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-4 col-12">
                                <label class="form-label">Validity</label>
                                <input type="text" name="validity" class="form-control" value="{{ old('validity', $visa->validity) }}">
                            </div>
                            <div class="col-md-4 col-12">
                                <label class="form-label">Stay Duration</label>
                                <input type="text" name="stay_duration" class="form-control" value="{{ old('stay_duration', $visa->stay_duration) }}">
                            </div>
                            <div class="col-md-4 col-12">
                                <label class="form-label">Processing Time</label>
                                <input type="text" name="processing_time" class="form-control" value="{{ old('processing_time', $visa->processing_time) }}">
                            </div>
                        </div>

                        {{-- Fees --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-4 col-12">
                                <label class="form-label">Fee</label>
                                <input type="number" step="0.01" name="fee" class="form-control" value="{{ old('fee', $visa->fee) }}">
                            </div>
                            <div class="col-md-4 col-12">
                                <label class="form-label">Service Charge</label>
                                <input type="number" step="0.01" name="service_charge" class="form-control" value="{{ old('service_charge', $visa->service_charge) }}">
                            </div>
                            <div class="col-md-4 col-12">
                                <label class="form-label">Total Cost</label>
                                <input type="number" step="0.01" name="total_cost" class="form-control" value="{{ old('total_cost', $visa->total_cost) }}">
                            </div>
                        </div>

                        {{-- Dynamic Sections --}}
                        @php
                        $sections = [
                            ['title'=>'Procedure', 'id'=>'procedure-wrapper', 'items'=>old('procedure', $visa->procedure ?? ['']), 'placeholder'=>'Step'],
                            ['title'=>'Eligibility', 'id'=>'eligibility-wrapper', 'items'=>old('eligibility', $visa->eligibility ?? ['']), 'placeholder'=>'Ex: Must have passport'],
                            ['title'=>'Document Checklist', 'id'=>'document-wrapper', 'items'=>old('document_checklist', $visa->document_checklist ?? ['']), 'placeholder'=>'Ex: Passport copy'],
                            ['title'=>'Processing Steps', 'id'=>'processing-wrapper', 'items'=>old('processing_steps', $visa->processing_steps ?? ['']), 'placeholder'=>'Step'],
                            ['title'=>'FAQs', 'id'=>'faqs-wrapper', 'items'=>old('faqs', $visa->faqs ?? []), 'placeholder'=>'Ex: How long is the visa valid?']
                        ];
                        @endphp

                        @foreach ($sections as $section)
                        <div class="card mb-3 shadow-sm">
                            <div class="card-header"><h5 class="mb-0">{{ $section['title'] }}</h5></div>
                            <div class="card-body">
                                <div id="{{ $section['id'] }}">
                                    @foreach ($section['items'] as $item)
                                        @if($section['title'] === 'FAQs')
                                            @php
                                                $question = $item['question'] ?? '';
                                                $answer = $item['answer'] ?? '';
                                            @endphp
                                            <div class="input-group mb-2">
                                                <input type="text" name="faq_question[]" class="form-control mb-1" placeholder="Question" value="{{ $question }}">
                                                <input type="text" name="faq_answer[]" class="form-control" placeholder="Answer" value="{{ $answer }}">
                                                <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>
                                            </div>
                                        @else
                                            <div class="input-group mb-2">
                                                <input type="text" name="{{ $section['id'] }}[]" class="form-control" placeholder="{{ $section['placeholder'] }}" value="{{ $item }}">
                                                <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-primary btn-sm" id="add-{{ $section['id'] }}"><i class="bi bi-plus-circle"></i> Add</button>
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>

            </div>

            {{-- Right Column --}}
            <div class="col-lg-4 col-12">
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Extra Details</h5>

                        <div class="mb-2">
                            <label>Embassy Fee Included</label>
                            <select name="embassy_fee_included" class="form-select">
                                <option value="">-- Select --</option>
                                <option value="Yes" {{ old('embassy_fee_included',$visa->embassy_fee_included)=='Yes'?'selected':'' }}>Yes</option>
                                <option value="No" {{ old('embassy_fee_included',$visa->embassy_fee_included)=='No'?'selected':'' }}>No</option>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label>Extension Available</label>
                            <select name="extension_available" class="form-select">
                                <option value="">-- Select --</option>
                                <option value="Yes" {{ old('extension_available',$visa->extension_available)=='Yes'?'selected':'' }}>Yes</option>
                                <option value="No" {{ old('extension_available',$visa->extension_available)=='No'?'selected':'' }}>No</option>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label>Support Contact</label>
                            <input type="text" name="support_contact" class="form-control" value="{{ old('support_contact',$visa->support_contact) }}">
                        </div>

                        {{-- <div class="mb-2">
                            <label>Apply Link</label>
                            <input type="url" name="apply_link" class="form-control" value="{{ old('apply_link',$visa->apply_link) }}">
                        </div> --}}

                        <div class="form-check form-switch mt-2">
                            <input type="checkbox" class="form-check-input" name="status" {{ old('status',$visa->status)?'checked':'' }}>
                            <label class="form-check-label">Active</label>
                        </div>
                        {{-- <div class="form-check form-switch mt-2">
                            <input type="checkbox" class="form-check-input" name="featured" {{ old('featured',$visa->featured)?'checked':'' }}>
                            <label class="form-check-label">Featured</label>
                        </div> --}}
                    </div>
                    
                </div>

                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">SEO</h5>
                        <div class="mb-2">
                            <label>Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title',$visa->meta_title) }}">
                        </div>
                        <div class="mb-2">
                            <label>Meta Keywords</label>
                            <textarea name="meta_keywords" class="form-control" rows="2">{{ old('meta_keywords',$visa->meta_keywords) }}</textarea>
                        </div>
                        <div class="mb-2">
                            <label>Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="3">{{ old('meta_description',$visa->meta_description) }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Update Visa</button>
                </div>
            </div>

            {{-- Rich Text Fields --}}
            <div class="col-12">
                @foreach (['requirements','overview','benefits','notes'] as $field)
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">{{ ucfirst($field) }}</h5>
                        <textarea name="{{ $field }}" id="{{ $field }}_editor" class="form-control" rows="6">{{ old($field, $visa->$field) }}</textarea>
                    </div>
                </div>
                @endforeach
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Update Visa</button>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection

@push('backend_css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
<link rel="stylesheet" href="{{ asset('assets/css/rte_theme_default.css') }}" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@push('backend_js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script type="text/javascript" src="{{ asset('assets/js/rte.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // Initialize Select2
    $('.select2').select2({ placeholder: "-- Select Country --", allowClear: true, width: '100%' });

    // Initialize Rich Text Editors
    const requirementsEditor = new RichTextEditor("#requirements_editor");
    const overviewEditor = new RichTextEditor("#overview_editor");
    const benefitsEditor = new RichTextEditor("#benefits_editor");
    const notesEditor = new RichTextEditor("#notes_editor");

    // Generic function to add new input fields (keeping style)
    function addField(wrapperId, name, placeholder, isFAQ=false){
        const wrapper = document.getElementById(wrapperId);
        const div = document.createElement('div');

        if(isFAQ){
            div.className = 'input-group mb-2';
            div.innerHTML = `
                <input type="text" name="faq_question[]" class="form-control mb-1" placeholder="Question">
                <input type="text" name="faq_answer[]" class="form-control" placeholder="Answer">
                <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>
            `;
        } else {
            div.className = 'input-group mb-2';
            const count = wrapper.querySelectorAll('input').length + 1;
            div.innerHTML = `
                <input type="text" name="${name}[]" class="form-control" placeholder="${placeholder} ${count}">
                <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>
            `;
        }

        wrapper.appendChild(div);
    }

    // Map buttons to wrappers
    const addButtons = [
        {btn:'add-visa-type', wrapper:'visa-type-wrapper', name:'visa_type', placeholder:'Ex: Tourist'},
        {btn:'add-procedure-wrapper', wrapper:'procedure-wrapper', name:'procedure', placeholder:'Step'},
        {btn:'add-processing-wrapper', wrapper:'processing-wrapper', name:'processing_steps', placeholder:'Step'},
        {btn:'add-eligibility-wrapper', wrapper:'eligibility-wrapper', name:'eligibility', placeholder:'Ex: Must have passport'},
        {btn:'add-document-wrapper', wrapper:'document-wrapper', name:'document_checklist', placeholder:'Ex: Passport copy'},
        {btn:'add-faqs-wrapper', wrapper:'faqs-wrapper', isFAQ:true}
    ];

    addButtons.forEach(item => {
        const btn = document.getElementById(item.btn);
        if(btn){
            btn.addEventListener('click', () => {
                addField(item.wrapper, item.name || '', item.placeholder || '', !!item.isFAQ);
            });
        }
    });

    // Remove dynamic fields
    document.addEventListener('click', function(e){
        if(e.target.closest('.remove-field')){
            const inputGroup = e.target.closest('.input-group');
            if(inputGroup) inputGroup.remove();
        }
    });

    // Sync Rich Text Editors before form submit
    const form = document.querySelector('form');
    form.addEventListener('submit', function(){
        document.querySelector('textarea[name="requirements"]').value = requirementsEditor.getHTMLCode();
        document.querySelector('textarea[name="overview"]').value = overviewEditor.getHTMLCode();
        document.querySelector('textarea[name="benefits"]').value = benefitsEditor.getHTMLCode();
        document.querySelector('textarea[name="notes"]').value = notesEditor.getHTMLCode();
    });

});
</script>
@endpush
