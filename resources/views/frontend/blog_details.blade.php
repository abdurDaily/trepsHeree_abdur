@extends('frontend.layout')
@section('frontend-layout')

    <section class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 lg:grid-cols-10 gap-16">
        <!-- Blog Details (70%) -->
        <article class="prose prose-lg max-w-none lg:col-span-7">
            <h1 class="text-4xl mb-6 text-gray-800 ext-2xl font-bold transition">
                {{ $blog->title }}
            </h1>

            <!-- Published Date + Views -->
            <p class="text-gray-500 mb-8 uppercase tracking-wider font-semibold text-sm">
                Published on {{ $blog->created_at->format('F d, Y') }} |
                Views: {{ $blog->views ?? 0 }}
            </p>

            <div class="w-full aspect-video overflow-hidden rounded-xl">
                @if ($blog->image && file_exists(public_path('uploads/blogs/' . $blog->image)))
                    <img src="{{ asset('uploads/blogs/' . $blog->image) }}" alt="{{ $blog->title }}"
                        class=" mb-10 w-full object-cover max-h-auto shadow-lg" loading="lazy" />
                @else
                    <img src="{{ asset('images/upload.webp') }}" alt="{{ $blog->title }}"
                        class=" mb-10 w-full object-cover max-h-96 shadow-lg" loading="lazy" />
                @endif
            </div>

            <div class="leading-relaxed text-xl text-gray-700 my-10">
                {!! $blog->content !!}
            </div>
        </article>

        <!-- Sidebar: Relevant Blogs + Categories (30%) -->
        <aside class="lg:col-span-3 flex flex-col space-y-10">
            <!-- Relevant Blogs -->
            <div>
                <h2 class="text-2xl font-semibold mb-8 text-gray-900 border-b border-gray-200 pb-4">
                    Relevant Blogs
                </h2>

                @forelse($relatedBlogs as $related)
                    <a href="{{ route('fontend.blog.details', $related->slug) }}"
                        class="flex items-center space-x-5 group hover:bg-gray-50 rounded-2xl p-4 transition-shadow shadow-sm hover:shadow-lg">
                        <img src="{{ $related->image ? asset('uploads/blogs/' . $related->image) : asset('images/upload.webp') }}"
                            alt="{{ $related->title }}"
                            class="rounded-xl object-cover w-32 h-20 flex-shrink-0 transition-transform duration-300 group-hover:scale-105 shadow-md"
                            loading="lazy" />
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 group-hover:text-orange-500 transition-colors">
                                {{ $related->title }}
                            </h3>
                            <time class="text-gray-400 text-sm tracking-wide">
                                {{ $related->created_at->format('F d, Y') }}
                            </time>
                        </div>
                    </a>
                @empty
                    <p class="text-gray-500">No related blogs found.</p>
                @endforelse
            </div>

            <!-- Categories -->
            <div class="mt-auto pt-10 border-t border-gray-200">
                <h3 class="text-2xl font-semibold mb-6 text-gray-900">
                    Categories
                </h3>
                <ul class="flex flex-wrap gap-3">
                    @foreach ($categories as $category)
                        @if ($category->status)
                            <li>
                                <a href="{{ route('fontend.blogs.byCategory', $category->slug) }}"
                                    class="inline-block px-4 py-2 bg-orange-100 text-orange-700 rounded-full hover:bg-orange-200 transition">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </aside>
    </section>

    @push('frontend_head')
        {{-- Blog SEO --}}
        <title>{{ $blog->meta_title ?? $blog->title }}</title>
        <meta name="description" content="{{ $blog->meta_description ?? Str::limit(strip_tags($blog->content), 160) }}">
        <meta name="keywords" content="{{ $blog->meta_keywords ?? '' }}">

        {{-- Category SEO (if blog has a category) --}}
        @if ($blog->category)
            <meta name="category-title" content="{{ $blog->category->name }}">
            <meta name="category-description"
                content="{{ $blog->category->meta_description ?? 'Latest blogs in ' . $blog->category->name }}">
            <meta name="category-keywords" content="{{ $blog->category->meta_keywords ?? '' }}">
        @endif
    @endpush

@endsection
