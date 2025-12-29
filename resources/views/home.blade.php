@extends('layouts.app')

@section('title', 'Materi Belajar Bahasa Inggris - ArulShop')

@section('content')
<!-- Hero Section - Jarak diperbaiki -->
<section class="relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 -z-10">
        <div class="absolute top-0 left-1/4 w-64 h-64 bg-primary-100 rounded-full mix-blend-multiply
                    filter blur-3xl opacity-20 animate-pulse md:w-72 md:h-72"></div>
        <div class="absolute bottom-0 right-1/4 w-64 h-64 bg-blue-100 rounded-full mix-blend-multiply
                    filter blur-3xl opacity-20 animate-pulse delay-1000 md:w-72 md:h-72"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">
            <!-- Text Content -->
            <div class="space-y-6 lg:space-y-8 animate-fade-in">
                <div class="space-y-4 lg:space-y-6">
                    <span class="inline-flex items-center px-3 py-1.5 md:px-4 md:py-2 rounded-full
                                 bg-primary-50 text-primary-600 text-xs md:text-sm font-medium
                                 animate-bounce">
                        <i class='bx bx-star mr-1.5 md:mr-2'></i>
                        Materi Bahasa Inggris Premium
                    </span>

                    <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold leading-tight">
                        <span class="block text-gray-900">Kuasa Bahasa Inggris dengan</span>
                        <span class="block bg-gradient-to-r from-primary-600 to-blue-600
                                     bg-clip-text text-transparent mt-2">
                            Materi Belajar dari Ahli
                        </span>
                    </h1>

                    <p class="text-base md:text-lg lg:text-xl text-gray-600 leading-relaxed max-w-lg">
                        Materi digital berkualitas tinggi yang dirancang oleh tutor bahasa Inggris berpengalaman.
                        Cocok untuk siswa, guru, dan pembelajar mandiri.
                    </p>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 md:gap-4 pt-4">
                    <a href="{{ route('products.index') }}"
                       class="group relative px-6 py-3 md:px-8 md:py-4 bg-gradient-to-r from-primary-500 to-primary-600
                              text-white font-semibold rounded-lg md:rounded-xl shadow-lg shadow-primary-500/25
                              hover:shadow-xl hover:shadow-primary-500/30 hover:-translate-y-1
                              transition-all duration-300 flex items-center justify-center text-sm md:text-base">
                        <span>Jelajahi Materi</span>
                        <i class='bx bx-chevron-right text-lg md:text-xl ml-1.5 md:ml-2 group-hover:translate-x-1
                               transition-transform'></i>
                    </a>

                    <a href="#features"
                       class="group px-6 py-3 md:px-8 md:py-4 border-2 border-gray-300 text-gray-700
                              font-semibold rounded-lg md:rounded-xl hover:border-primary-500
                              hover:text-primary-600 transition-all duration-300
                              flex items-center justify-center text-sm md:text-base">
                        <span>Pelajari Lebih</span>
                        <i class='bx bx-down-arrow-alt text-lg md:text-xl ml-1.5 md:ml-2
                               group-hover:animate-bounce'></i>
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 md:gap-6 pt-6 md:pt-8 border-t border-gray-100">
                    <div class="text-center">
                        <div class="text-xl sm:text-2xl md:text-3xl font-bold text-primary-600 animate-count-up"
                             data-count="50">0</div>
                        <div class="text-xs md:text-sm text-gray-500 mt-1">Materi</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xl sm:text-2xl md:text-3xl font-bold text-primary-600 animate-count-up"
                             data-count="100" data-delay="200">0</div>
                        <div class="text-xs md:text-sm text-gray-500 mt-1">Siswa Bahagia</div>
                    </div>
                    <div class="text-center">
                        <div class="text-xl sm:text-2xl md:text-3xl font-bold text-primary-600 animate-count-up"
                             data-count="98" data-delay="400">0</div>
                        <div class="text-xs md:text-sm text-gray-500 mt-1">Kepuasan</div>
                    </div>
                </div>
            </div>

            <!-- Hero Image/Illustration -->
            <div class="relative animate-slide-up mt-8 lg:mt-0">
                <div class="relative bg-gradient-to-br from-white to-gray-50 rounded-xl md:rounded-2xl
                            shadow-xl md:shadow-2xl p-4 md:p-6 lg:p-8 transform rotate-1 lg:rotate-3 hover:rotate-0 transition-transform duration-500">
                    <div class="absolute -top-3 -right-3 md:-top-4 md:-right-4 lg:-top-6 lg:-right-6 w-12 h-12 md:w-16 md:h-16 lg:w-20 lg:h-20 bg-yellow-400 rounded-full
                                flex items-center justify-center shadow-lg animate-pulse">
                        <span class="text-white font-bold text-sm md:text-base lg:text-lg">⭐</span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 md:gap-3 lg:gap-4">
                        <!-- English Resource Cards -->
                        <div class="bg-white p-3 md:p-4 rounded-lg md:rounded-xl shadow border border-gray-100
                                    transform -rotate-2 lg:-rotate-3 hover:rotate-0 transition-all duration-300">
                            <div class="w-8 h-8 md:w-10 md:h-10 lg:w-12 lg:h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-2 md:mb-3">
                                <i class='bx bxs-book-open text-blue-600 text-lg md:text-xl lg:text-2xl'></i>
                            </div>
                            <h3 class="font-semibold text-gray-800 text-xs md:text-sm lg:text-base">E-Book Tata Bahasa</h3>
                            <p class="text-xs md:text-sm text-gray-500 mt-1">Mulai Rp -</p>
                        </div>

                        <div class="bg-white p-3 md:p-4 rounded-lg md:rounded-xl shadow border border-gray-100
                                    transform rotate-2 lg:rotate-3 hover:rotate-0 transition-all duration-300 delay-100">
                            <div class="w-8 h-8 md:w-10 md:h-10 lg:w-12 lg:h-12 bg-green-100 rounded-lg flex items-center justify-center mb-2 md:mb-3">
                                <i class='bx bxs-video text-green-600 text-lg md:text-xl lg:text-2xl'></i>
                            </div>
                            <h3 class="font-semibold text-gray-800 text-xs md:text-sm lg:text-base">Pelajaran Video</h3>
                            <p class="text-xs md:text-sm text-gray-500 mt-1">Mulai Rp -</p>
                        </div>

                        <div class="bg-white p-3 md:p-4 rounded-lg md:rounded-xl shadow border border-gray-100
                                    transform -rotate-1 lg:-rotate-2 hover:rotate-0 transition-all duration-300 delay-200">
                            <div class="w-8 h-8 md:w-10 md:h-10 lg:w-12 lg:h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-2 md:mb-3">
                                <i class='bx bxs-file-export text-purple-600 text-lg md:text-xl lg:text-2xl'></i>
                            </div>
                            <h3 class="font-semibold text-gray-800 text-xs md:text-sm lg:text-base">Lembar Kerja</h3>
                            <p class="text-xs md:text-sm text-gray-500 mt-1">Mulai Rp -</p>
                        </div>

                        <div class="bg-white p-3 md:p-4 rounded-lg md:rounded-xl shadow border border-gray-100
                                    transform rotate-1 lg:rotate-2 hover:rotate-0 transition-all duration-300 delay-300">
                            <div class="w-8 h-8 md:w-10 md:h-10 lg:w-12 lg:h-12 bg-red-100 rounded-lg flex items-center justify-center mb-2 md:mb-3">
                                <i class='bx bxs-microphone text-red-600 text-lg md:text-xl lg:text-2xl'></i>
                            </div>
                            <h3 class="font-semibold text-gray-800 text-xs md:text-sm lg:text-base">Panduan Pengucapan</h3>
                            <p class="text-xs md:text-sm text-gray-500 mt-1">Mulai Rp -</p>
                        </div>
                    </div>

                    <!-- Floating Element -->
                    <div class="absolute -bottom-2 -left-2 md:-bottom-3 md:-left-3 lg:-bottom-4 lg:-left-4 bg-white px-2 py-1 md:px-3 md:py-1.5 lg:px-4 lg:py-2 rounded-lg md:rounded-xl
                                shadow border border-gray-100 animate-bounce-slow">
                        <div class="flex items-center">
                            <div class="w-6 h-6 md:w-7 md:h-7 lg:w-8 lg:h-8 bg-primary-500 rounded-full flex items-center justify-center">
                                <i class='bx bx-check text-white text-xs md:text-sm'></i>
                            </div>
                            <span class="ml-1.5 md:ml-2 text-xs md:text-sm font-medium">100% Terverifikasi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-10 md:py-14 lg:py-16 bg-gradient-to-b from-white to-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8 lg:mb-12 animate-fade-in">
            <span class="text-primary-600 font-semibold text-sm md:text-base">MENGAPA MEMILIH KAMI</span>
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-900 mt-2">Materi Bahasa Inggris Buatan Ahli</h2>
            <p class="text-gray-600 mt-3 md:mt-4 max-w-2xl mx-auto text-sm md:text-base lg:text-lg">
                Materi yang dirancang oleh tutor bahasa Inggris berpengalaman dengan metodologi pengajaran yang teruji.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            <!-- Feature 1 -->
            <div class="bg-white p-6 md:p-8 rounded-xl lg:rounded-2xl shadow-lg border border-gray-100
                        hover:shadow-xl hover:-translate-y-2 transition-all duration-300
                        group animate-slide-up" style="animation-delay: 100ms">
                <div class="w-12 h-12 md:w-14 md:h-14 lg:w-16 lg:h-16 bg-blue-50 rounded-lg md:rounded-xl flex items-center justify-center
                            group-hover:bg-blue-100 transition-colors mb-4 md:mb-6">
                    <i class='bx bxs-graduation text-blue-600 text-2xl md:text-3xl'></i>
                </div>
                <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-2 md:mb-3">Dirancang oleh Ahli</h3>
                <p class="text-gray-600 text-sm md:text-base">
                    Semua materi dibuat oleh tutor bahasa Inggris bersertifikat dengan pengalaman mengajar 10+ tahun.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white p-6 md:p-8 rounded-xl lg:rounded-2xl shadow-lg border border-gray-100
                        hover:shadow-xl hover:-translate-y-2 transition-all duration-300
                        group animate-slide-up" style="animation-delay: 200ms">
                <div class="w-12 h-12 md:w-14 md:h-14 lg:w-16 lg:h-16 bg-green-50 rounded-lg md:rounded-xl flex items-center justify-center
                            group-hover:bg-green-100 transition-colors mb-4 md:mb-6">
                    <i class='bx bx-bolt-circle text-green-600 text-2xl md:text-3xl'></i>
                </div>
                <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-2 md:mb-3">Akses Instan</h3>
                <p class="text-gray-600 text-sm md:text-base">
                    Dapatkan akses instan ke materi digital setelah konfirmasi pembayaran. Unduh dan mulai belajar segera.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white p-6 md:p-8 rounded-xl lg:rounded-2xl shadow-lg border border-gray-100
                        hover:shadow-xl hover:-translate-y-2 transition-all duration-300
                        group animate-slide-up" style="animation-delay: 300ms">
                <div class="w-12 h-12 md:w-14 md:h-14 lg:w-16 lg:h-16 bg-purple-50 rounded-lg md:rounded-xl flex items-center justify-center
                            group-hover:bg-purple-100 transition-colors mb-4 md:mb-6">
                    <i class='bx bxs-chat text-purple-600 text-2xl md:text-3xl'></i>
                </div>
                <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-2 md:mb-3">Dukungan Tutor</h3>
                <p class="text-gray-600 text-sm md:text-base">
                    Dapatkan jawaban atas pertanyaan Anda langsung dari tutor. Dukungan tersedia untuk semua materi yang dibeli.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Resource Categories -->
<section class="py-10 md:py-14 lg:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8 lg:mb-12 animate-fade-in">
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-900">Kategori Pembelajaran Bahasa Inggris</h2>
            <p class="text-gray-600 mt-3 md:mt-4 max-w-2xl mx-auto text-sm md:text-base lg:text-lg">
                Materi komprehensif yang mencakup semua aspek pembelajaran bahasa Inggris
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
            @php
                $categories = [
                    ['icon' => 'bx-book', 'title' => 'Tata Bahasa', 'color' => 'blue'],
                    ['icon' => 'bx-message-alt', 'title' => 'Percakapan', 'color' => 'green'],
                    ['icon' => 'bx-volume-full', 'title' => 'Pengucapan', 'color' => 'purple'],
                    ['icon' => 'bx-edit', 'title' => 'Menulis', 'color' => 'yellow'],
                    ['icon' => 'bx-headphone', 'title' => 'Mendengarkan', 'color' => 'red'],
                    ['icon' => 'bx-book-reader', 'title' => 'Membaca', 'color' => 'indigo'],
                    ['icon' => 'bx-briefcase-alt', 'title' => 'Bahasa Inggris Bisnis', 'color' => 'teal'],
                    ['icon' => 'bx-camera-movie', 'title' => 'IELTS/TOEFL', 'color' => 'pink'],
                ];
            @endphp

            @foreach($categories as $index => $category)
            <div class="group bg-gray-50 hover:bg-white p-4 md:p-6 rounded-xl border border-gray-200
                        hover:shadow-lg hover:border-transparent transition-all duration-300
                        transform hover:-translate-y-1 animate-slide-up" style="animation-delay: {{ ($index % 4) * 100 }}ms">
                <div class="w-10 h-10 md:w-12 md:h-12 lg:w-14 lg:h-14 bg-{{ $category['color'] }}-100 rounded-lg flex items-center justify-center mb-3 md:mb-4
                            group-hover:bg-{{ $category['color'] }}-200 transition-colors">
                    <i class='bx {{ $category['icon'] }} text-{{ $category['color'] }}-600 text-xl md:text-2xl'></i>
                </div>
                <h3 class="font-semibold text-gray-900 text-sm md:text-base lg:text-lg">{{ $category['title'] }}</h3>
                <p class="text-xs md:text-sm text-gray-500 mt-1">- Materi</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-10 md:py-14 lg:py-16 bg-gradient-to-r from-primary-500 to-primary-600">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="animate-fade-in">
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold text-white mb-4 md:mb-6">
                Mulai Perjalanan Bahasa Inggris Anda Hari Ini
            </h2>
            <p class="text-primary-100 text-sm md:text-base lg:text-lg mb-8 md:mb-10 max-w-2xl mx-auto">
                Bergabunglah dengan ratusan siswa yang telah meningkatkan bahasa Inggris mereka dengan materi premium kami
            </p>
            <div class="flex flex-col sm:flex-row gap-3 md:gap-4 justify-center">
                <a href="{{ route('products.index') }}"
                   class="px-6 py-3 md:px-8 md:py-4 bg-white text-primary-600 font-bold rounded-lg md:rounded-xl
                          hover:bg-gray-100 hover:shadow-2xl transition-all duration-300
                          transform hover:scale-105 flex items-center justify-center text-sm md:text-base">
                    <span>Jelajahi Semua Materi</span>
                    <i class='bx bx-chevron-right text-lg md:text-xl ml-1.5 md:ml-2'></i>
                </a>
                <a href="#"
                   class="px-6 py-3 md:px-8 md:py-4 bg-transparent border-2 border-white text-white
                          font-bold rounded-lg md:rounded-xl hover:bg-white/10 transition-all duration-300
                          flex items-center justify-center text-sm md:text-base">
                    <i class='bx bx-question-mark text-lg md:text-xl mr-1.5 md:mr-2'></i>
                    <span>Butuh Bantuan?</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Include Footer -->
@include('layouts.footer')

<!-- Animation Scripts -->
<script>
    // Count-up animation
    document.addEventListener('DOMContentLoaded', function() {
        // Count Up Animation
        const countElements = document.querySelectorAll('.animate-count-up');

        countElements.forEach(element => {
            const target = parseInt(element.getAttribute('data-count'));
            const delay = parseInt(element.getAttribute('data-delay')) || 0;
            const duration = 1500;

            setTimeout(() => {
                let start = 0;
                const increment = target / (duration / 16);

                const updateCount = () => {
                    start += increment;
                    if (start < target) {
                        element.textContent = Math.floor(start);
                        requestAnimationFrame(updateCount);
                    } else {
                        element.textContent = target;
                    }
                };

                updateCount();
            }, delay);
        });

        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe all animate-on-scroll elements
        document.querySelectorAll('.animate-slide-up').forEach(el => {
            observer.observe(el);
        });
    });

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
</script>

<style>
    @keyframes bounce-slow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }

    .animate-bounce-slow {
        animation: bounce-slow 3s ease-in-out infinite;
    }

    .animate-count-up {
        font-variant-numeric: tabular-nums;
    }

    /* Responsive text sizes */
    @media (max-width: 640px) {
        .text-5xl, .text-6xl {
            font-size: 2.25rem;
        }
    }
</style>
@endsection
