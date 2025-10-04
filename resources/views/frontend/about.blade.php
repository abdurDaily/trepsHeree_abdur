@extends('frontend.layout')
@section('frontend-layout')
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                <!-- Image -->
                <div>

                    <img src="{{ img_name($about->thumbnail ?? null, 'placeholder') }}"
                        alt="{{ $about->thumbnail_alt_text ?? 'About Us' }}"
                        class="rounded-3xl shadow-xl object-cover w-full h-full" loading="lazy" />
                </div>

                <!-- Content -->
                <div class=" space-y-4 md:space-y-10">
                    <h2 class="text-2xl md:text-5xl font-bold leading-tight mb-0">
                        {{ $about->title }} <span class="text-orange-500">{{ $about->colortitle }}</span>
                    </h2>
                    <p class="text-gray-700 text-base md:text-lg leading-relaxed">
                        {{ $about->summary }}
                    </p>

                    <a href="{{ route('fontend.contact') }}"
                        class="inline-block text-base bg-gradient-to-r from-orange-500 to-orange-600 text-white font-semibold py-2 md:py-4 px-5 md:px-10 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">Contact
                        Us</a>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-28">
                <div class="lg:col-span-1 col-span-3">
                    <!-- Mission -->
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-900 flex items-center my-4 ">
                            <span class="iconify text-orange-500 mr-3 text-3xl" data-icon="mdi:bullseye-arrow"></span>
                            Our Mission
                        </h3>
                        <p class="text-gray-600 text-base leading-relaxed">
                            {{ $about->mission }}
                        </p>
                    </div>
                </div>
                <div class="lg:col-span-1 col-span-3">
                    <!-- Vision -->
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-900 flex items-center my-4 ">
                            <span class="iconify text-orange-500 mr-3 text-3xl" data-icon="mdi:eye-outline"></span>
                            Our Vision
                        </h3>
                        <p class="text-gray-600 text-base leading-relaxed">
                            {{ $about->vision }}
                        </p>
                    </div>
                </div>

                <div class="lg:col-span-1 col-span-3">
                    <!-- Core Values -->
                    <div>
                        <h3 class="text-2xl font-semibold text-gray-900 flex items-center my-4">
                            <span class="iconify text-orange-500 mr-3 text-3xl" data-icon="mdi:heart-outline"></span>
                            Core Values
                        </h3>
                        <p class="text-gray-600 text-base leading-relaxed">
                            {{ $about->values }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
