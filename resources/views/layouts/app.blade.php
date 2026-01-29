<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="@yield('meta_description', 'MG Events - Pakistan\'s Premier Event Management Company. Corporate Events, Weddings, Catering Services in Karachi, Lahore & Islamabad.')">
    <meta name="keywords"
        content="@yield('meta_keywords', 'event management pakistan, wedding planner karachi, corporate events lahore, event organizers islamabad')">

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('og_title', 'MG Events - Premier Event Management Company Pakistan')">
    <meta property="og:description"
        content="@yield('og_description', 'Transform your events into unforgettable experiences with MG Events.')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-image.jpg'))">
    <meta property="og:type" content="website">

    <title>@yield('title', 'MG Events - Premier Event Management Company Pakistan')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/color-scheme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
    <link rel="stylesheet" href="{{ asset('css/enhancements.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mobile-responsive.css') }}">

    @stack('styles')
</head>

<body>
    <!-- Header -->
    <header class="header" id="header">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="container">
                <div class="top-bar-content">
                    <div class="top-bar-left">
                        <a href="tel:{{ $site_settings['phone'] ?? '+923001234567' }}" class="top-bar-link">
                            <i class="fas fa-phone"></i>
                            <span>{{ $site_settings['phone'] ?? '+92 300 1234567' }}</span>
                        </a>
                        <a href="mailto:{{ $site_settings['email'] ?? 'info@mgevents.pk' }}" class="top-bar-link">
                            <i class="fas fa-envelope"></i>
                            <span>{{ $site_settings['email'] ?? 'info@mgevents.pk' }}</span>
                        </a>
                    </div>
                    <div class="top-bar-right">
                        @if(!empty($site_settings['facebook']))
                            <a href="{{ $site_settings['facebook'] }}" class="social-link"><i
                                    class="fab fa-facebook-f"></i></a>
                        @endif
                        @if(!empty($site_settings['instagram']))
                            <a href="{{ $site_settings['instagram'] }}" class="social-link"><i
                                    class="fab fa-instagram"></i></a>
                        @endif
                        @if(!empty($site_settings['linkedin']))
                            <a href="{{ $site_settings['linkedin'] }}" class="social-link"><i
                                    class="fab fa-linkedin-in"></i></a>
                        @endif
                        @if(!empty($site_settings['twitter']))
                            <a href="{{ $site_settings['twitter'] }}" class="social-link"><i class="fab fa-twitter"></i></a>
                            <!-- Assuming youtube/twitter icon swap or generic -->
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Navigation -->
        <nav class="navbar">
            <div class="container">
                <div class="navbar-content">
                    <!-- Logo -->
                    <a href="{{ route('home') }}" class="logo">
                        @if(!empty($site_settings['logo']))
                            <img src="{{ asset($site_settings['logo']) }}"
                                alt="{{ $site_settings['site_name'] ?? 'MG Events' }}" style="height: 50px; width: auto;">
                        @else
                            <span class="logo-text">MG</span>
                            <span class="logo-subtext">EVENTS</span>
                        @endif
                    </a>

                    <!-- Desktop Menu -->
                    <ul class="nav-menu" id="navMenu">
                        <li class="nav-item">
                            <a href="{{ route('home') }}"
                                class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('about') }}"
                                class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About Us</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link">
                                Services <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a href="{{ route('services.corporate') }}">Corporate Events</a></li>
                                <li><a href="{{ route('services.wedding') }}">Wedding Planning</a></li>
                                <li><a href="{{ route('services.catering') }}">Catering Services</a></li>
                                <li><a href="{{ route('services.social') }}">Social Events</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('portfolio') }}"
                                class="nav-link {{ request()->routeIs('portfolio') ? 'active' : '' }}">Portfolio</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('blog') }}"
                                class="nav-link {{ request()->routeIs('blog*') ? 'active' : '' }}">Blog</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('contact') }}"
                                class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                        </li>
                    </ul>

                    <!-- CTA Button -->
                    <a href="{{ route('quote') }}" class="btn btn-primary">Get a Quote</a>

                    <!-- Mobile Menu Toggle -->
                    <button class="mobile-toggle" id="mobileToggle">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-main">
            <div class="container">
                <div class="footer-grid">
                    <!-- Company Info -->
                    <div class="footer-col">
                        <div class="footer-logo">
                            <span class="logo-text">MG</span>
                            <span class="logo-subtext">EVENTS</span>
                        </div>
                        <p class="footer-desc">
                            {{ $site_settings['footer_text'] ?? "Pakistan's premier event management company, creating unforgettable experiences for corporate events, weddings, and celebrations across Karachi, Lahore, and Islamabad." }}
                        </p>
                        <div class="footer-social">
                            @if(!empty($site_settings['facebook']))
                                <a href="{{ $site_settings['facebook'] }}" class="footer-social-link"><i
                                        class="fab fa-facebook-f"></i></a>
                            @endif
                            @if(!empty($site_settings['instagram']))
                                <a href="{{ $site_settings['instagram'] }}" class="footer-social-link"><i
                                        class="fab fa-instagram"></i></a>
                            @endif
                            @if(!empty($site_settings['linkedin']))
                                <a href="{{ $site_settings['linkedin'] }}" class="footer-social-link"><i
                                        class="fab fa-linkedin-in"></i></a>
                            @endif
                            @if(!empty($site_settings['twitter']))
                                <a href="{{ $site_settings['twitter'] }}" class="footer-social-link"><i
                                        class="fab fa-twitter"></i></a>
                            @endif
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div class="footer-col">
                        <h3 class="footer-title">Quick Links</h3>
                        <ul class="footer-links">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li><a href="{{ route('portfolio') }}">Portfolio</a></li>
                            <li><a href="{{ route('blog') }}">Blog</a></li>
                            <li><a href="{{ route('contact') }}">Contact Us</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                        </ul>
                    </div>

                    <!-- Services -->
                    <div class="footer-col">
                        <h3 class="footer-title">Our Services</h3>
                        <ul class="footer-links">
                            <li><a href="{{ route('services.corporate') }}">Corporate Events</a></li>
                            <li><a href="{{ route('services.wedding') }}">Wedding Planning</a></li>
                            <li><a href="{{ route('services.catering') }}">Catering Services</a></li>
                            <li><a href="{{ route('services.social') }}">Social Events</a></li>
                            <li><a href="#">Event Decoration</a></li>
                            <li><a href="#">Venue Booking</a></li>
                        </ul>
                    </div>

                    <!-- Contact Info -->
                    <div class="footer-col">
                        <h3 class="footer-title">Contact Us</h3>
                        <ul class="footer-contact">
                            <li>
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Office Address</strong>
                                    <p>{!! nl2br(e($site_settings['address'] ?? 'DHA Phase 5, Karachi, Pakistan')) !!}
                                    </p>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Phone</strong>
                                    <p>
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site_settings['phone'] ?? '+923001234567') }}"
                                            style="color: inherit; text-decoration: none; transition: color 0.3s;">
                                            {{ $site_settings['phone'] ?? '+92 300 1234567' }}
                                        </a>
                                    </p>
                                </div>
                            </li>
                            <li>
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong>Email</strong>
                                    <p>
                                        <a href="mailto:{{ $site_settings['email'] ?? 'info@mgevents.pk' }}"
                                            style="color: inherit; text-decoration: none; transition: color 0.3s;">
                                            {{ $site_settings['email'] ?? 'info@mgevents.pk' }}
                                        </a>
                                    </p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-content">
                    <p>&copy; {{ date('Y') }} {{ $site_settings['site_name'] ?? 'MG Events' }}. All rights reserved.</p>
                    <p>Designed with <i class="fas fa-heart"></i> for unforgettable moments</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button class="scroll-top" id="scrollTop">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/{{ $site_settings['whatsapp'] ?? '923001234567' }}" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Scripts -->
    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>

</html>