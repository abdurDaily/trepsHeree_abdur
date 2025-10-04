<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Dashboard </title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}"
        class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

    @stack('backend_css')

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('assets/js/config.js') }}"></script>
</head>

<body>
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
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->

            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="{{ route('home.page') }}" class="flex items-center space-x-2">
                        @if (!empty($footerInfo->logo))
                            <img class="transition-transform duration-300 hover:scale-105"
                                src="{{ asset($footerInfo->logo) }}"
                                style="width: {{ $footerInfo->logo_width ?? 180 }}px; max-width: 100%; height: auto;"
                                alt="{{ $footerInfo->short_description ?? 'Company Logo' }}" />
                        @else
                            <img class="transition-transform duration-300 hover:scale-105"
                                src="{{ asset('frontend/assets/images/logo.webp') }}"
                                style="width: 180px; max-width: 100%; height: auto;" alt="Default Logo" />
                        @endif
                    </a>

                    <a href="javascript:void(0);"
                        class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
                        <i class="bx bx-chevron-left bx-sm align-middle"></i>
                    </a>
                </div>


                <div class="menu-inner-shadow"></div>

                <ul class="menu-inner py-1">

                    <!-- Dashboard - Always visible to authenticated users -->
                    <li class="menu-item {{ Route::is('dashboard.home') ? 'active' : '' }} ">
                        <a href="{{ route('dashboard.home') }}" class="menu-link">
                            <iconify-icon icon="meteor-icons:home" width="18" height="18"></iconify-icon>
                            <div data-i18n="Analytics">&nbsp&nbsp Dashboard</div>
                        </a>
                    </li>

                    <!-- User Management - Only for users with manage users permission -->
                    @can('manage users')
                        <li
                            class="menu-item {{ Route::is('dashboard.roles.permissions') || Route::is('dashboard.users.roles.assignUser') || Route::is('dashboard.users.roles') ? 'active' : '' }}">
                            <a href="{{ route('dashboard.users.roles') }}"
                                class="menu-link d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <iconify-icon icon="fluent-mdl2:permissions" width="18"
                                        height="18"></iconify-icon>
                                    <div data-i18n="Analytics" class="ms-2">Role Permissions</div>
                                </div>
                            </a>
                        </li>
                    @endcan

                    @can('create user')
                        <li
                            class="menu-item {{ Route::is('dashboard.user.add.index') || Route::is('dashboard.user.add.show') ? 'active' : '' }}">
                            <a href="{{ route('dashboard.user.add.index') }}"
                                class="menu-link d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <iconify-icon icon="clarity:users-line" width="20" height="20"></iconify-icon>
                                    <div data-i18n="Analytics" class="ms-2">Add Users</div>
                                </div>
                            </a>
                        </li>
                    @endcan

                    <!-- Blog Management - Show if user has any blog permissions -->
                    @canany(['create blog', 'edit blog', 'delete blog', 'view blog'])
                        <li
                            class="menu-item {{ Route::is('dashboard.categories.index') || Route::is('dashboard.blogs.index') || Route::is('dashboard.blogs.show') ? 'active open' : '' }} ">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <iconify-icon icon="streamline-ultimate:paper-write" width="18"
                                    height="18"></iconify-icon>
                                <div data-i18n="Account Settings ">&nbsp&nbsp Blog's</div>
                            </a>

                            <ul class="menu-sub">
                                @can('create blog')
                                    <li class="menu-item {{ Route::is('dashboard.categories.index') ? 'active' : '' }} ">
                                        <a href="{{ route('dashboard.categories.index') }}" class="menu-link">
                                            <div data-i18n="Account">Add Blog Category</div>
                                        </a>
                                    </li>
                                    <li class="menu-item {{ Route::is('dashboard.blogs.index') ? 'active' : '' }} ">
                                        <a href="{{ route('dashboard.blogs.index') }}" class="menu-link">
                                            <div data-i18n="Account">Add New Blog</div>
                                        </a>
                                    </li>
                                @endcan

                                @can('view blog')
                                    <li class="menu-item {{ Route::is('dashboard.blogs.show') ? 'active' : '' }} ">
                                        <a href="{{ route('dashboard.blogs.show') }}" class="menu-link">
                                            <div data-i18n="Account">All Blog</div>
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </li>
                    @endcanany

                    <!-- Banner Section -->
                    @can('edit banner')
                        <li class="menu-item {{ Route::is('dashboard.banner.edit') ? 'active' : '' }}">
                            <a href="{{ route('dashboard.banner.edit') }}"
                                class="menu-link d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <iconify-icon icon="material-symbols:planner-banner-ad-pt-outline" width="18"
                                        height="18"></iconify-icon>
                                    <div data-i18n="Analytics" class="ms-2"> Banner</div>
                                </div>
                            </a>
                        </li>
                    @endcan

                    <!-- About Section -->
                    @can('edit about')
                        <li class="menu-item {{ Route::is('dashboard.about.edit') ? 'active' : '' }}">
                            <a href="{{ route('dashboard.about.edit') }}"
                                class="menu-link d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <iconify-icon icon="mdi:office-building" width="24"
                                        height="24"></iconify-icon>

                                    <div data-i18n="Analytics" class="ms-2"> About</div>
                                </div>
                            </a>
                        </li>
                    @endcan

                    <!-- Terms Condition Section - Only for admin role -->
                    @role('admin')
                        <li class="menu-item {{ Route::is('dashboard.termsCondition.edit') ? 'active' : '' }}">
                            <a href="{{ route('dashboard.termsCondition.edit') }}"
                                class="menu-link d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <iconify-icon icon="ix:about" width="18" height="18"></iconify-icon>
                                    <div data-i18n="Analytics" class="ms-2"> Terms Condition</div>
                                </div>
                            </a>
                        </li>
                    @endrole

                    <!-- User Messages -->
                    @canany(['create user message', 'edit user message', 'delete user message', 'view user message'])
                        <li class="menu-item {{ Route::is('dashboard.messages.index') ? 'active' : '' }}">
                            <a href="{{ route('dashboard.messages.index') }}"
                                class="menu-link d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <iconify-icon icon="tabler:message" width="18" height="18"></iconify-icon>
                                    <div data-i18n="Analytics" class="ms-2">User Messages</div>
                                </div>
                                @if ($unreadCount > 0)
                                    <span class="badge bg-danger ms-2">{{ $unreadCount }}</span>
                                @endif
                            </a>
                        </li>
                    @endcanany

                    <!-- Orders -->
                    @canany(['create order', 'edit order', 'delete order', 'view order'])
                        <li
                            class="menu-item {{ Route::is('dashboard.orders.index') || Route::is('dashboard.orders.show') ? 'active' : '' }}">
                            <a href="{{ route('dashboard.orders.index') }}"
                                class="menu-link d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <iconify-icon icon="solar:dollar-linear" width="18"
                                        height="18"></iconify-icon>
                                    <span class="ms-2">Orders </span>
                                </div>
                                @if (!empty($pendingOrdersCount) && $pendingOrdersCount > 0)
                                    <span class="badge bg-danger">{{ $pendingOrdersCount }}</span>
                                @endif
                            </a>
                        </li>
                    @endcanany

                    <!-- Tour Package Management -->
                    @canany(['create tour package', 'edit tour package', 'delete tour package', 'view tour package'])
                        <li
                            class="menu-item {{ Route::is('dashboard.tour_package.index') || Route::is('dashboard.tour_package.edit') || Route::is('dashboard.tourimage.show') || Route::is('dashboard.tour_package.list') || Route::is('dashboard.duration.index') || Route::is('dashboard.tourimage.index') || Route::is('dashboard.tourimage.edit') ? 'open active' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <iconify-icon icon="ph:package" width="18" height="18"></iconify-icon>
                                <div data-i18n="Account Settings ">&nbsp&nbsp Tour Package</div>
                            </a>

                            <ul class="menu-sub">
                                @can('create tour package')
                                    <li class="menu-item {{ Route::is('dashboard.duration.index') ? 'active' : '' }} ">
                                        <a href="{{ route('dashboard.duration.index') }}" class="menu-link">
                                            <div data-i18n="Account">Add Duration</div>
                                        </a>
                                    </li>
                                    <li
                                        class="menu-item {{ Route::is('dashboard.tour_package.index') ? 'active' : '' }} ">
                                        <a href="{{ route('dashboard.tour_package.index') }}" class="menu-link">
                                            <div data-i18n="Account">Add new Package</div>
                                        </a>
                                    </li>
                                @endcan

                                @can('view tour package')
                                    <li class="menu-item {{ Route::is('dashboard.tour_package.list') ? 'active' : '' }} ">
                                        <a href="{{ route('dashboard.tour_package.list') }}" class="menu-link">
                                            <div data-i18n="Account">All Package's</div>
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </li>
                    @endcanany

                    <!-- General Settings -->
                    @can('manage settings')
                        <li
                            class="menu-item {{ Route::is('dashboard.footer.social.link') || Route::is('dashboard.footer.tracker.settings') || Route::is('dashboard.footer.seo.settings') || Route::is('dashboard.footer.common.links') || Route::is('dashboard.footer.general.settings') ? 'open active' : '' }}">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <iconify-icon icon="lsicon:setting-outline" width="18" height="18"></iconify-icon>
                                <div data-i18n="Account Settings ">&nbsp&nbsp General Settings</div>
                            </a>

                            <ul class="menu-sub">
                                <li class="menu-item {{ Route::is('dashboard.footer.social.link') ? 'active' : '' }} ">
                                    <a href="{{ route('dashboard.footer.social.link') }}" class="menu-link">
                                        <div data-i18n="Account">Social Links</div>
                                    </a>
                                </li>
                                <li class="menu-item {{ Route::is('dashboard.footer.common.links') ? 'active' : '' }}">
                                    <a href="{{ route('dashboard.footer.common.links') }}" class="menu-link">
                                        <div data-i18n="Notifications">Quick Links</div>
                                    </a>
                                </li>
                                <li
                                    class="menu-item {{ Route::is('dashboard.footer.general.settings') ? 'active' : '' }}">
                                    <a href="{{ route('dashboard.footer.general.settings') }}" class="menu-link">
                                        <div data-i18n="Connections">Header Footer content </div>
                                    </a>
                                </li>
                                <li class="menu-item {{ Route::is('dashboard.footer.seo.settings') ? 'active' : '' }}">
                                    <a href="{{ route('dashboard.footer.seo.settings') }}" class="menu-link">
                                        <div data-i18n="Connections">Seo Settings </div>
                                    </a>
                                </li>
                                <li
                                    class="menu-item {{ Route::is('dashboard.footer.tracker.settings') ? 'active' : '' }}">
                                    <a href="{{ route('dashboard.footer.tracker.settings') }}" class="menu-link">
                                        <div data-i18n="Connections">Tracker Settings </div>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endcan

                    <!-- Visa Processing -->
                    @canany(['create visa application', 'edit visa application', 'delete visa application', 'view visa application'])
                        <li
                            class="menu-item {{ Route::is('dashboard.visa.show') || Route::is('dashboard.visa.index') || Route::is('dashboard.visa.list') || Route::is('dashboard.countries.index') || Route::is('dashboard.visa.edit') ? 'active open' : '' }} ">
                            <a href="javascript:void(0);" class="menu-link menu-toggle">
                                <iconify-icon icon="hugeicons:airplane-01" width="18"
                                    height="18"></iconify-icon>
                                <div data-i18n="Account Settings ">&nbsp&nbsp Visa Processing
                                    @if ($unreadCountVisa > 0)
                                        <span class="badge bg-danger ms-2">{{ $unreadCountVisa }}</span>
                                    @endif
                                </div>
                            </a>

                            <ul class="menu-sub">
                                @can('create visa application')
                                    <li class="menu-item {{ Route::is('dashboard.countries.index') ? 'active' : '' }} ">
                                        <a href="{{ route('dashboard.countries.index') }}" class="menu-link">
                                            <div data-i18n="Account">Add Country </div>
                                        </a>
                                    </li>
                                    <li class="menu-item {{ Route::is('dashboard.visa.index') ? 'active' : '' }} ">
                                        <a href="{{ route('dashboard.visa.index') }}" class="menu-link">
                                            <div data-i18n="Account"> Add Visa Info</div>
                                        </a>
                                    </li>
                                @endcan

                                @can('view visa application')
                                    <li class="menu-item {{ Route::is('dashboard.visa.list') ? 'active' : '' }} ">
                                        <a href="{{ route('dashboard.visa.list') }}" class="menu-link">
                                            <div data-i18n="Account">List Visa Info </div>
                                        </a>
                                    </li>
                                    <li class="menu-item {{ Route::is('dashboard.visa.show') ? 'active' : '' }} ">
                                        <a href="{{ route('dashboard.visa.show') }}" class="menu-link">
                                            <div data-i18n="Account">Applicants member </div>
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </li>
                    @endcanany

                    <!-- Limited access for inactive users -->
                    @if (Auth::user()->status == 0)
                        <li class="menu-item">
                            <div class="menu-link text-muted">
                                <iconify-icon icon="mdi:account-alert" width="18" height="18"></iconify-icon>
                                <div data-i18n="Analytics">&nbsp&nbsp Limited Access</div>
                            </div>
                        </li>
                    @endif

                </ul>
            </aside>
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->

                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
                    id="layout-navbar">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="bx bx-menu bx-sm"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <!-- Search -->
                        <div class="navbar-nav align-items-center">
                            <div class="nav-item d-flex align-items-center">
                                <i class="bx bx-search fs-4 lh-0"></i>
                                <input type="text" class="form-control border-0 shadow-none"
                                    placeholder="Search..." aria-label="Search..." />
                            </div>
                        </div>
                        <!-- /Search -->

                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- User -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);"
                                    data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <img src="{{ Auth::user()->profile_image
                                            ? asset('storage/' . Auth::user()->profile_image)
                                            : 'https://api.dicebear.com/9.x/initials/svg?seed=' . urlencode(Auth::user()->name) }}"
                                            alt="User Avatar" class="w-px-40 h-auto rounded-circle" />
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3 align-items-center">
                                                    <div class="avatar avatar-online">
                                                        <img src="{{ Auth::user()->profile_image
                                                            ? asset('storage/' . Auth::user()->profile_image)
                                                            : 'https://api.dicebear.com/9.x/initials/svg?seed=' . urlencode(Auth::user()->name) }}"
                                                            alt="User Avatar" class="w-px-40 h-auto rounded-circle" />
                                                    </div>

                                                </div>
                                                <div class="flex-grow-1">
                                                    <span
                                                        class="fw-semibold mt-2 d-block">{{ Auth::user()->name }}</span>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('dashboard.profile.edit') }}">
                                            <i class="bx bx-user me-2"></i>
                                            <span class="align-middle">My Profile </span>
                                        </a>
                                    </li>

                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="bx bx-power-off me-2"></i>
                                                <span class="align-middle">Log Out</span>
                                            </button>
                                        </form>
                                    </li>

                                </ul>
                            </li>

                            <!--/ User -->

                        </ul>
                    </div>
                </nav>

                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->

                    <div class="container-xxl flex-grow-1 container-p-y">

                        <div class="row">
                            @yield('backend_contains')
                        </div>
                    </div>
                    <!-- / Content -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>

    <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('assets/js/dashboards-analytics.js') }}"></script>

    <script src="https://code.iconify.design/iconify-icon/3.0.0/iconify-icon.min.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    @stack('backend_js')
</body>

</html>