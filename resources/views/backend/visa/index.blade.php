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

    <form action="{{ route('dashboard.visa.store') }}" method="POST">
        @csrf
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
                        <div class="mb-3">
                            <label for="country_id" class="form-label">Country</label>
                            <select name="country_id" id="country_id" class="form-select select2" required>
                                <option value="">-- Select Country --</option>
                                @foreach ($countries as $country)
                                <option value="{{ $country->id }}" {{ old('country_id')==$country->id ? 'selected' : '' }}>
                                    {{ $country->country_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label">Visa Title</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug (SEO URL)</label>
                            <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug') }}" required>
                        </div>

                        {{-- Visa Type --}}
                        <div class="mb-3">
                            <label class="form-label">Visa Type</label>
                            <div id="visa-type-wrapper">
                                @foreach (old('visa_type', []) as $type)
                                <div class="input-group mb-2">
                                    <input type="text" name="visa_type[]" class="form-control" value="{{ $type }}">
                                    <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>
                                </div>
                                @endforeach
                                @if(count(old('visa_type', [])) === 0)
                                <div class="input-group mb-2">
                                    <input type="text" name="visa_type[]" class="form-control" placeholder="Ex: Tourist">
                                </div>
                                @endif
                            </div>
                            <button type="button" class="btn btn-primary btn-sm" id="add-visa-type"><i class="bi bi-plus-circle"></i> Add Type</button>
                        </div>

                        {{-- Validity, Stay Duration, Processing Time --}}
                        <div class="row g-3">
                            <div class="col-md-4 col-12">
                                <label class="form-label">Validity</label>
                                <input type="text" name="validity" class="form-control" value="{{ old('validity') }}" placeholder="Ex: 90 days">
                            </div>
                            <div class="col-md-4 col-12">
                                <label class="form-label">Stay Duration</label>
                                <input type="text" name="stay_duration" class="form-control" value="{{ old('stay_duration') }}" placeholder="Ex: 30 days">
                            </div>
                            <div class="col-md-4 col-12">
                                <label class="form-label">Processing Time</label>
                                <input type="text" name="processing_time" class="form-control" value="{{ old('processing_time') }}" placeholder="Ex: 7-10 working days">
                            </div>
                        </div>

                        {{-- Fees --}}
                        <div class="row g-3 mt-3">
                            <div class="col-md-4 col-12">
                                <label class="form-label">Visa Fee</label>
                                <input type="number" step="0.01" name="fee" class="form-control" value="{{ old('fee') }}">
                            </div>
                            <div class="col-md-4 col-12">
                                <label class="form-label">Service Charge</label>
                                <input type="number" step="0.01" name="service_charge" class="form-control" value="{{ old('service_charge') }}">
                            </div>
                            <div class="col-md-4 col-12">
                                <label class="form-label">Total Cost</label>
                                <input type="number" step="0.01" name="total_cost" class="form-control" value="{{ old('total_cost') }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Procedure --}}
                <div class="card mb-3 shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Procedure</h5>
                    </div>
                    <div class="card-body">
                        <div id="procedure-wrapper">
                            @foreach(old('procedure', []) as $index => $proc)
                            <div class="input-group mb-2">
                                <input type="text" name="procedure[]" class="form-control" placeholder="Step {{ $index+1 }}" value="{{ $proc }}">
                                <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>
                            </div>
                            @endforeach
                            @if(count(old('procedure', [])) === 0)
                            <div class="input-group mb-2">
                                <input type="text" name="procedure[]" class="form-control" placeholder="Step 1">
                            </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-primary btn-sm" id="add-procedure"><i class="bi bi-plus-circle"></i> Add Step</button>
                    </div>
                </div>

                {{-- Eligibility --}}
                <div class="card mb-3 shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Eligibility</h5>
                    </div>
                    <div class="card-body">
                        <div id="eligibility-wrapper">
                            @foreach(old('eligibility', []) as $el)
                            <div class="input-group mb-2">
                                <input type="text" name="eligibility[]" class="form-control" value="{{ $el }}">
                                <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>
                            </div>
                            @endforeach
                            @if(count(old('eligibility', [])) === 0)
                            <div class="input-group mb-2">
                                <input type="text" name="eligibility[]" class="form-control" placeholder="Ex: Must have passport">
                            </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-primary btn-sm" id="add-eligibility"><i class="bi bi-plus-circle"></i> Add Item</button>
                    </div>
                </div>

                {{-- Document Checklist --}}
                <div class="card mb-3 shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Document Checklist</h5>
                    </div>
                    <div class="card-body">
                        <div id="document-wrapper">
                            @foreach(old('document_checklist', []) as $doc)
                            <div class="input-group mb-2">
                                <input type="text" name="document_checklist[]" class="form-control" value="{{ $doc }}">
                                <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>
                            </div>
                            @endforeach
                            @if(count(old('document_checklist', [])) === 0)
                            <div class="input-group mb-2">
                                <input type="text" name="document_checklist[]" class="form-control" placeholder="Ex: Passport copy">
                            </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-primary btn-sm" id="add-document"><i class="bi bi-plus-circle"></i> Add Document</button>
                    </div>
                </div>

                {{-- Processing Steps --}}
                <div class="card mb-3 shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Processing Steps</h5>
                    </div>
                    <div class="card-body">
                        <div id="processing-wrapper">
                            @foreach(old('processing_steps', []) as $index => $step)
                            <div class="input-group mb-2">
                                <input type="text" name="processing_steps[]" class="form-control" placeholder="Step {{ $index+1 }}" value="{{ $step }}">
                                <button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>
                            </div>
                            @endforeach
                            @if(count(old('processing_steps', [])) === 0)
                            <div class="input-group mb-2">
                                <input type="text" name="processing_steps[]" class="form-control" placeholder="Step 1">
                            </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-primary btn-sm" id="add-processing-step"><i class="bi bi-plus-circle"></i> Add Step</button>
                    </div>
                </div>

                {{-- FAQs --}}
                <div class="card mb-3 shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">FAQs</h5>
                    </div>
                    <div class="card-body">
                        <div id="faqs-wrapper">
                            @php
                                $faqQuestions = old('faq_question', []);
                                $faqAnswers = old('faq_answer', []);
                            @endphp

                            @if(count($faqQuestions) > 0)
                                @foreach($faqQuestions as $i => $q)
                                <div class="row g-2 mb-2 faq-item">
                                    <div class="col-md-5">
                                        <input type="text" name="faq_question[]" class="form-control" value="{{ $q }}">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" name="faq_answer[]" class="form-control" value="{{ $faqAnswers[$i] ?? '' }}">
                                    </div>
                                    <div class="col-md-2 d-flex">
                                        <button type="button" class="btn btn-danger remove-field ms-2"><i class="bi bi-x-lg"></i></button>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="row g-2 mb-2 faq-item">
                                    <div class="col-md-5">
                                        <input type="text" name="faq_question[]" class="form-control" placeholder="Question">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" name="faq_answer[]" class="form-control" placeholder="Answer">
                                    </div>
                                    <div class="col-md-2 d-flex">
                                        <button type="button" class="btn btn-danger remove-field ms-2"><i class="bi bi-x-lg"></i></button>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-primary btn-sm" id="add-faq"><i class="bi bi-plus-circle"></i> Add FAQ</button>
                    </div>
                </div>

            </div> <!-- End Left Column -->

            {{-- Right Column --}}
            <div class="col-lg-4 col-12">

                {{-- Extra Details --}}
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Extra Details</h5>
                        <div class="mb-2">
                            <label class="form-label">Embassy Fee Included</label>
                            <select name="embassy_fee_included" class="form-select">
                                <option value="">-- Select --</option>
                                <option value="Yes" {{ old('embassy_fee_included')=='Yes' ? 'selected' : '' }}>Yes</option>
                                <option value="No" {{ old('embassy_fee_included')=='No' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Extension Available</label>
                            <select name="extension_available" class="form-select">
                                <option value="">-- Select --</option>
                                <option value="Yes" {{ old('extension_available')=='Yes' ? 'selected' : '' }}>Yes</option>
                                <option value="No" {{ old('extension_available')=='No' ? 'selected' : '' }}>No</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Support Contact</label>
                            <input type="text" name="support_contact" class="form-control" value="{{ old('support_contact') }}">
                        </div>
                        {{-- <div class="mb-2">
                            <label class="form-label">Apply Link</label>
                            <input type="url" name="apply_link" class="form-control" value="{{ old('apply_link') }}">
                        </div> --}}

                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="status" id="status" {{ old('status',1) ? 'checked' : '' }}>
                            <label class="form-check-label" for="status">Active</label>
                        </div>
                        {{-- <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="featured" id="featured" {{ old('featured') ? 'checked' : '' }}>
                            <label class="form-check-label" for="featured">Featured</label>
                        </div> --}}
                    </div>
                </div>

                {{-- SEO --}}
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">SEO</h5>
                        <div class="mb-2">
                            <label class="form-label">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title') }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Meta Keywords</label>
                            <textarea name="meta_keywords" class="form-control" rows="2">{{ old('meta_keywords') }}</textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="3">{{ old('meta_description') }}</textarea>
                        </div>
                            
                        
                    </div>
                </div>
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Save Visa</button>
                </div>

            </div> <!-- End Right Column -->

            {{-- Full Width Rich Text Editors --}}
            <div class="col-12">

                {{-- Requirements --}}
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Requirements</h5>
                        <textarea name="requirements" id="requirements_editor" class="form-control" rows="6">{{ old('requirements') }}</textarea>
                    </div>
                </div>

                {{-- Overview --}}
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Overview</h5>
                        <textarea name="overview" id="overview_editor" class="form-control" rows="6">{{ old('overview') }}</textarea>
                    </div>
                </div>

                {{-- Benefits --}}
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Benefits</h5>
                        <textarea name="benefits" id="benefits_editor" class="form-control" rows="6">{{ old('benefits') }}</textarea>
                    </div>
                </div>

                {{-- Notes --}}
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Notes</h5>
                        <textarea name="notes" id="notes_editor" class="form-control" rows="6">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Save Visa</button>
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

    // Select2 for country
    $('.select2').select2({placeholder: "-- Select Country --", allowClear: true, width: '100%'});

    // Rich Text Editors
    const requirementsEditor = new RichTextEditor("#requirements_editor");
    const overviewEditor = new RichTextEditor("#overview_editor");
    const benefitsEditor = new RichTextEditor("#benefits_editor");
    const notesEditor = new RichTextEditor("#notes_editor");

    // Dynamic Fields
    function setupStepButton(buttonId, wrapperId, placeholder) {
                document.getElementById(buttonId).addEventListener('click', () => {
            const wrapper = document.getElementById(wrapperId);
            const count = wrapper.querySelectorAll('input').length + 1;
            const div = document.createElement('div');
            div.className = 'input-group mb-2';
            div.innerHTML = `<input type="text" name="${wrapperId}[]" class="form-control" placeholder="${placeholder} ${count}"><button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>`;
            wrapper.appendChild(div);
        });
    }

    // Setup dynamic step fields
    setupStepButton('add-procedure', 'procedure-wrapper', 'Step');
    setupStepButton('add-processing-step', 'processing-wrapper', 'Step');

    // Generic add buttons
    function setupAddButton(buttonId, wrapperId, placeholder) {
        document.getElementById(buttonId).addEventListener('click', () => {
            const wrapper = document.getElementById(wrapperId);
            const div = document.createElement('div');
            div.className = 'input-group mb-2';
            div.innerHTML = `<input type="text" name="${wrapperId}[]" class="form-control" placeholder="${placeholder}"><button type="button" class="btn btn-danger remove-field"><i class="bi bi-x-lg"></i></button>`;
            wrapper.appendChild(div);
        });
    }

    setupAddButton('add-visa-type', 'visa-type-wrapper', 'Ex: Tourist');
    setupAddButton('add-eligibility', 'eligibility-wrapper', 'Ex: Must have passport');
    setupAddButton('add-document', 'document-wrapper', 'Ex: Passport copy');

    // Add FAQ dynamically
    document.getElementById('add-faq').addEventListener('click', () => {
        const wrapper = document.getElementById('faqs-wrapper');
        const div = document.createElement('div');
        div.className = 'row g-2 mb-2 faq-item';
        div.innerHTML = `
            <div class="col-md-5">
                <input type="text" name="faq_question[]" class="form-control" placeholder="Question">
            </div>
            <div class="col-md-5">
                <input type="text" name="faq_answer[]" class="form-control" placeholder="Answer">
            </div>
            <div class="col-md-2 d-flex">
                <button type="button" class="btn btn-danger remove-field ms-2"><i class="bi bi-x-lg"></i></button>
            </div>`;
        wrapper.appendChild(div);
    });

    // Remove dynamic fields
    document.addEventListener('click', function(e) {
        if(e.target.closest('.remove-field')) {
            const inputGroup = e.target.closest('.input-group');
            const faqItem = e.target.closest('.faq-item');
            if(inputGroup) inputGroup.remove();
            if(faqItem) faqItem.remove();
        }
    });

    // Sync Rich Text Editor values on form submit
    const form = document.querySelector('form');
    form.addEventListener('submit', function() {
        document.querySelector('textarea[name="requirements"]').value = requirementsEditor.getHTMLCode();
        document.querySelector('textarea[name="overview"]').value = overviewEditor.getHTMLCode();
        document.querySelector('textarea[name="benefits"]').value = benefitsEditor.getHTMLCode();
        document.querySelector('textarea[name="notes"]').value = notesEditor.getHTMLCode();
    });

});
</script>
@endpush
