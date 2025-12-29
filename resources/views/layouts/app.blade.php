<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'ArulShop'))</title>

    <!-- Tailwind CSS dengan plugins -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                        }
                    },
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-down': 'slideDown 0.3s ease-out',
                        'slide-up': 'slideUp 0.3s ease-out',
                        'slide-in': 'slideIn 0.3s ease-out',
                        'slide-out': 'slideOut 0.3s ease-out',
                        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'hamburger-top': 'hamburgerTop 0.3s ease-out forwards',
                        'hamburger-middle': 'hamburgerMiddle 0.3s ease-out forwards',
                        'hamburger-bottom': 'hamburgerBottom 0.3s ease-out forwards',
                        'hamburger-top-reverse': 'hamburgerTopReverse 0.3s ease-out forwards',
                        'hamburger-middle-reverse': 'hamburgerMiddleReverse 0.3s ease-out forwards',
                        'hamburger-bottom-reverse': 'hamburgerBottomReverse 0.3s ease-out forwards',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideDown: {
                            '0%': { transform: 'translateY(-10px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(10px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        slideIn: {
                            '0%': { transform: 'translateY(-100%)' },
                            '100%': { transform: 'translateY(0)' },
                        },
                        slideOut: {
                            '0%': { transform: 'translateY(0)' },
                            '100%': { transform: 'translateY(-100%)' },
                        },
                        hamburgerTop: {
                            '0%': { transform: 'rotate(0) translateY(0)' },
                            '50%': { transform: 'translateY(6px)' },
                            '100%': { transform: 'translateY(6px) rotate(45deg)' }
                        },
                        hamburgerMiddle: {
                            '0%': { opacity: '1' },
                            '100%': { opacity: '0' }
                        },
                        hamburgerBottom: {
                            '0%': { transform: 'rotate(0) translateY(0)' },
                            '50%': { transform: 'translateY(-6px)' },
                            '100%': { transform: 'translateY(-6px) rotate(-45deg)' }
                        },
                        hamburgerTopReverse: {
                            '0%': { transform: 'translateY(6px) rotate(45deg)' },
                            '50%': { transform: 'translateY(6px) rotate(0)' },
                            '100%': { transform: 'translateY(0) rotate(0)' }
                        },
                        hamburgerMiddleReverse: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        hamburgerBottomReverse: {
                            '0%': { transform: 'translateY(-6px) rotate(-45deg)' },
                            '50%': { transform: 'translateY(-6px) rotate(0)' },
                            '100%': { transform: 'translateY(0) rotate(0)' }
                        }
                    }
                }
            }
        }
    </script>

    <!-- Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <style>
        .navbar-shadow {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        .dropdown-shadow {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .hover-lift:hover {
            transform: translateY(-2px);
        }

        /* Custom styles for scroll behavior */
        .navbar-scroll-hidden {
            transform: translateY(-100%);
            transition: transform 0.3s ease;
        }

        .navbar-scroll-visible {
            transform: translateY(0);
            transition: transform 0.3s ease;
        }

        .navbar-blur {
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.95);
        }

        .navbar-elevated {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        /* Custom Hamburger Styles */
        .hamburger-line {
            display: block;
            width: 24px;
            height: 2px;
            background-color: #4B5563;
            transition: all 0.3s ease;
            transform-origin: center;
        }

        .hamburger-line:nth-child(2) {
            margin: 5px 0;
        }

        /* Hamburger Animation */
        .hamburger-open .hamburger-line:nth-child(1) {
            animation: hamburgerTop 0.3s ease-out forwards;
        }

        .hamburger-open .hamburger-line:nth-child(2) {
            animation: hamburgerMiddle 0.3s ease-out forwards;
        }

        .hamburger-open .hamburger-line:nth-child(3) {
            animation: hamburgerBottom 0.3s ease-out forwards;
        }

        .hamburger-close .hamburger-line:nth-child(1) {
            animation: hamburgerTopReverse 0.3s ease-out forwards;
        }

        .hamburger-close .hamburger-line:nth-child(2) {
            animation: hamburgerMiddleReverse 0.3s ease-out forwards;
        }

        .hamburger-close .hamburger-line:nth-child(3) {
            animation: hamburgerBottomReverse 0.3s ease-out forwards;
        }

        /* Mobile Menu Animation */
        .mobile-menu-enter {
            transform: translateY(-10px);
            opacity: 0;
        }

        .mobile-menu-enter-active {
            transform: translateY(0);
            opacity: 1;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .mobile-menu-exit {
            transform: translateY(0);
            opacity: 1;
        }

        .mobile-menu-exit-active {
            transform: translateY(-10px);
            opacity: 0;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        /* Mobile menu link hover effect */
        .mobile-link {
            position: relative;
            overflow: hidden;
        }

        .mobile-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1px;
            background: linear-gradient(to right, #0ea5e9, #0284c7);
            transition: width 0.3s ease;
        }

        .mobile-link:hover::after {
            width: 100%;
        }
    </style>
</head>
<body class="font-sans bg-gradient-to-br from-gray-50 to-gray-100 text-gray-800 min-h-screen">

@php
    $cartCount = count(session('cart', []));
@endphp

    <!-- Modern Navbar dengan Scroll Behavior -->
    <nav id="mainNavbar"
         class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md navbar-shadow border-b border-gray-100
                navbar-scroll-visible transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <!-- Logo dengan animasi -->
                <a href="{{ route('home') }}"
                   class="flex items-center space-x-2 group hover-lift z-50">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-primary-600
                                flex items-center justify-center transform group-hover:rotate-12 transition-transform duration-300">
                        <span class="text-white font-bold text-sm">A</span>
                    </div>
                    <span class="text-xl font-bold gradient-text tracking-tight">
                        Arul<span class="text-primary-600">Shop</span>
                    </span>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center space-x-1">
                    <!-- Navigation Links -->
                    <div class="flex items-center space-x-1 mr-4">
                        <a href="{{ route('home') }}"
                           class="relative px-4 py-2 rounded-lg text-gray-600 hover:text-primary-600
                                  transition-all duration-300 group">
                            <i class='bx bx-home-alt-2 mr-2'></i>
                            Beranda
                            <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2
                                         w-0 h-0.5 bg-primary-500 group-hover:w-3/4
                                         transition-all duration-300"></span>
                        </a>

                        <a href="{{ route('products.index') }}"
                           class="relative px-4 py-2 rounded-lg text-gray-600 hover:text-primary-600
                                  transition-all duration-300 group">
                            <i class='bx bx-shopping-bag mr-2'></i>
                            Produk
                            <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2
                                         w-0 h-0.5 bg-primary-500 group-hover:w-3/4
                                         transition-all duration-300"></span>
                        </a>
                    </div>

                    <!-- Auth Section -->
                    @auth
                        <!-- Cart Icon with badge -->
                        <a href="{{ route('cart.index') }}"
                           class="relative p-2 rounded-full hover:bg-gray-100
                                  transition-all duration-300 group mx-1">
                            <i class='bx bx-cart text-xl text-gray-600
                                   group-hover:text-primary-600'></i>
                            @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500
                                        text-white text-xs rounded-full flex items-center
                                        justify-center animate-pulse-slow">
                                {{ $cartCount }}
                            </span>
                            @endif
                        </a>

                        <!-- Profile Dropdown -->
                        <div class="relative ml-2">
                            <button id="profileBtn"
                                    class="flex items-center space-x-2 p-1.5 rounded-full
                                           hover:bg-gray-100 transition-all duration-300
                                           group focus:outline-none focus:ring-2
                                           focus:ring-primary-500 focus:ring-opacity-50">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br
                                            from-primary-500 to-primary-600 flex items-center
                                            justify-center text-white font-semibold
                                            transform group-hover:scale-105 transition-transform">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <i class='bx bx-chevron-down text-gray-500
                                       group-hover:text-primary-600
                                       transition-transform duration-300'></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="profileMenu"
                                 class="hidden absolute right-0 mt-3 w-56 bg-white rounded-xl
                                        dropdown-shadow border border-gray-100
                                        overflow-hidden animate-slide-down">

                                <!-- User Info -->
                                <div class="p-4 border-b border-gray-100 bg-gradient-to-r
                                            from-primary-50 to-white">
                                    <p class="font-semibold text-gray-800 truncate">
                                        {{ auth()->user()->name }}
                                    </p>
                                    <p class="text-sm text-gray-500 truncate">
                                        {{ auth()->user()->email }}
                                    </p>
                                </div>

                                <!-- Menu Items -->
                                <div class="py-1">
                                    <a href="{{ route('cart.index') }}"
                                       class="flex items-center px-4 py-3 text-gray-700
                                              hover:bg-gray-50 transition-all duration-200
                                              group/item">
                                        <i class='bx bx-cart text-lg mr-3 text-gray-500
                                           group-hover/item:text-primary-600
                                           transition-colors'></i>
                                        <span>Keranjang Belanja</span>
                                        <i class='bx bx-chevron-right ml-auto text-gray-400
                                           group-hover/item:text-primary-600
                                           transition-colors'></i>
                                    </a>

                                    <a href="{{ route('orders.index') }}"
                                       class="flex items-center px-4 py-3 text-gray-700
                                              hover:bg-gray-50 transition-all duration-200
                                              group/item">
                                        <i class='bx bx-package text-lg mr-3 text-gray-500
                                           group-hover/item:text-primary-600
                                           transition-colors'></i>
                                        <span>Pesanan Saya</span>
                                        <i class='bx bx-chevron-right ml-auto text-gray-400
                                           group-hover/item:text-primary-600
                                           transition-colors'></i>
                                    </a>

                                    <!-- Logout -->
                                    <form method="POST" action="{{ route('logout') }}"
                                          class="border-t border-gray-100">
                                        @csrf
                                        <button type="submit"
                                                class="w-full flex items-center px-4 py-3
                                                       text-red-600 hover:bg-red-50
                                                       transition-all duration-200
                                                       group/item">
                                            <i class='bx bx-log-out text-lg mr-3
                                               group-hover/item:animate-pulse'></i>
                                            <span>Keluar</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Login Button -->
                        <a href="{{ route('login') }}"
                           class="ml-4 px-6 py-2 rounded-lg bg-gradient-to-r from-primary-500
                                  to-primary-600 text-white font-medium hover:shadow-lg
                                  hover:shadow-primary-500/25 transition-all duration-300
                                  hover-lift transform hover:-translate-y-0.5">
                            <i class='bx bx-log-in mr-2'></i>
                            Masuk
                        </a>
                    @endauth
                </div>

                <!-- Mobile menu button - Custom Hamburger -->
                <button id="mobileMenuBtn"
                        class="md:hidden p-2.5 rounded-lg hover:bg-gray-100
                               transition-colors duration-300 relative z-50
                               flex flex-col items-center justify-center w-12 h-12
                               hamburger-close">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </button>
            </div>

            <!-- Mobile Navigation Menu -->
            <div id="mobileMenu"
                 class="hidden md:hidden border-t border-gray-100 py-4
                        mobile-menu-exit">
                <div class="flex flex-col space-y-1">
                    <a href="{{ route('home') }}"
                       class="mobile-link flex items-center px-4 py-3.5 rounded-lg hover:bg-gray-50
                              transition-all duration-300 text-gray-700 font-medium
                              group">
                        <div class="w-8 h-8 rounded-lg bg-primary-50 flex items-center justify-center mr-3
                                    group-hover:bg-primary-100 transition-colors">
                            <i class='bx bx-home-alt-2 text-primary-600 text-lg'></i>
                        </div>
                        <span class="flex-1">Beranda</span>
                        <i class='bx bx-chevron-right text-gray-400
                               group-hover:text-primary-600 transition-colors'></i>
                    </a>

                    <a href="{{ route('products.index') }}"
                       class="mobile-link flex items-center px-4 py-3.5 rounded-lg hover:bg-gray-50
                              transition-all duration-300 text-gray-700 font-medium
                              group">
                        <div class="w-8 h-8 rounded-lg bg-primary-50 flex items-center justify-center mr-3
                                    group-hover:bg-primary-100 transition-colors">
                            <i class='bx bx-shopping-bag text-primary-600 text-lg'></i>
                        </div>
                        <span class="flex-1">Produk</span>
                        <i class='bx bx-chevron-right text-gray-400
                               group-hover:text-primary-600 transition-colors'></i>
                    </a>

                    @auth
                        <!-- MOBILE CART -->
                        <a href="{{ route('cart.index') }}"
                           class="mobile-link flex items-center px-4 py-3.5 rounded-lg hover:bg-gray-50
                                  transition-all duration-300 text-gray-700 font-medium
                                  group relative">
                            <div class="w-8 h-8 rounded-lg bg-primary-50 flex items-center justify-center mr-3
                                        group-hover:bg-primary-100 transition-colors">
                                <i class='bx bx-cart text-primary-600 text-lg'></i>
                            </div>
                            <span class="flex-1">Keranjang</span>

                            @if(isset($cartCount) && $cartCount > 0)
                                <span class="bg-red-500 text-white text-xs font-semibold
                                           px-2 py-0.5 rounded-full animate-pulse mr-3">
                                    {{ $cartCount }}
                                </span>
                            @endif

                            <i class='bx bx-chevron-right text-gray-400
                                   group-hover:text-primary-600 transition-colors'></i>
                        </a>

                        <a href="{{ route('orders.index') }}"
                           class="mobile-link flex items-center px-4 py-3.5 rounded-lg hover:bg-gray-50
                                  transition-all duration-300 text-gray-700 font-medium
                                  group">
                            <div class="w-8 h-8 rounded-lg bg-primary-50 flex items-center justify-center mr-3
                                        group-hover:bg-primary-100 transition-colors">
                                <i class='bx bx-package text-primary-600 text-lg'></i>
                            </div>
                            <span class="flex-1">Pesanan Saya</span>
                            <i class='bx bx-chevron-right text-gray-400
                                   group-hover:text-primary-600 transition-colors'></i>
                        </a>

                        <!-- Logout Mobile -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="mobile-link w-full text-left flex items-center px-4 py-3.5 rounded-lg
                                           hover:bg-red-50 transition-all duration-300 text-red-600 font-medium
                                           group">
                                <div class="w-8 h-8 rounded-lg bg-red-50 flex items-center justify-center mr-3
                                            group-hover:bg-red-100 transition-colors">
                                    <i class='bx bx-log-out text-red-600 text-lg'></i>
                                </div>
                                <span class="flex-1">Keluar</span>
                                <i class='bx bx-chevron-right text-red-400
                                       group-hover:text-red-600 transition-colors'></i>
                            </button>
                        </form>
                    @else
                        <!-- Login Mobile -->
                        <a href="{{ route('login') }}"
                           class="mobile-link flex items-center px-4 py-3.5 rounded-lg bg-gradient-to-r
                                  from-primary-500 to-primary-600 text-white hover:shadow-lg
                                  transition-all duration-300 font-medium group mt-2
                                  justify-center">
                            <i class='bx bx-log-in mr-2 text-lg'></i>
                            <span>Masuk ke Akun</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Spacer untuk fixed navbar -->
    <div class="h-16"></div>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 animate-fade-in">
        @yield('content')
    </main>

    <!-- JavaScript -->
    <script>
        // Profile Dropdown
        const profileBtn = document.getElementById('profileBtn');
        const profileMenu = document.getElementById('profileMenu');
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        if (profileBtn && profileMenu) {
            // Toggle dropdown
            profileBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                profileMenu.classList.toggle('hidden');
                profileMenu.classList.toggle('animate-slide-down');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!profileMenu.contains(e.target) && !profileBtn.contains(e.target)) {
                    profileMenu.classList.add('hidden');
                }
            });

            // Close dropdown on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    profileMenu.classList.add('hidden');
                }
            });
        }

        // Mobile Menu Toggle - Diperbaiki
        if (mobileMenuBtn && mobileMenu) {
            let isMenuOpen = false;

            mobileMenuBtn.addEventListener('click', function(e) {
                e.stopPropagation();

                if (!isMenuOpen) {
                    // Buka menu
                    mobileMenu.classList.remove('hidden');
                    mobileMenu.classList.remove('mobile-menu-exit');
                    mobileMenu.classList.add('mobile-menu-enter-active');

                    // Animasi hamburger ke X
                    mobileMenuBtn.classList.remove('hamburger-close');
                    mobileMenuBtn.classList.add('hamburger-open');

                    isMenuOpen = true;
                } else {
                    // Tutup menu dengan animasi
                    mobileMenu.classList.remove('mobile-menu-enter-active');
                    mobileMenu.classList.add('mobile-menu-exit-active');

                    // Animasi X ke hamburger
                    mobileMenuBtn.classList.remove('hamburger-open');
                    mobileMenuBtn.classList.add('hamburger-close');

                    // Tunggu animasi selesai baru sembunyikan
                    setTimeout(() => {
                        mobileMenu.classList.add('hidden');
                        mobileMenu.classList.remove('mobile-menu-exit-active');
                        isMenuOpen = false;
                    }, 300);
                }
            });

            // Close mobile menu when clicking outside
            document.addEventListener('click', function(e) {
                if (isMenuOpen && !mobileMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
                    // Tutup menu dengan animasi
                    mobileMenu.classList.remove('mobile-menu-enter-active');
                    mobileMenu.classList.add('mobile-menu-exit-active');

                    // Animasi X ke hamburger
                    mobileMenuBtn.classList.remove('hamburger-open');
                    mobileMenuBtn.classList.add('hamburger-close');

                    // Tunggu animasi selesai baru sembunyikan
                    setTimeout(() => {
                        mobileMenu.classList.add('hidden');
                        mobileMenu.classList.remove('mobile-menu-exit-active');
                        isMenuOpen = false;
                    }, 300);
                }
            });

            // Close menu on link click
            mobileMenu.querySelectorAll('a, button[type="submit"]').forEach(link => {
                link.addEventListener('click', function() {
                    if (isMenuOpen) {
                        // Tutup menu dengan animasi
                        mobileMenu.classList.remove('mobile-menu-enter-active');
                        mobileMenu.classList.add('mobile-menu-exit-active');

                        // Animasi X ke hamburger
                        mobileMenuBtn.classList.remove('hamburger-open');
                        mobileMenuBtn.classList.add('hamburger-close');

                        // Tunggu animasi selesai baru sembunyikan
                        setTimeout(() => {
                            mobileMenu.classList.add('hidden');
                            mobileMenu.classList.remove('mobile-menu-exit-active');
                            isMenuOpen = false;
                        }, 300);
                    }
                });
            });
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add hover effect to cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.hover-lift');
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.style.transition = 'transform 0.2s ease, box-shadow 0.2s ease';
                });
            });
        });

        // ==================== SCROLL BEHAVIOR LOGIC ====================
        let lastScrollTop = 0;
        const navbar = document.getElementById('mainNavbar');
        const navbarHeight = navbar.offsetHeight;
        let ticking = false;

        // Function untuk handle scroll
        function handleScroll() {
            if (!ticking) {
                window.requestAnimationFrame(function() {
                    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

                    // Jika scroll ke bawah lebih dari 100px dan bukan di atas halaman
                    if (scrollTop > lastScrollTop && scrollTop > 100) {
                        // Scroll ke bawah - sembunyikan navbar
                        navbar.classList.remove('navbar-scroll-visible');
                        navbar.classList.add('navbar-scroll-hidden');
                        navbar.classList.add('navbar-blur');
                        navbar.classList.add('navbar-elevated');
                    } else {
                        // Scroll ke atas atau di atas halaman - tampilkan navbar
                        navbar.classList.remove('navbar-scroll-hidden');
                        navbar.classList.add('navbar-scroll-visible');

                        // Tambah efek blur jika sudah discroll
                        if (scrollTop > 10) {
                            navbar.classList.add('navbar-blur');
                            navbar.classList.add('navbar-elevated');
                        } else {
                            navbar.classList.remove('navbar-blur');
                            navbar.classList.remove('navbar-elevated');
                        }
                    }

                    lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
                    ticking = false;
                });

                ticking = true;
            }
        }

        // Event listener untuk scroll
        window.addEventListener('scroll', handleScroll, { passive: true });

        // Close dropdown/mobile menu ketika scroll
        window.addEventListener('scroll', function() {
            if (profileMenu && !profileMenu.classList.contains('hidden')) {
                profileMenu.classList.add('hidden');
            }

            // Tutup mobile menu jika terbuka saat scroll
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');

            if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                // Tutup menu dengan animasi
                mobileMenu.classList.remove('mobile-menu-enter-active');
                mobileMenu.classList.add('mobile-menu-exit-active');

                // Animasi X ke hamburger
                if (mobileMenuBtn) {
                    mobileMenuBtn.classList.remove('hamburger-open');
                    mobileMenuBtn.classList.add('hamburger-close');
                }

                // Tunggu animasi selesai baru sembunyikan
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                    mobileMenu.classList.remove('mobile-menu-exit-active');
                }, 300);
            }
        });

        // Inisialisasi scroll state
        window.addEventListener('load', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            if (scrollTop > 10) {
                navbar.classList.add('navbar-blur');
                navbar.classList.add('navbar-elevated');
            }
        });

        // ==================== TOUCH SUPPORT UNTUK MOBILE ====================
        let touchStartY = 0;
        let touchEndY = 0;

        document.addEventListener('touchstart', function(e) {
            touchStartY = e.changedTouches[0].screenY;
        }, { passive: true });

        document.addEventListener('touchend', function(e) {
            touchEndY = e.changedTouches[0].screenY;
            handleTouchScroll();
        }, { passive: true });

        function handleTouchScroll() {
            // Jika swipe ke bawah (touchStart > touchEnd) - tampilkan navbar
            // Jika swipe ke atas (touchStart < touchEnd) - sembunyikan navbar
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            if (touchStartY > touchEndY && scrollTop > 100) {
                // Swipe ke atas (scroll down) - hide
                navbar.classList.remove('navbar-scroll-visible');
                navbar.classList.add('navbar-scroll-hidden');
            } else if (touchStartY < touchEndY) {
                // Swipe ke bawah (scroll up) - show
                navbar.classList.remove('navbar-scroll-hidden');
                navbar.classList.add('navbar-scroll-visible');
            }
        }
    </script>

    @stack('scripts')
</body>
</html>
