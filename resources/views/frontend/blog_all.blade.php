@extends('frontend.layout')
@section('frontend-layout')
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
                @forelse ($blogs as $blog)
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
                                    <iconify-icon icon="lets-icons:view-light" width="18" height="18"></iconify-icon>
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
                                class="w-full inline-flex items-center justify-center gap-2 bg-orange-500 group-hover:bg-[#137092] text-white font-semibold rounded-xl py-3 hover:bg-orange-600 transition">
                                Read More
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-10">
                        <div class="bg-yellow-100 text-yellow-800 px-6 py-4 rounded-lg inline-block">
                            No blogs available at the moment.
                        </div>
                    </div>
                @endforelse
            </div>


            <!-- Pagination -->
            @if ($blogs->hasPages())
                <div class="mt-12 flex justify-center">
                    {{ $blogs->onEachSide(1)->links('vendor.pagination.tailwind') }}
                </div>
            @endif

        </div>
    </section>
@endsection
