<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>{{ $meta->meta_title }}</title>
    <meta name="description" content="{{ $meta->meta_description }}">
    <meta name="keywords" content="{{ $meta->meta_keywords }}">
    <meta name="author" content="{{ $meta->meta_author }}">
    <link rel="canonical" href="{{ $meta->canonical_url }}">
    <meta name="robots" content="{{ $meta->robots_directives }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="{{ $meta->og_title }}">
    <meta property="og:description" content="{{ $meta->og_description }}">
    <meta property="og:site_name" content="{{ $meta->og_site_name }}">
    <meta property="og:type" content="{{ $meta->og_type }}">
    <meta property="og:url" content="{{ $meta->og_url }}">
    @if (!empty($meta->og_image_path))
        <meta property="og:image" content="{{ asset($meta->og_image_path) }}">
    @endif

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="{{ $meta->twitter_card }}">
    <meta name="twitter:title" content="{{ $meta->twitter_title }}">
    <meta name="twitter:description" content="{{ $meta->twitter_description }}">
    @if (!empty($meta->twitter_image_path))
        <meta name="twitter:image" content="{{ asset($meta->twitter_image_path) }}">
    @endif

    <!-- Critical CSS (Inline) -->
    <style>
        /* Critical styles to prevent FOUC */
        #main-content {
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }

        #main-content.loaded {
            opacity: 1;
        }

        #preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        #preloader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .spinner {
            width: 64px;
            height: 64px;
            border: 4px solid #FDB71C;
            border-top: 4px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Basic layout styles to prevent layout shift */
        body {
            margin: 0;
            font-family: system-ui, -apple-system, sans-serif;
        }

        nav {
            position: sticky;
            top: 0;
            background: white;
            z-index: 50;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }
    </style>

    <!-- Preload critical resources -->
    <link rel="preload" href="{{ asset('frontend/assets/css/style.css') }}" as="style">
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" as="style">
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" as="style">

    <!-- Non-critical CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/style.css') }}" />

    <!-- Google Tag Manager -->
    @if (!empty($tracker->google_tag_manager_id))
        <script>
            (function(w, d, s, l, i) {
                w[l] = w[l] || [];
                w[l].push({
                    'gtm.start': new Date().getTime(),
                    event: 'gtm.js'
                });
                var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s),
                    dl = l != 'dataLayer' ? '&l=' + l : '';
                j.async = true;
                j.src =
                    'https://www.googletagmanager.com/gtm.js?id={{ $tracker->google_tag_manager_id }}' + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', '{{ $tracker->google_tag_manager_id }}');
        </script>
    @endif

    <!-- Facebook Pixel -->
    @if (!empty($tracker->fb_dataset_id) && !empty($tracker->fb_access_token))
        <script>
            const fbDatasetId = "{{ $tracker->fb_dataset_id }}";
            const fbAccessToken = "{{ $tracker->fb_access_token }}";
            // FB Pixel init code here
        </script>
    @endif

    @stack('frontend_head')
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    @if (!empty($tracker->google_tag_manager_id))
        <noscript>
            <iframe src="https://www.googletagmanager.com/ns.html?id={{ $tracker->google_tag_manager_id }}"
                height="0" width="0" style="display:none;visibility:hidden"></iframe>
        </noscript>
    @endif

    <!-- PRELOADER -->
    <div id="preloader">
        <div class="spinner"></div>
    </div>

    <!-- MAIN CONTENT -->
    <div id="main-content">
        @php
            use App\Models\FooterInfo;
            use App\Models\FooterSocial;
            use App\Models\FooterCommonLink;

            $footerInfo = FooterInfo::first();
            $footerSocial = FooterSocial::first();
            $footerLinks = FooterCommonLink::first()?->links ?? [];
            $socials = [
                'facebook',
                'twitter',
                'instagram',
                'linkedin',
                'youtube',
                'pinterest',
                'tiktok',
                'snapchat',
                'github',
                'reddit',
            ];
        @endphp

        <!-- NAVIGATION -->
        <nav class="bg-white sticky top-0 z-50">
            <div class="container mx-auto">
                <div class="px-6 md:px-0 py-3 flex items-center justify-between">
                    <!-- Logo -->
                    <a href="{{ route('home.page') }}" class="flex items-center space-x-2">
                        @if (!empty($footerInfo->logo))
                            <img class="transition-transform duration-300 hover:scale-105"
                                src="{{ asset($footerInfo->logo) }}"
                                style="width: {{ $footerInfo->logo_width ?? 180 }}px"
                                alt="{{ $footerInfo->short_description ?? 'Company Logo' }}" />
                        @else
                            <img class="w-[180px]" src="{{ asset('frontend/assets/images/logo.webp') }}"
                                alt="Logo" />
                        @endif
                    </a>

                    <!-- Desktop Navigation -->
                    <div class="hidden md:flex items-center space-x-6 ml-auto">
                        @php
                            $currentPath = request()->path();
                        @endphp

                        <a href="{{ route('home.page') }}"
                            class="{{ $currentPath == '/' ? 'text-[#FDB71C] font-medium' : 'text-gray-700' }} hover:text-[#FDB71C] transition-colors duration-200">
                            Home
                        </a>
                        <a href="{{ route('fontend.about') }}"
                            class="{{ str_contains($currentPath, 'about') ? 'text-[#FDB71C] font-medium' : 'text-gray-700' }} hover:text-[#FDB71C] transition-colors duration-200">
                            About
                        </a>
                        <a href="{{ route('fontend.visa') }}"
                            class="{{ str_contains($currentPath, 'visa') ? 'text-[#FDB71C] font-medium' : 'text-gray-700' }} hover:text-[#FDB71C] transition-colors duration-200">
                            Visa
                        </a>
                        <a href="{{ route('fontend.package') }}"
                            class="{{ str_contains($currentPath, 'package') ? 'text-[#FDB71C] font-medium' : 'text-gray-700' }} hover:text-[#FDB71C] transition-colors duration-200">
                            Package
                        </a>
                        <a href="{{ route('fontend.blogs') }}"
                            class="{{ str_contains($currentPath, 'blog') ? 'text-[#FDB71C] font-medium' : 'text-gray-700' }} hover:text-[#FDB71C] transition-colors duration-200">
                            Blog
                        </a>
                        <a href="{{ route('fontend.contact') }}"
                            class="{{ str_contains($currentPath, 'contact') ? 'text-[#FDB71C] font-medium' : 'text-gray-700' }} hover:text-[#FDB71C] transition-colors duration-200">
                            Contact
                        </a>

                        <a href="{{ route('fontend.login') }}"
                            class="bg-[#FDB71C] text-white hover:bg-[#e0a513] px-4 py-2 rounded-full font-medium shadow-sm transition-all duration-300">
                            Login
                        </a>
                    </div>

                    <button id="mobileMenuBtn"
                        class="md:hidden flex items-center justify-center h-12 w-12 text-3xl z-50 border border-gray-500 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-menu-icon lucide-menu text-gray-950 ">
                            <path d="M4 5h16" />
                            <path d="M4 12h16" />
                            <path d="M4 19h16" />
                        </svg>
                    </button>
                </div>

                <!-- Mobile Sidebar -->
                <div id="overlay"
                    class="fixed inset-0 bg-black bg-opacity-60 hidden z-40 transition-opacity duration-300 ease-in-out">
                </div>

                <div id="mobileSidebar"
                    class="fixed top-0 left-0 h-full w-72 bg-white shadow-lg transform -translate-x-full transition-transform duration-300 ease-in-out z-50 px-6 py-6 space-y-4 md:hidden">
                    <!-- Close Button with SVG (Consistent with menu button) -->
                    <div class="flex justify-between items-center w-full mb-4">
                        <!-- Logo -->
                        <a href="{{ route('home.page') }}" class="flex items-center space-x-2">
                            @if (!empty($footerInfo->logo))
                                <img class="transition-transform duration-300 hover:scale-105"
                                    src="{{ asset($footerInfo->logo) }}"
                                    style="width: {{ $footerInfo->logo_width ?? 160 }}px"
                                    alt="{{ $footerInfo->short_description ?? 'Company Logo' }}" />
                            @else
                                <img class="w-[160px]" src="{{ asset('frontend/assets/images/logo.webp') }}"
                                    alt="Logo" />
                            @endif
                        </a>
                        <button id="closeSidebar"
                            class="text-2xl text-gray-600 hover:text-gray-800 transition-colors duration-200 p-2">
                            <!-- SVG Close Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Mobile Navigation Links with Active States -->
                    @php
                        $currentPath = request()->path();
                    @endphp

                    <a href="{{ route('home.page') }}"
                        class="mobile-link block py-2 {{ $currentPath == '/' ? 'text-[#FDB71C] font-medium' : 'text-gray-700' }} hover:text-[#FDB71C] transition-colors duration-200">
                        Home
                    </a>
                    <a href="{{ route('fontend.about') }}"
                        class="mobile-link block py-2 {{ str_contains($currentPath, 'about') ? 'text-[#FDB71C] font-medium' : 'text-gray-700' }} hover:text-[#FDB71C] transition-colors duration-200">
                        About
                    </a>
                    <a href="{{ route('fontend.visa') }}"
                        class="mobile-link block py-2 {{ str_contains($currentPath, 'visa') ? 'text-[#FDB71C] font-medium' : 'text-gray-700' }} hover:text-[#FDB71C] transition-colors duration-200">
                        Visa
                    </a>
                    <a href="{{ route('fontend.package') }}"
                        class="mobile-link block py-2 {{ str_contains($currentPath, 'package') ? 'text-[#FDB71C] font-medium' : 'text-gray-700' }} hover:text-[#FDB71C] transition-colors duration-200">
                        Package
                    </a>
                    <a href="{{ route('fontend.blogs') }}"
                        class="mobile-link block py-2 {{ str_contains($currentPath, 'blog') ? 'text-[#FDB71C] font-medium' : 'text-gray-700' }} hover:text-[#FDB71C] transition-colors duration-200">
                        Blogs
                    </a>
                    <a href="{{ route('fontend.contact') }}"
                        class="mobile-link block py-2 {{ str_contains($currentPath, 'contact') ? 'text-[#FDB71C] font-medium' : 'text-gray-700' }} hover:text-[#FDB71C] transition-colors duration-200">
                        Contact
                    </a>

                    <div class="mt-4 flex flex-wrap gap-3 justify-start">
                        <a href="{{ route('fontend.login') }}"
                            class="mobile-link flex-1 text-center bg-[#FDB71C] text-white hover:bg-[#e0a513] px-4 py-2 rounded-full font-medium shadow-md hover:shadow-lg transition duration-300 ease-in-out transform hover:scale-105 min-w-[100px]">
                            Login
                        </a>
                    </div>
                </div>
            </div>
        </nav>
        <!-- NAVIGATION END -->

        @yield('frontend-layout')

        <!-- FOOTER -->
        <footer class="bg-gradient-to-br from-[#FFF8E1] to-white backdrop-blur-md">
            <!-- Your footer content remains the same -->
            <div class="container mx-auto px-4 py-16">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                    <!-- Company Info -->
                    <div class="space-y-4">
                        <a href="{{ url('/') }}" class="flex items-center space-x-2">
                            @if (!empty($footerInfo->logo))
                                <img class="transition-transform duration-300 hover:scale-105"
                                    src="{{ asset($footerInfo->logo) }}"
                                    style="width: {{ $footerInfo->logo_width ?? 200 }}px"
                                    alt="{{ $footerInfo->short_description ?? 'Company Logo' }}" />
                            @else
                                <img class="w-[180px]" src="{{ asset('frontend/assets/images/logo.webp') }}"
                                    alt="Logo" />
                            @endif
                        </a>
                        <p class="text-gray-700 leading-relaxed">
                            {{ $footerInfo->short_description ?? 'TripsHere – Making every journey unforgettable and trustworthy' }}
                        </p>
                        <div class="flex flex-wrap gap-3">
                            @foreach ($socials as $social)
                                @if (!empty($footerSocial?->$social))
                                    <a href="{{ $footerSocial->$social }}" target="_blank"
                                        class="w-10 h-10 flex items-center justify-center rounded-full bg-white shadow hover:bg-[#FDE4A9] transition hover:scale-110">
                                        <iconify-icon icon="mdi:{{ $social }}"
                                            class="text-xl text-[#FDB71C]"></iconify-icon>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="space-y-4">
                        <h3 class="text-xl font-semibold text-[#FDB71C]">Quick Links</h3>
                        <ul class="space-y-2 text-gray-700">
                            @forelse ($footerLinks as $link)
                                <li>
                                    <a href="{{ $link['url'] }}"
                                        class="hover:text-[#FDB71C] transition duration-300 hover:translate-x-1 inline-block">
                                        {{ $link['title'] }}
                                    </a>
                                </li>
                            @empty
                                <li>
                                    <a href="#"
                                        class="hover:text-[#FDB71C] transition duration-300 hover:translate-x-1 inline-block">Home</a>
                                </li>
                            @endforelse
                        </ul>
                    </div>

                    <!-- Our Company -->
                    <div class="space-y-4">
                        <h3 class="text-xl font-semibold text-[#FDB71C]">Our Company</h3>
                        <ul class="space-y-2 text-gray-700">
                            @if (!empty($footerInfo->our_company) && is_array($footerInfo->our_company))
                                @foreach ($footerInfo->our_company as $item)
                                    <li>
                                        <a class="hover:text-[#FDB71C] transition duration-300 hover:translate-x-1 inline-block"
                                            href="{{ $item['link'] ?? '#' }}" target="_blank">
                                            {{ $item['title'] ?? 'Link' }}
                                        </a>
                                    </li>
                                @endforeach
                            @else
                                <li><a href="#" class="hover:text-[#FDB71C]">About Us</a></li>
                                <li><a href="#" class="hover:text-[#FDB71C]">Careers</a></li>
                                <li><a href="#" class="hover:text-[#FDB71C]">Contact</a></li>
                            @endif
                        </ul>
                    </div>

                    <!-- Newsletter -->
                    <div class="space-y-4">
                        <h3 class="text-xl font-semibold text-[#FDB71C]">Stay Updated</h3>
                        <p class="text-gray-700">
                            {{ $footerInfo->stay_updated_description ?? 'Subscribe to our newsletter for latest travel deals.' }}
                        </p>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="border-t border-[#FDE4A9] mt-12 pt-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center md:text-left text-gray-700">
                        @if (!empty($footerInfo->emails) && is_array($footerInfo->emails))
                            <div class="flex flex-col items-start space-y-2">
                                @foreach ($footerInfo->emails as $email)
                                    <div class="flex items-center space-x-2">
                                        <iconify-icon icon="mdi:email"
                                            class="text-[#FDB71C] text-xl animate-pulse"></iconify-icon>
                                        <a href="mailto:{{ $email }}">{{ $email }}</a>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if (!empty($footerInfo->contact_numbers) && is_array($footerInfo->contact_numbers))
                            <div class="flex flex-col items-start md:items-center space-y-2">
                                @foreach ($footerInfo->contact_numbers as $number)
                                    <div class="flex items-center justify-start md:justify-center space-x-2">
                                        <iconify-icon icon="mdi:phone"
                                            class="text-[#FDB71C] text-xl animate-pulse"></iconify-icon>
                                        <a href="tel:{{ $number }}">{{ $number }}</a>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="flex items-center md:justify-center justify-start space-x-2">
                            <iconify-icon icon="mdi:map-marker"
                                class="text-[#FDB71C] text-xl animate-pulse"></iconify-icon>
                            <address>{{ $footerInfo->location ?? '123 Travel Street, City' }}</address>
                        </div>
                    </div>
                </div>

                <!-- Copyright -->
                <div class="border-t border-[#FDE4A9] mt-8 pt-6 text-center text-sm text-gray-600">
                    <div class="grid grid-cols-3 gap-1 md:gap-4 mx-auto">
                        <div class="col-span-3 md:col-span-1">
                            <b>© 2025</b> All Rights Reserved by <b>TripHeree</b>
                        </div>
                        <div class="col-span-3 md:col-span-1">
                            <a href="{{ route('fontend.terms') }}" class="hover:text-[#FDB71C]">Terms &
                                Conditions</a>
                        </div>
                        <div class="col-span-3 md:col-span-1">
                            <b>Develop by:</b>
                            <a href="https://mustamirun.agency/" class="hover:text-[#FDB71C]">Mustamirun Agency</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- FOOTER END -->

        @if (!empty($footerInfo->whatsapp_number))
            <div class="whatsapp fixed bottom-8 right-4 z-50 animate-bounce">
                <a href="https://wa.me/{{ $footerInfo->whatsapp_number }}?text={{ urlencode($footerInfo->whatsapp_message ?? 'Hello, I want to know more about your services') }}"
                    target="_blank" rel="noopener noreferrer">
                    <img class="w-[50px] drop-shadow-lg transition-transform duration-300 hover:scale-110"
                        src="{{ asset('frontend/assets/images/whatsapp.png') }}" alt="WhatsApp" />
                </a>
            </div>
        @endif
    </div>

    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.iconify.design/2/2.1.2/iconify.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    @stack('front_end_js')

    <script src="{{ asset('frontend/assets/js/app.js') }}"></script>

    <!-- Improved loading script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Show main content with fade in
            const mainContent = document.getElementById('main-content');
            const preloader = document.getElementById('preloader');

            // Wait for all critical resources to load
            window.addEventListener('load', function() {
                setTimeout(function() {
                    mainContent.classList.add('loaded');
                    preloader.classList.add('hidden');

                    // Remove preloader from DOM after animation
                    setTimeout(function() {
                        preloader.remove();
                    }, 500);
                }, 300);
            });

            // Fallback: if page takes too long, still show content
            setTimeout(function() {
                mainContent.classList.add('loaded');
                preloader.classList.add('hidden');
            }, 3000);
        });
    </script>
</body>

</html>
