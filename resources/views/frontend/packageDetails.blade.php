@extends('frontend.layout')

@push('front_end_css')
    <style>
        .thumbs-swiper .swiper-slide {
            opacity: 0.6;
            transition: all 0.2s ease-in-out;
        }

        .thumbs-swiper .swiper-slide-thumb-active {
            opacity: 1 !important;
            border-color: #137092;
        }
    </style>
@endpush

@section('frontend-layout')
    <!-- PACKAGE  -->
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Title -->
            {{-- <h2 class="text-4xl font-bold text-center mb-10 text-[#137092]">
                {{ $tourPackage->title }}
            </h2> --}}

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Left: Image Slider -->
                <div>
                    <!-- Main Swiper -->
                    <div class="swiper main-swiper rounded-xl overflow-hidden shadow-lg mb-4">
                        <div class="swiper-wrapper">
                            @forelse ($tourImages as $image)
                                <div class="swiper-slide">
                                    <img src="{{ asset($image->image) }}" alt="{{ $image->alt }}"
                                        class="w-full object-cover h-72 sm:h-96" />
                                </div>
                            @empty
                                <div class="swiper-slide flex items-center justify-center h-72 sm:h-96 text-gray-500">
                                    No Image Found!
                                </div>
                            @endforelse
                        </div>

                        <!-- Navigation buttons -->
                        <div class="swiper-button-next text-[#137092] hover:text-[#0f5c70]"></div>
                        <div class="swiper-button-prev text-[#137092] hover:text-[#0f5c70]"></div>
                    </div>

                    <!-- Thumbnails Swiper -->
                    <div class="swiper thumbs-swiper rounded-xl mt-2">
                        <div class="swiper-wrapper">
                            @forelse ($tourImages as $image)
                                <div
                                    class="swiper-slide aspect-video cursor-pointer opacity-70 hover:opacity-100 
                                    border-2 border-transparent hover:border-[#137092] 
                                    rounded-lg overflow-hidden w-24 h-16 flex-shrink-0">
                                    <img src="{{ asset($image->image) }}" alt="{{ $image->alt }}"
                                        class="w-full h-full object-cover" />
                                </div>
                            @empty
                                <div class="swiper-slide flex items-center justify-center w-24 h-16 text-gray-400">
                                    No Thumbnails
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Daily Schedule / Itinerary -->
                    @if (!empty($tourPackage->daily_schedule))
                        <div class="mt-12">
                            <h3 class="text-2xl font-bold text-[#137092] mb-6 ">
                                Day-wise Schedule
                            </h3>

                            <div class="space-y-4">
                                @foreach ($tourPackage->daily_schedule as $index => $schedule)
                                    <div x-data="{ open: false }" class="border rounded-lg shadow-sm overflow-hidden">
                                        <!-- Day Header -->
                                        <button @click="open = !open"
                                            class="w-full flex items-center justify-between px-5 py-3 bg-[#137092]/10 hover:bg-[#137092]/20 transition">
                                            <span class="font-semibold text-[#137092]">Day {{ $index + 1 }}</span>
                                            <svg :class="open ? 'rotate-180' : ''"
                                                class="w-5 h-5 text-[#137092] transition-transform duration-300"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>

                                        <!-- Day Content -->
                                        <div x-show="open" x-collapse
                                            class="px-5 py-4 text-gray-700 leading-relaxed bg-white">
                                            {{ $schedule }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right: Package Details -->
                <div class="space-y-6">
                    <div>
                        <h3 class="text-2xl font-semibold text-[#137092]">
                            {{ $tourPackage->title }}
                        </h3>
                        <p class="flex items-center text-gray-600 mt-1">
                            <span class="iconify mr-1 text-xl text-[#137092]" data-icon="mdi:map-marker"></span>
                            {{ $tourPackage->location }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-4 text-gray-600 text-sm">
                        <div class="flex items-center">
                            <span class="iconify mr-1 text-lg" data-icon="mdi:calendar-clock"></span>
                            {{ $tourPackage->duration->name }}
                        </div>
                    </div>

                    <div>
                        <h4 class="text-lg font-semibold mb-2 text-[#137092]">
                            About This Package
                        </h4>
                        <div class="text-gray-700 leading-relaxed">
                            {!! $tourPackage->package_description !!}
                        </div>
                    </div>

                    <!-- Inclusions -->
                    <p class="m-0 font-semibold text-gray-400 flex items-center gap-1">
                        <iconify-icon icon="mdi:check-circle" class="text-[#137092] text-lg"></iconify-icon>
                        Inclusions:
                    </p>
                    <div class="flex flex-wrap justify-center sm:justify-start gap-2">
                        @foreach ($tourPackage->inclusions as $inclusion)
                            <span
                                class="inline-block px-3 py-1 text-sm font-medium  
                                text-[#137092] bg-blue-50 border border-[#137092]/20 
                                rounded-full shadow-sm 
                                hover:bg-[#137092] hover:text-white hover:shadow-md 
                                transition-all duration-200">
                                {{ $inclusion }}
                            </span>
                        @endforeach
                    </div>

                    <!-- Exclusions -->
                    <p class="m-0 font-semibold text-gray-400 flex items-center gap-1">
                        <iconify-icon icon="mdi:cancel" class="text-red-500 text-lg"></iconify-icon>
                        Exclusions:
                    </p>
                    <div class="flex flex-wrap justify-center sm:justify-start gap-2">
                        @foreach ($tourPackage->exclusions as $exclusion)
                            <span
                                class="inline-block px-3 py-1 text-sm font-medium  
                                text-[#137092] bg-blue-50 border border-[#137092]/20 
                                rounded-full shadow-sm 
                                hover:bg-[#137092] hover:text-white hover:shadow-md 
                                transition-all duration-200">
                                {{ $exclusion }}
                            </span>
                        @endforeach
                    </div>

                    <!-- Pricing -->
                    <div class="flex items-center justify-between border-t pt-4">
                        <div>
                            <span class="text-3xl font-bold text-[#FDB71C]">{{ $tourPackage->sale_price }}</span>
                            <span class="text-sm text-[#FDB71C] line-through ml-3">{{ $tourPackage->regular_price }}</span>
                        </div>
                        <span class="text-sm text-gray-500">per person</span>
                    </div>

                    <!-- Book Now Button -->
                    <a href="{{ route('payment.index', $tourPackage->id) }}"
                        class="block w-full text-center bg-gradient-to-r from-[#137092] to-[#0f5c70] text-white font-semibold py-3 rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition-transform duration-300">
                        Book Now
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('front_end_js')
    <script src="//unpkg.com/alpinejs" defer></script>
@endpush
