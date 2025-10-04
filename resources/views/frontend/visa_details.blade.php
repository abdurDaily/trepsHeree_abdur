@extends('frontend.layout')

@push('frontend_head')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <style>
        /* ===== Base ===== */
        body {
            font-family: 'Inter', sans-serif;
            background: #f0f8fa;
            color: #374151;
            line-height: 1.7;
            font-size: clamp(14px, 2vw, 16px);
        }

        section.visa-section {
            max-width: 1280px;
            margin: auto;
            padding: 1.5rem 1rem;
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 2rem;
        }

        @media (max-width: 1024px) {
            section.visa-section {
                display: block;
                padding: 1rem;
            }
        }

        /* ===== Sidebar ===== */
        .sidebar {
            background: #fff;
            border-radius: 0.75rem;
            padding: 1.25rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 1rem;
            height: fit-content;
            transition: max-height .4s ease, opacity .4s ease;
        }

        .sidebar h3 {
            font-size: clamp(1rem, 2vw, 1.2rem);
            font-weight: 700;
            color: #0e5e76;
            margin-bottom: 1rem;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar ul li {
            margin-bottom: .6rem;
        }

        .sidebar ul li a {
            text-decoration: none;
            color: #374151;
            font-weight: 500;
            padding: .5rem .7rem;
            display: block;
            border-radius: .5rem;
            transition: all .3s;
            font-size: clamp(.9rem, 2vw, 1rem);
        }

        .sidebar ul li a:hover {
            background: #0e5e76;
            color: #fff;
        }

        /* Mobile Sidebar Toggle */
        .sidebar-toggle {
            display: none;
            background: #0e5e76;
            color: #fff;
            padding: .8rem 1rem;
            border-radius: .5rem;
            text-align: center;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 1rem;
        }

        @media (max-width: 1024px) {
            .sidebar {
                max-height: 0;
                overflow: hidden;
                opacity: 0;
            }

            .sidebar.active {
                max-height: 650px;
                opacity: 1;
                margin-bottom: 1rem;
            }

            .sidebar-toggle {
                display: block;
            }

        }




        /* ===== Meta & Costs ===== */
        .visa-meta,
        .visa-costs {
            margin-top: 1.25rem;
            background: #f9fafb;
            border-radius: .75rem;
            padding: 1rem 1.25rem;
        }

        .visa-meta div,
        .visa-costs div {
            display: flex;
            justify-content: space-between;
            padding: .6rem 0;
            border-bottom: 1px dashed #d1d5db;
            font-size: .95rem;
        }

        .visa-meta div:last-child,
        .visa-costs div:last-child {
            border-bottom: none;
        }

        /* ===== Apply Button ===== */
        .apply-btn {
            display: inline-block;
            text-align: center;
            background: linear-gradient(135deg, #137092, #0f5c70);
            color: #fff;
            padding: 1rem 1.5rem;
            border-radius: .6rem;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            margin-top: 1.5rem;
            transition: all .3s;
            width: 100%;
        }

        @media (max-width: 768px) {
            .apply-btn {
                position: fixed;
                bottom: 1rem;
                left: 50%;
                transform: translateX(-50%);
                width: calc(100% - 2rem);
                z-index: 50;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            }
        }

        /* ===== Content Blocks ===== */
        .content-block {
            background: #fff;
            padding: 1.25rem;
            border-radius: .75rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .content-block h4 {
            font-size: clamp(1.1rem, 2.5vw, 1.3rem);
            font-weight: 700;
            color: #137092;
            margin-bottom: 1rem;
            border-left: 4px solid #137092;
            padding-left: .6rem;
        }

        ul,
        ol {
            margin-left: 1.2rem;
            margin-bottom: 1rem;
        }

        ul {
            list-style-type: square;
        }

        ol {
            list-style-type: decimal;
        }

        /* ===== FAQ Accordion ===== */
        .faq-item {
            border-bottom: 1px solid #e5e7eb;
            padding: .9rem 0;
            cursor: pointer;
        }

        .faq-question {
            font-weight: 600;
            font-size: 1rem;
            color: #137092;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height .4s ease, opacity .4s ease, padding .3s;
            opacity: 0;
            color: #4b5563;
            font-size: .95rem;
        }

        .faq-item.active .faq-answer {
            max-height: 600px;
            opacity: 1;
            padding-top: .5rem;
        }

        .faq-question:after {
            content: '+';
            font-size: 1.2rem;
            transition: transform .3s;
        }

        .faq-item.active .faq-question:after {
            content: '-';
            transform: rotate(180deg);
        }

        /* ===== Modal ===== */
        .apply-modal.hidden {
            display: none;
        }

        .apply-modal {
            display: flex;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 100;
            padding: 1rem;
        }

        .modal-content {
            background: #fff;
            border-radius: .75rem;
            padding: 1.5rem;
            max-width: 400px;
            width: 100%;
            text-align: center;
            position: relative;
            animation: fadeIn 0.3s ease;
        }

        .modal-content input,
        .modal-content label {
            display: block;
            width: 100%;
            margin-bottom: .5rem;
        }

        .modal-content input[type="text"],
        .modal-content input[type="password"],
        .modal-content input[type="email"],
        .modal-content input[type="file"] {
            padding: .5rem;
            border: 1px solid #ccc;
            border-radius: .5rem;
        }

        .modal-content img {
            display: none;
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: .5rem;
            margin-top: .5rem;
        }

        .modal-content button,
        .modal-content a {
            padding: .6rem 1.2rem;
            border-radius: .5rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .modal-content button {
            background: #ccc;
            color: #000;
        }

        .modal-content #submitApply {
            background: linear-gradient(135deg, #137092, #0f5c70);
            color: #fff;
            border: none;
        }

        .modal-content #closeModal {
            position: absolute;
            top: 0.5rem;
            right: 0.75rem;
            font-size: 1.2rem;
            cursor: pointer;
            color: #666;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
@endpush

@section('frontend-layout')
    <section class="visa-section">
        <!-- Mobile Toggle -->
        <div class="sidebar-toggle md:hidden">☰ Quick Links</div>

        <!-- Sidebar -->
        <aside class="sidebar">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="#visa-info">Visa Info</a></li>
                <li><a href="#overview">Overview</a></li>
                <li><a href="#requirements">Requirements</a></li>
                <li><a href="#procedure">Procedure</a></li>
                <li><a href="#eligibility">Eligibility</a></li>
                <li><a href="#document-checklist">Documents</a></li>
                <li><a href="#processing-steps">Processing Steps</a></li>
                <li><a href="#notes">Notes</a></li>
                <li><a href="#benefits">Benefits</a></li>
                <li><a href="#faqs">FAQs</a></li>
                <li class="hidden lg:block text-white">
                    <div class="text-center mb-5">
                        @auth
                            <a href="{{ $visa->apply_link }}" target="_blank" class="apply-btn !text-white">Apply for Visa</a>
                        @else
                            <a href="{{ route('login') }}" class="apply-btn !text-white">Login to Apply</a>
                        @endauth
                    </div>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <div>

            <div id=""
                class=" flex flex-col md:flex-row items-center md:items-start gap-6 bg-white shadow-lg rounded-xl p-6">

                <!-- Country Image -->
                <div class="w-full md:w-1/2">
                    @if ($visa->country && $visa->country->image)
                        <div class="w-full aspect-video overflow-hidden rounded-lg">
                            <img src="{{ asset('storage/' . $visa->country->image) }}"
                                alt="{{ $visa->country->country_name }}" class="w-full h-full object-cover">
                        </div>
                    @endif
                </div>

                <!-- Visa Info -->
                <div class="w-full md:w-1/2 space-y-3 text-center md:text-left">
                    <h3 class="text-xl font-semibold text-gray-800">{{ $visa->title }}</h3>
                    <p class="text-gray-600">
                        <strong>Country:</strong> {{ optional($visa->country)->country_name ?? 'N/A' }}
                    </p>
                    @if (!empty($visa->visa_type))
                        <p class="text-gray-600">
                            <strong>Visa Type:</strong> {{ implode(', ', $visa->visa_type) }}
                        </p>
                    @endif
                </div>
            </div>

            <div class="visa-meta">
                <div><span>Validity</span><strong>{{ $visa->validity ?? 'N/A' }}</strong></div>
                <div><span>Stay Duration</span><strong>{{ $visa->stay_duration ?? 'N/A' }}</strong></div>
                <div><span>Processing Time</span><strong>{{ $visa->processing_time ?? 'N/A' }}</strong></div>
                <div><span>Extension</span><strong>{{ $visa->extension_available ?? 'N/A' }}</strong></div>
            </div>

            <div class="visa-costs">
                <div><span>Visa Fee</span><strong>{{ $visa->fee ?? 'N/A' }}</strong></div>
                <div><span>Service Charge</span><strong>{{ $visa->service_charge ?? 'N/A' }}</strong></div>
                <div><span>Total Cost</span><strong>{{ $visa->total_cost ?? 'Contact' }}</strong></div>
                <div><span>Embassy Fee</span><strong>{{ $visa->embassy_fee_included ?? 'N/A' }}</strong></div>
                <div><span>Support</span><strong>{{ $visa->support_contact ?? 'N/A' }}</strong></div>
            </div>

            {{-- @if ($visa->apply_link) --}}
            <div class="text-center mb-5">
                <a href="{{ $visa->apply_link }}" target="_blank" class="apply-btn">Apply for Visa</a>
            </div>
            {{-- @endif --}}

            <!-- Dynamic Content -->
            @foreach ([
            'Overview' => $visa->overview,
            'Requirements' => $visa->requirements,
            'Procedure' => $visa->procedure,
            'Eligibility' => $visa->eligibility,
            'Document Checklist' => $visa->document_checklist,
            'Processing Steps' => $visa->processing_steps,
            'Notes' => $visa->notes,
            'Benefits' => $visa->benefits,
            'FAQs' => $visa->faqs,
        ] as $title => $content)
                @if (!empty($content))
                    <div id="{{ \Illuminate\Support\Str::slug($title) }}" class="content-block">
                        <h4>{{ $title }}</h4>
                        @if (in_array($title, ['Procedure', 'Processing Steps']) && is_array($content))
                            <ol>
                                @foreach ($content as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ol>
                        @elseif (in_array($title, ['Eligibility', 'Document Checklist']) && is_array($content))
                            <ul>
                                @foreach ($content as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        @elseif ($title === 'FAQs' && is_array($content))
                            <div class="faq-list">
                                @foreach ($content as $faq)
                                    <div class="faq-item">
                                        <div class="faq-question">{{ $faq['question'] ?? '' }}</div>
                                        <div class="faq-answer">{{ $faq['answer'] ?? '' }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div>{!! $content !!}</div>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>

        <!-- Apply Confirmation Modal -->

        <div id="applyModal" class="apply-modal hidden">
            <div class="modal-content">
                <span id="closeModal">&times;</span>
                <h3>Visa Application</h3>
                <p>Please fill in your details before applying. You will be redirected after submission.</p>

                <form id="applicantForm" action="{{ route('fontend.applicant.data.store') }}"
                    enctype="multipart/form-data">
                    @csrf

                    <input type="text" name="name" placeholder="Full Name" required>
                    <span id="nameError" class="text-red-500 text-sm block"></span>

                    <input type="email" name="email" placeholder="Email" required>
                    <span id="emailError" class="text-red-500 text-sm block"></span>

                    <input type="password" name="password" placeholder="Password" required>
                    <span id="passwordError" class="text-red-500 text-sm block"></span>

                    <input type="text" name="applicant_phone" placeholder="Phone" required>
                    <span id="phoneError" class="text-red-500 text-sm block"></span>

                    <input type="text" name="applicant_phone_alter" placeholder="Alternative Phone (Optional)">
                    <span id="alt_phoneError" class="text-red-500 text-sm block"></span>

                    <input type="text" name="applicant_address" placeholder="Address" required>
                    <span id="addressError" class="text-red-500 text-sm block"></span>

                    <label>Profile Image</label>
                    <input type="file" id="profileImage" name="profile_image" accept="image/*">
                    <span id="profile_imageError" class="text-red-500 text-sm block"></span>
                    <img id="profilePreview" src="#" alt="Preview" style="display:none;max-width:100px;">

                    <div style="margin-top:10px;">
                        <button type="button" id="cancelApply">Cancel</button>
                        <button type="submit" id="submitApply">Apply</button>
                    </div>
                </form>



            </div>
        </div>


    </section>
@endsection
@push('front_end_js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <script>
        $(document).ready(function() {
            var modal = $("#applyModal");
            var form = $("#applicantForm");
            var profilePreview = $("#profilePreview");

            $(document).on("click", ".faq-item", function() {
                $(this).toggleClass("active");
                $(".faq-item").not(this).removeClass("active"); // uncomment if only one should open
            });

            // Open modal
            $(".apply-btn").on("click", function(e) {
                e.preventDefault();
                modal.removeClass("hidden");
            });

            // Close modal
            function closeModal() {
                modal.addClass("hidden");
                // form[0].reset();
                profilePreview.hide().attr("src", "#");
            }
            $("#cancelApply, #closeModal").on("click", closeModal);
            $(window).on("click", function(e) {
                if ($(e.target).is(modal)) closeModal();
            });

            // Profile image preview
            $("#profileImage").on("change", function() {
                var file = this.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        profilePreview.attr("src", e.target.result).show();
                    };
                    reader.readAsDataURL(file);
                } else {
                    profilePreview.hide().attr("src", "#");
                }
            });

            // AJAX form submit
            form.on("submit", function(e) {
                e.preventDefault();

                // Clear previous errors
                $(".text-red-500").text("");

                var formData = new FormData(this);

                $.ajax({
                    url: form.attr("action"),
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('input[name="_token"]').val()
                    },
                    success: function(data) {
                        if (data.success) {
                            // toastr.success(data.message);

                            closeModal();

                            if (data.redirect) {
                                setTimeout(function() {
                                    window.location.href = data.redirect;
                                }, 1200);
                            }
                        } else {
                            if (data.errors) {
                                $.each(data.errors, function(field, message) {
                                    $("#" + field + "Error").text(message);
                                });
                            } else if (data.message) {
                                // toastr.error(data.message);
                            }
                        }
                    },
                    error: function(xhr) {
                        if (xhr.responseJSON && xhr.responseJSON.errors) {
                            $.each(xhr.responseJSON.errors, function(field, messages) {
                                $("#" + field + "Error").text(messages[0]);
                            });
                        } else {
                            // toastr.error("Something went wrong!");
                        }
                    }
                });
            });
        });
    </script>
@endpush
