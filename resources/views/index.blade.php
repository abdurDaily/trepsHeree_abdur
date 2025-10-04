@extends('frontend.layout')


@section('frontend-layout')
    <!-- HERO -->
    <section class="relative bg-white overflow-hidden">
        <!-- Wide background wrapper -->
        <div class="absolute inset-0 z-0 bg-white"></div>

        <!-- Full-width gradient background with image -->
        <div class="relative z-10 px-4 py-5">
            <div
                class="relative mx-auto max-w-[1600px] px-6 py-16 rounded-[2rem] overflow-hidden bg-gradient-to-br from-blue-900 via-indigo-800 to-purple-800">
                <!-- Background image wider -->
                <div class="absolute inset-0 opacity-20 rounded-[2rem]"
                    style="background-image: url('{{ img_name($banner->thumbnail ?? null, 'placeholder') }}')">
                </div>

                <!-- Plane animation -->
                <svg class="absolute top-12 left-0 w-full h-20 animate-flight opacity-60 z-0" viewBox="0 0 100 20"
                    fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0 10 Q 25 0, 50 10 T 100 10" stroke="white" stroke-width="0.5" fill="none" />
                    <circle r="0.7" fill="white">
                        <animateMotion repeatCount="indefinite" dur="4s" path="M0 10 Q 25 0, 50 10 T 100 10" />
                    </circle>
                </svg>


                <!-- Inner Content: max-w-7xl -->
                <div class="relative z-10 max-w-7xl mx-auto text-center ">
                    <h1 class="text-2xl md:text-7xl font-bold text-white mb-6 leading-tight animate-fade-in">
                        {{ $banner?->title ?? '' }}
                        <span class="block text-[#FDB71C]">{{ $banner?->colortitle ?? '' }}</span>
                    </h1>

                    <p class="text-base md:text-lg text-white/90 mb-8 max-w-3xl mx-auto animate-fade-in">
                        {{ $banner?->summary ?? '' }}
                    </p>


                    <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                        <!-- Explore Packages -->
                        <a href="{{ route('fontend.package') }}">
                            <button
                                class="relative inline-flex items-center justify-center px-7 py-3 text-base font-semibold text-white bg-[#FDB71C] rounded-full transition-all duration-300 ease-in-out hover:shadow-lg hover:-translate-y-1 focus:outline-none">
                                <span class="relative z-10">Explore Packages</span>
                                <span
                                    class="absolute inset-0 rounded-full bg-orange-600 opacity-0 hover:opacity-10 transition duration-300"></span>
                            </button>
                        </a>



                        <!-- Watch Our Story -->
                        <a href="{{ route('fontend.visa') }}">
                            <button
                                class="relative inline-flex items-center justify-center px-7 py-3 text-base font-semibold border border-white text-white rounded-full transition-all duration-300 ease-in-out hover:bg-white hover:text-gray-900 hover:shadow-md hover:-translate-y-1 focus:outline-none">
                                <span class="relative z-10">Apply for Visa</span>
                                <span
                                    class="absolute inset-0 rounded-full bg-white opacity-0 hover:opacity-10 transition duration-300"></span>
                            </button>
                        </a>
                    </div>


                </div>
            </div>
        </div>
    </section>
    <!-- HERO END -->

    <!-- PACKAGES -->
    <section class="py-20 bg-gradient-to-b from-white to-blue-50">
        <div class="max-w-7xl mx-auto px-2 sm:px-4 lg:px-6 ">
            <!-- Heading -->
            <div class="text-center mb-16">
                <h2 class="text-2xl md:text-5xl font-bold mb-4">
                    Featured Travel <span class="text-[#FDB71C]">Packages</span>
                </h2>
                <p class="text-base text-gray-600 max-w-2xl mx-auto">
                    Discover our most popular destinations with carefully crafted itineraries designed to create
                    unforgettable memories.
                </p>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-start">

                @forelse ($tourPackages->take(6) as $tourPackage)
                    <!-- Card Start -->
                    <div
                        class="group bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2 overflow-hidden">
                        <div class="relative">
                            <a href="{{ route('fontend.package.details', $tourPackage->id) }}">
                                <img src="{{ asset($tourPackage->featured_img_path) }}"
                                    alt="{{ $tourPackage->featured_img_alt }}"
                                    class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110" />

                                <!-- Rating -->
                                <div class="absolute top-4 right-4 bg-black/40 backdrop-blur-sm rounded-full px-3 py-1">
                                    <div class="flex items-center space-x-1 text-white text-sm">
                                        <iconify-icon icon="mdi:star" class="text-yellow-400 text-base"></iconify-icon>
                                        <span>4.9</span>
                                        <span>(128)</span>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Card content -->
                        <div class="p-5 space-y-4 text-center sm:text-left">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-orange-500 transition">
                                    {{ Str::limit($tourPackage->title, 80, '...') }}
                                </h3>
                                <div class="flex items-center justify-center sm:justify-start text-sm text-gray-500">
                                    <iconify-icon icon="mdi:map-marker" class="mr-1 text-lg"></iconify-icon>
                                    {{ Str::limit($tourPackage->location, 100, '...') }}
                                </div>
                            </div>

                            <div class="flex justify-between text-sm text-gray-500">
                                <div class="flex items-center">
                                    <iconify-icon icon="mdi:calendar-clock" class="mr-1 text-lg"></iconify-icon>
                                    {{ Str::limit($tourPackage->duration->name, 80, '...') }}
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-2xl font-bold text-[#FDB71C]">{{ $tourPackage->sale_price }}</span>
                                    <span
                                        class="text-sm text-[#FDB71C] line-through ml-2">{{ $tourPackage->regular_price }}</span>
                                </div>
                                <span class="text-xs text-gray-500">per person</span>
                            </div>

                            <a href="{{ route('fontend.package.details', $tourPackage->id) }}"
                                class="w-full inline-flex items-center justify-center gap-2  bg-orange-500 group-hover:bg-[#137092] text-white font-semibold rounded-xl py-3 ">
                                View Details
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <!-- Card End -->
                @empty
                    <div class="col-span-full text-center py-10">
                        <div class="bg-yellow-100 text-yellow-800 px-6 py-4 rounded-lg inline-block">
                            No Tour package available at the moment.
                        </div>
                    </div>
                @endforelse

            </div>

            <!-- Button -->
            <div class="text-center mt-12">
                <a href="{{ route('fontend.package') }}"
                    class="border border-[#d6d4ce] text-[#FDB71C] hover:bg-[#FDB71C] hover:text-white transition-all rounded-lg px-6 py-2 text-lg">
                    View All Packages
                </a>
            </div>
        </div>
    </section>
    <!-- PACKAGES END -->




    <!-- ========== Start Visa Section ========== -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Heading -->
            <div class="text-center mb-12">
                <h2 class="text-2xl md:text-5xl font-bold mb-4">
                    Our Latest <span class="text-orange-500">Visa</span>
                </h2>
                <p class="mt-4 text-base text-gray-600 max-w-2xl mx-auto">
                    Discover travel All Country, destination guides, and inspiring stories from our travel experts and
                    community.
                </p>
            </div>

            <!-- visa  -->
            <div class="grid gap-10 lg:grid-cols-3 md:grid-cols-2 sm:grid-cols-1">

                @forelse ($visas as $visa)
                    <!-- Card Start -->
                    <div
                        class="group bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2 overflow-hidden">
                        <div class="relative">
                            <a href="{{ route('fontend.visa.details', $visa->slug) }}">
                                <img src="{{ $visa->country ? asset('storage/' . $visa->country->image) : asset('uploads/no-image.jpg') }}"
                                    alt="{{ $visa->featured_img_alt ?? $visa->title }}"
                                    class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110" />
                            </a>
                        </div>

                        <!-- Card content -->
                        <div class="p-5 space-y-4 text-center sm:text-left">
                            <div>
                                <a href="{{ route('fontend.visa.details', $visa->slug) }}">
                                    <h3
                                        class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-orange-500 transition">
                                        {{ Str::limit($visa->title, 80, '...') }}
                                    </h3>
                                </a>
                            </div>

                            {{-- Country --}}
                            <p class="text-gray-500 mb-2 flex items-center gap-1">
                                <iconify-icon icon="mdi:map-marker" class="text-[#137092]"></iconify-icon>
                                {{ optional($visa->country)->country_name ?? 'N/A' }}
                            </p>

                            {{-- Visa Type --}}
                            @php
                                $types = [];
                                if (!empty($visa->visa_type)) {
                                    $types = is_array($visa->visa_type)
                                        ? $visa->visa_type
                                        : json_decode($visa->visa_type, true) ?? [];
                                }
                            @endphp
                            @if (count($types))
                                <p class="text-sm text-gray-500 mb-2">
                                    <strong>Types:</strong> {{ implode(', ', $types) }}
                                </p>
                            @endif

                            {{-- Fee & View Details Button --}}
                            <div>
                                <span
                                    class="text-2xl font-bold text-[#FDB71C]">{{ number_format($visa->total_cost, 2) }}৳</span>
                            </div>
                            <a href="{{ route('fontend.visa.details', $visa->slug) }}"
                                class="w-full inline-flex items-center justify-center gap-2  bg-orange-500  group-hover:bg-[#137092] text-white font-semibold rounded-xl py-3 ">
                                View Details
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <!-- Card End -->
                @empty
                    <div class="col-span-full text-center py-10">
                        <div class="bg-yellow-100 text-yellow-800 px-6 py-4 rounded-lg inline-block">
                            No featured Visa available at the moment.
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- View All visa Button -->
            <div class="text-center mt-12">
                <a href="{{ route('fontend.visa') }}"
                    class="border border-[#FDB71C] text-[#FDB71C] hover:bg-[#FDB71C] hover:text-white transition-all rounded-lg px-6 py-2 text-lg">
                    View All Visa
                </a>
            </div>
        </div>
    </section>
    <!-- ========== End Visa Section ========== -->



    <!-- BLOG -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Heading -->
            <div class="text-center mb-12">
                <h2 class="text-2xl md:text-5xl font-bold mb-4">
                    Latest from Our <span class="text-orange-500">Blog</span>
                </h2>
                <p class="mt-4 text-base text-gray-600 max-w-2xl mx-auto">
                    Discover travel tips, destination guides, and inspiring stories from our travel experts and community.
                </p>
            </div>

            <!-- Blog Grid -->
            <div class="grid gap-10 lg:grid-cols-3 md:grid-cols-2 sm:grid-cols-1">
                @forelse ($featuredBlogs as $blog)
                    <article
                        class="group bg-white rounded-2xl shadow-lg hover:shadow-xl transform hover:-translate-y-2 transition duration-300 overflow-hidden flex flex-col">

                        <!-- Blog Image -->
                        <a href="{{ route('fontend.blog.details', $blog->slug) }}" class="relative block">
                            <img src="{{ $blog->image ? asset('uploads/blogs/' . $blog->image) : asset('images/upload.webp') }}"
                                alt="{{ $blog->title }}"
                                class="w-full aspect-video object-cover transition-transform duration-300 group-hover:scale-110"
                                loading="lazy" />

                            <!-- Category Badge -->
                            @if ($blog->category)
                                <span
                                    class="absolute top-4 left-4 bg-blue-900 text-white text-xs font-semibold px-3 py-1 rounded-full shadow-md">
                                    {{ $blog->category->name }}
                                </span>
                            @endif
                        </a>

                        <!-- Blog Content -->
                        <div class="p-6 flex flex-col flex-grow">
                            <!-- Blog Title -->
                            <h3 class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-orange-500 transition">
                                {{ Str::limit($blog->title, 80, '...') }}
                            </h3>

                            <!-- Meta: Date + Views -->
                            <div class="flex items-center justify-between mb-4 text-gray-500 text-sm">
                                <span class="flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7H3v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $blog->created_at->format('F d, Y') }}
                                </span>

                                <span
                                    class="flex items-center gap-1 bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    <iconify-icon icon="lets-icons:view-light" width="18"
                                        height="18"></iconify-icon>
                                    {{ $blog->views ?? 0 }}
                                </span>
                            </div>

                            <!-- Author -->
                            <p class="text-sm text-gray-500 mb-3">
                                Author: {{ $blog->author_name ?? 'Unknown' }}
                            </p>

                            <!-- Blog Excerpt -->
                            <p class="text-gray-600 mb-6 flex-grow">
                                {!! Str::limit(strip_tags($blog->content), 140) !!}
                            </p>

                            <!-- Read More Button -->
                            <a href="{{ route('fontend.blog.details', $blog->slug) }}"
                                class="w-full inline-flex items-center justify-center gap-2 bg-orange-500  group-hover:bg-[#137092] text-white font-semibold rounded-xl py-3 transition">
                                Read More
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-10">
                        <div class="bg-yellow-100 text-yellow-800 px-6 py-4 rounded-lg inline-block">
                            No featured blogs available at the moment.
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- View All Blogs Button -->
            <div class="text-center mt-12">
                <a href="{{ route('fontend.blogs') }}"
                    class="border border-[#FDB71C] text-[#FDB71C] hover:bg-[#FDB71C] hover:text-white transition-all rounded-lg px-6 py-2 text-lg">
                    View All Blogs
                </a>
            </div>
        </div>
    </section>
    <!-- BLOG END -->



    <!-- CONTACT -->
    <section class="py-20 bg-gradient-to-b from-white to-blue-50" id="contact">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <!-- Heading -->
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    Get in <span class="text-[#fdb71c]">Touch</span>
                </h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    We’d love to hear from you! Whether you have a question, feedback,
                    or just want to say hello.
                </p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Info -->
                <div class="space-y-8">
                    <div class="flex items-start space-x-4 bg-white shadow-sm rounded-2xl p-6 hover:shadow-lg transition">
                        <span class="text-[#ea580c] text-3xl">
                            <iconify-icon icon="mdi:map-marker-radius"></iconify-icon>
                        </span>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800">
                                Our Location
                            </h3>
                            <p class="text-gray-600">
                                {{ optional($contact)->location ?? 'No Location' }}
                            </p>

                        </div>
                    </div>

                    <div class="flex items-start space-x-4 bg-white shadow-sm rounded-2xl p-6 hover:shadow-xl transition">
                        <span class="text-[#ea580c] text-3xl">
                            <iconify-icon icon="mdi:phone"></iconify-icon>
                        </span>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800">Call Us</h3>
                            @forelse(collect(optional($contact)->contact_numbers) as $number)
                                <p class="text-gray-600">{{ $number }}</p>
                            @empty
                                <p class="text-gray-600">No Number</p>
                            @endforelse

                        </div>
                    </div>

                    <div class="flex items-start space-x-4 bg-white shadow-sm rounded-2xl p-6 hover:shadow-xl transition">
                        <span class="text-[#ea580c] text-3xl">
                            <iconify-icon icon="mdi:email"></iconify-icon>
                        </span>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800">Email Us</h3>

                            @forelse(collect(optional($contact)->emails) as $email)
                                <p class="text-gray-600">{{ $email }}</p>
                            @empty
                                <p class="text-gray-600">No Email</p>
                            @endforelse

                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="bg-white shadow-lg rounded-2xl p-8">
                    <form id="contactForm" class="space-y-6">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                            <input type="text" id="name" name="name" placeholder="Your Name" required
                                class="mt-2 w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#ea580c] focus:border-[#ea580c] px-4 py-3" />
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                            <input type="number" id="phone" name="phone" placeholder="Your Contact number"
                                required
                                class="mt-2 w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#ea580c] focus:border-[#ea580c] px-4 py-3" />
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" id="email" name="email" placeholder="you@example.com" required
                                class="mt-2 w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#ea580c] focus:border-[#ea580c] px-4 py-3" />
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                            <textarea id="message" name="message" rows="4" placeholder="Write your message here..." required
                                class="mt-2 w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#ea580c] focus:border-[#ea580c] px-4 py-3"></textarea>
                        </div>

                        <button type="submit" id="submitButton"
                            class="w-full bg-[#fdb71c] hover:bg-[#d94e07] text-white font-semibold py-3 px-6 rounded-lg transition flex items-center justify-center">
                            <span id="buttonText">Send Message</span>
                            <svg id="buttonSpinner" class="hidden animate-spin ml-2 h-5 w-5 text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z">
                                </path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        </div>
    </section>
    <!-- CONTACT END -->
@endsection

@push('front_end_js')
    <script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#contactForm').submit(function(e) {
                e.preventDefault();

                let form = $(this);
                let formData = new FormData(this);
                let button = $('#submitButton');
                let buttonText = $('#buttonText');
                let buttonSpinner = $('#buttonSpinner');

                // Show loading state
                button.attr('disabled', true);
                buttonText.text('Sending...');
                buttonSpinner.removeClass('hidden');

                $.ajax({
                    url: form.attr('action'),
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        toastr.options = {
                            closeButton: true,
                            progressBar: true,
                            positionClass: "toast-top-right",
                            timeOut: "3000"
                        };
                        toastr.success(response.message ||
                            "Your message has been sent successfully!");
                        form.trigger('reset');

                        button.attr('disabled', false);
                        buttonText.text('Send Message');
                        buttonSpinner.addClass('hidden');
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                toastr.options = {
                                    closeButton: true,
                                    progressBar: true,
                                    positionClass: "toast-top-right",
                                    timeOut: "5000"
                                };
                                toastr.error(value[0]);
                            });
                        } else {
                            toastr.error("Something went wrong. Please try again.");
                        }

                        button.attr('disabled', false);
                        buttonText.text('Send Message');
                        buttonSpinner.addClass('hidden');
                    }
                });
            });
        });
    </script>
@endpush

@push('front_end_css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
@endpush
