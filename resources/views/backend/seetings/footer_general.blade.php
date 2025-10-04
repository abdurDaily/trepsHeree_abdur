@extends('backend.layouts')

@section('backend_contains')
    <div class="container pb-4">
        <div class="p-4 bg-white shadow-sm rounded-4">

            <form action="{{ route('dashboard.footer.general.settings.update') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <h4 class="mb-4 fw-bold">Footer Settings</h4>


                <div class="row">
                    <div class="col-6">
                        {{-- Logo --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold">Logo</label>
                            <input type="file" id="logo_input" name="logo" class="d-none" accept="image/*">
                            <div class="position-relative" style="width:150px; height:100px; cursor:pointer;"
                                onclick="document.getElementById('logo_input').click()">
                                <img id="logo_preview"
                                    src="{{ isset($footerSetting->logo) ? asset($footerSetting->logo) : asset('images/upload.webp') }}"
                                    class="img-thumbnail w-100 h-100" style="object-fit: contain;">
                                <span class="position-absolute top-0 end-0 p-1 bg-danger rounded-circle" id="logo_remove"
                                    style="cursor:pointer; display: {{ isset($footerSetting->logo) && $footerSetting->logo ? 'block' : 'none' }}">
                                    <iconify-icon icon="mdi:close" width="20" height="20"
                                        style="color:white;"></iconify-icon>
                                </span>
                            </div>
                        </div>

                        {{-- Logo Width --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Logo Width (px)</label>
                            <input type="text" name="logo_width" class="form-control"
                                value="{{ $footerSetting->logo_width ?? '' }}" placeholder="e.g., 150px ">
                        </div>
                    </div>
                    <div class="col-6">
                        {{-- Short Description --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Short Description</label>
                            <textarea name="short_description" class="form-control" rows="3">{{ $footerSetting->short_description ?? '' }}</textarea>
                            @error('short_description')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                        {{-- Location --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold">Location</label>
                            <textarea name="location" class="form-control" rows="2">{{ $footerSetting->location ?? '' }}</textarea>
                        </div>
                    </div>
                </div>


                {{-- Stay Updated --}}
                {{-- <div class="mb-3">
                    <label class="form-label fw-bold">Stay Updated Description</label>
                    <textarea name="stay_updated_description" class="form-control" rows="2">{{ $footerSetting->stay_updated_description ?? '' }}</textarea>
                </div> --}}
                <div class="row">
                    {{-- Emails --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Emails</label>
                        <div id="emailsWrapper">
                            @if (isset($footerSetting->emails) && is_array($footerSetting->emails))
                                @foreach ($footerSetting->emails as $index => $email)
                                    <div class="input-group mb-2 email-item">
                                        <input type="email" name="emails[{{ $index }}]" class="form-control"
                                            value="{{ $email }}" required>
                                        <button type="button" class="btn btn-danger remove-email">✕</button>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <button type="button" class="btn btn-outline-primary add-email mt-2">Add Email</button>
                    </div>

                    {{-- Contact Numbers --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Contact Numbers</label>
                        <div id="contactsWrapper">
                            @if (isset($footerSetting->contact_numbers) && is_array($footerSetting->contact_numbers))
                                @foreach ($footerSetting->contact_numbers as $index => $contact)
                                    <div class="input-group mb-2 contact-item">
                                        <input type="text" name="contact_numbers[{{ $index }}]"
                                            class="form-control" value="{{ $contact }}" required>
                                        <button type="button" class="btn btn-danger remove-contact">✕</button>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <button type="button" class="btn btn-outline-primary add-contact mt-2">Add Contact Number</button>
                    </div>

                    {{-- WhatsApp --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">WhatsApp Number</label>
                            <input type="text" name="whatsapp_number" class="form-control"
                                value="{{ $footerSetting->whatsapp_number ?? '' }}" placeholder="8801891552740">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">WhatsApp Default Message</label>
                            <input type="text" name="whatsapp_message" class="form-control"
                                value="{{ $footerSetting->whatsapp_message ?? 'Hello, I want to know more about your services' }}">
                        </div>
                    </div>
                </div>



                {{-- Our Company --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Our Company (Links)</label>
                    <div id="ourCompanyWrapper">
                        @if (isset($footerSetting->our_company) && is_array($footerSetting->our_company))
                            @foreach ($footerSetting->our_company as $index => $company)
                                <div class="row mb-2 our-company-item">
                                    <div class="col-md-5">
                                        <input type="text" name="our_company[{{ $index }}][title]"
                                            class="form-control" value="{{ $company['title'] ?? '' }}" placeholder="Title"
                                            required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="url" name="our_company[{{ $index }}][link]"
                                            class="form-control" value="{{ $company['link'] ?? '' }}"
                                            placeholder="https://example.com" required>
                                    </div>
                                    <div class="col-md-1 d-flex align-items-center">
                                        <button type="button" class="btn btn-danger remove-company">✕</button>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    <button type="button" class="btn btn-outline-primary add-company mt-2">Add Company Link</button>
                </div>



                {{-- Submit --}}
                <button type="submit" class="btn btn-primary mt-3">Save Changes</button>
            </form>
        </div>
    </div>
@endsection

@push('backend_css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
    <style>
        .btn {
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #1a5f7a;
            color: #fff;
        }

        .btn-primary:hover {
            background-color: #144857;
        }

        .btn-success {
            background-color: #28a745;
            color: #fff;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-danger {
            background-color: #dc3545;
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }
    </style>
@endpush

@push('backend_js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        $(document).ready(function() {

            // Toastr Success
            @if (session('success'))
                toastr.options = {
                    "closeButton": true,
                    "progressBar": true,
                    "positionClass": "toast-top-right",
                    "timeOut": "5000"
                };
                toastr.success("{{ session('success') }}");
            @endif

            // Logo Preview & Remove
            $('#logo_input').on('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(ev) {
                        $('#logo_preview').attr('src', ev.target.result);
                        $('#logo_remove').show();
                    };
                    reader.readAsDataURL(file);
                }
            });

            $('#logo_remove').click(function(e) {
                e.stopPropagation();
                $('#logo_preview').attr('src', "{{ asset('images/upload.webp') }}");
                $('#logo_input').val('');
                $(this).hide();
            });

            // Dynamic fields: Our Company
            let companyIndex = $("#ourCompanyWrapper .our-company-item").length || 0;
            $(".add-company").click(function() {
                $("#ourCompanyWrapper").append(`
            <div class="row mb-2 our-company-item">
                <div class="col-md-5">
                    <input type="text" name="our_company[${companyIndex}][title]" class="form-control" placeholder="Title" required>
                </div>
                <div class="col-md-6">
                    <input type="url" name="our_company[${companyIndex}][link]" class="form-control" placeholder="https://example.com" required>
                </div>
                <div class="col-md-1 d-flex align-items-center">
                    <button type="button" class="btn btn-danger remove-company">✕</button>
                </div>
            </div>
        `);
                companyIndex++;
            });
            $(document).on("click", ".remove-company", function() {
                $(this).closest(".our-company-item").remove();
            });

            // Dynamic fields: Emails
            let emailIndex = $("#emailsWrapper .email-item").length || 0;
            $(".add-email").click(function() {
                $("#emailsWrapper").append(`<div class="input-group mb-2 email-item">
            <input type="email" name="emails[${emailIndex}]" class="form-control" placeholder="Email" required>
            <button type="button" class="btn btn-danger remove-email">✕</button>
        </div>`);
                emailIndex++;
            });
            $(document).on("click", ".remove-email", function() {
                $(this).closest(".email-item").remove();
            });

            // Dynamic fields: Contact Numbers
            let contactIndex = $("#contactsWrapper .contact-item").length || 0;
            $(".add-contact").click(function() {
                $("#contactsWrapper").append(`<div class="input-group mb-2 contact-item">
            <input type="text" name="contact_numbers[${contactIndex}]" class="form-control" placeholder="Contact Number" required>
            <button type="button" class="btn btn-danger remove-contact">✕</button>
        </div>`);
                contactIndex++;
            });
            $(document).on("click", ".remove-contact", function() {
                $(this).closest(".contact-item").remove();
            });

        });
    </script>
@endpush
