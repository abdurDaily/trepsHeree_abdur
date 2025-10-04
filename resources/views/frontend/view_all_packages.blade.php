@extends('frontend.layout')

@section('frontend-layout')
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Heading -->
            <div class="text-center mb-16">
                <h2 class="text-2xl md:text-5xl font-bold mb-4">
                    Travel <span class="text-[#FDB71C]">Packages</span>
                </h2>
                <p class="text-base text-gray-600 max-w-2xl mx-auto">
                    Discover our most popular destinations with carefully crafted itineraries designed to create
                    unforgettable memories.
                </p>
            </div>
            @if ($tourPackages->count())
                <!-- Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-start">

                    @forelse ($tourPackages as $tourPackage)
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
                            <div class="p-5 space-y-4 text-center sm:text-left flex flex-col flex-grow">
                                <div>
                                    <h3
                                        class="text-2xl font-bold text-gray-800 mb-3 group-hover:text-orange-500 transition">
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
                                        <span
                                            class="text-2xl font-bold text-[#FDB71C]">{{ $tourPackage->sale_price }}</span>
                                        <span
                                            class="text-sm text-[#FDB71C] line-through ml-2">{{ $tourPackage->regular_price }}</span>
                                    </div>
                                    <span class="text-xs text-gray-500">per person</span>
                                </div>

                                <a href="{{ route('fontend.package.details', $tourPackage->id) }}"
                                    class="w-full inline-flex items-center justify-center gap-2 bg-orange-500  group-hover:bg-[#137092] group-hover:bg text-white font-semibold rounded-xl py-3 ">
                                    View Details
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                        <!-- Card End -->
                    @empty
                        <h5>No Tour package found.</h5>
                    @endforelse

                </div>
                {{-- Pagination --}}
                @if (method_exists($tourPackages, 'links'))
                    <div class="mt-8">
                        {{ $tourPackages->links('vendor.pagination.tailwind') }}
                    </div>
                @endif
            @endif

        </div>
    </section>
@endsection
