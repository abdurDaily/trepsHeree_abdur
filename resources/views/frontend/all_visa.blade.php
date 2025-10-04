@extends('frontend.layout')

@section('frontend-layout')
    <section class="py-12 bg-gray-50">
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

            @if ($visas->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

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
                            <div class="p-5 space-y-4 text-center sm:text-left flex flex-col flex-grow">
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
                                    class="w-full inline-flex items-center justify-center gap-2 bg-orange-500  group-hover:bg-[#137092] text-white font-semibold rounded-xl py-3 ">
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
                        <h5>No Tour visa found.</h5>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if (method_exists($visas, 'links'))
                    <div class="mt-8">
                        {{ $visas->links('vendor.pagination.tailwind') }}
                    </div>
                @endif
            @else
                <p class="text-gray-500 text-center mt-8">No visas found.</p>
            @endif
        </div>
    </section>
@endsection
