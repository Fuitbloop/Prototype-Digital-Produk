@extends('layouts.app')

@section('title', 'Materi Bahasa Inggris - ArulShop')

@section('content')
<div class="py-6 md:py-8 animate-fade-in">
    <!-- Hero Section -->
    <div class="mb-8 md:mb-12 text-center px-4 sm:px-0">
        <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-3 md:mb-4">
            <span class="bg-gradient-to-r from-primary-600 to-blue-600
                         bg-clip-text text-transparent">
                Koleksi Materi Bahasa Inggris
            </span>
        </h1>
        <p class="text-gray-600 max-w-2xl mx-auto text-sm sm:text-base md:text-lg">
            Temukan berbagai materi digital berkualitas untuk meningkatkan kemampuan bahasa Inggris Anda
        </p>
    </div>

    <!-- Products Grid - Mobile 2 kolom, Tablet 3 kolom, Desktop 4 kolom -->
    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-5 lg:gap-6 px-4 sm:px-2 md:px-0">
        @foreach($products as $index => $product)
            @php
                $thumb = $product->thumbnail ?? $product->thumbnail_path ?? $product->thumbnail_url ?? null;
                $isNew = optional($product->created_at)->gt(now()->subDays(7));
            @endphp

            <div class="group bg-white rounded-xl shadow-md hover:shadow-xl
                       border border-gray-100 overflow-hidden
                       transition-all duration-300 animate-slide-up
                       hover:-translate-y-1 md:hover:-translate-y-2"
                 style="animation-delay: {{ $index * 100 }}ms">

                <!-- Product Image / Thumbnail -->
                <div class="aspect-square relative overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100">
                    @if($thumb)
                        <img src="{{ asset('storage/'.$thumb) }}"
                             alt="{{ $product->title }}"
                             class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <div class="w-12 h-12 sm:w-14 sm:h-14 md:w-16 md:h-16 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center shadow-lg">
                                @if(str_contains(strtolower($product->title), 'ebook') || str_contains(strtolower($product->title), 'pdf'))
                                    <i class='bx bxs-file-pdf text-red-500 text-lg sm:text-xl md:text-2xl'></i>
                                @elseif(str_contains(strtolower($product->title), 'video') || str_contains(strtolower($product->title), 'course'))
                                    <i class='bx bxs-video text-blue-500 text-lg sm:text-xl md:text-2xl'></i>
                                @elseif(str_contains(strtolower($product->title), 'audio') || str_contains(strtolower($product->title), 'music'))
                                    <i class='bx bxs-music text-green-500 text-lg sm:text-xl md:text-2xl'></i>
                                @else
                                    <i class='bx bxs-package text-primary-500 text-lg sm:text-xl md:text-2xl'></i>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- Price Tag -->
                    <div class="absolute top-2 right-2 sm:top-3 sm:right-3 bg-white/95 backdrop-blur-sm px-2 py-1
                               rounded-lg shadow-sm font-bold text-primary-600 text-xs sm:text-sm">
                        Rp {{ number_format($product->price) }}
                    </div>

                    <!-- New Badge -->
                    @if($isNew)
                        <div class="absolute top-2 left-2 sm:top-3 sm:left-3 bg-gradient-to-r from-green-500 to-green-600
                                   text-white px-2 py-0.5 rounded-lg text-xs font-medium animate-pulse">
                            Baru!
                        </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="p-3 sm:p-4">
                    <div class="mb-2">
                        <h2 class="font-bold text-sm sm:text-base text-gray-900 group-hover:text-primary-600
                                  transition-colors line-clamp-1 mb-1">
                            {{ $product->title }}
                        </h2>

                        <p class="text-gray-500 text-xs sm:text-sm mb-2 line-clamp-2">
                            {{ Str::limit($product->description ?? 'Materi bahasa Inggris berkualitas tinggi', 60) }}
                        </p>
                    </div>

                    <!-- Action Button -->
                    <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                        <a href="{{ route('products.show', $product) }}"
                           class="flex items-center text-primary-600 font-medium text-xs sm:text-sm
                                  group/btn hover:text-primary-700">
                            <span>Detail</span>
                            <i class='bx bx-chevron-right ml-0.5 sm:ml-1 group-hover/btn:translate-x-0.5
                                   transition-transform text-xs sm:text-sm'></i>
                        </a>

                        <div class="text-xs text-gray-400 hidden sm:flex items-center">
                            <i class='bx bx-download mr-1'></i>
                            <span class="hidden sm:inline">Instan</span>
                        </div>
                    </div>
                </div>

                <!-- Hover Effect Border -->
                <div class="h-0.5 bg-gradient-to-r from-primary-500 to-transparent
                           transform scale-x-0 group-hover:scale-x-100 transition-transform
                           duration-300 origin-left"></div>
            </div>
        @endforeach
    </div>

    <!-- Empty State -->
    @if($products->isEmpty())
        <div class="text-center py-12 sm:py-16 animate-fade-in px-4">
            <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gray-100 rounded-full flex items-center justify-center
                       mx-auto mb-4 sm:mb-6">
                <i class='bx bx-package text-gray-400 text-2xl sm:text-3xl md:text-4xl'></i>
            </div>
            <h3 class="text-xl sm:text-2xl font-bold text-gray-700 mb-2">
                Belum ada materi tersedia
            </h3>
            <p class="text-gray-500 max-w-md mx-auto mb-6 sm:mb-8 text-sm sm:text-base">
                Materi akan segera hadir. Nantikan update terbaru dari kami!
            </p>
            <a href="{{ route('home') }}"
               class="inline-flex items-center px-4 py-2.5 sm:px-6 sm:py-3 bg-primary-500 text-white
                      rounded-lg hover:bg-primary-600 transition-colors text-sm sm:text-base">
                <i class='bx bx-home mr-1.5 sm:mr-2 text-sm sm:text-base'></i>
                Kembali ke Beranda
            </a>
        </div>
    @endif

    <!-- Pagination -->
    @if($products->hasPages())
        <div class="mt-8 sm:mt-12 px-4 sm:px-2 md:px-0">
            <div class="flex justify-center">
                <div class="inline-block">
                    {{ $products->onEachSide(1)->links() }}
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Include Footer -->
@include('layouts.footer')

<style>
    /* Responsive grid system */
    @media (max-width: 639px) {
        .grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 640px) and (max-width: 767px) {
        .sm\:grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 768px) and (max-width: 1023px) {
        .md\:grid-cols-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (min-width: 1024px) {
        .lg\:grid-cols-4 {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    /* Line clamp untuk judul dan deskripsi */
    .line-clamp-1 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        word-break: break-word;
    }

    .line-clamp-2 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        word-break: break-word;
    }

    /* Aspect ratio untuk gambar */
    .aspect-square {
        aspect-ratio: 1 / 1;
    }

    /* Pagination responsive */
    @media (max-width: 640px) {
        .pagination {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 4px;
        }

        .pagination li {
            margin: 0 !important;
        }

        .pagination .page-link {
            padding: 6px 8px !important;
            font-size: 11px !important;
            min-width: 32px !important;
            height: 32px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .pagination .page-item:not(:first-child):not(:last-child) .page-link {
            border-radius: 6px !important;
        }
    }

    @media (min-width: 641px) and (max-width: 767px) {
        .pagination .page-link {
            padding: 8px 10px !important;
            font-size: 12px !important;
            min-width: 36px !important;
            height: 36px !important;
        }
    }
</style>

<script>
    // Optimasi untuk layout grid
    document.addEventListener('DOMContentLoaded', function() {
        // Pastikan gambar tetap proporsional
        const images = document.querySelectorAll('img[alt*="thumb"]');
        images.forEach(img => {
            img.loading = 'lazy';
            img.onerror = function() {
                this.style.display = 'none';
                const parent = this.parentElement;
                if (parent) {
                    parent.innerHTML = `
                        <div class="w-full h-full flex items-center justify-center">
                            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-white/90 backdrop-blur-sm
                                      flex items-center justify-center shadow-lg">
                                <i class='bx bxs-package text-primary-500 text-lg sm:text-xl'></i>
                            </div>
                        </div>
                    `;
                }
            };
        });

        // Adjust untuk mobile layout
        function adjustLayoutForMobile() {
            const isMobile = window.innerWidth < 768;
            const isTablet = window.innerWidth >= 768 && window.innerWidth < 1024;

            // Sesuaikan padding untuk card di mobile
            const cards = document.querySelectorAll('.bg-white.rounded-xl');
            cards.forEach(card => {
                if (isMobile) {
                    card.classList.add('min-h-0');
                } else {
                    card.classList.remove('min-h-0');
                }
            });

            // Sesuaikan teks untuk mobile
            const titles = document.querySelectorAll('h2.font-bold');
            titles.forEach(title => {
                if (window.innerWidth < 400) {
                    title.classList.add('text-xs');
                    title.classList.remove('text-sm');
                }
            });
        }

        // Panggil saat load dan resize
        adjustLayoutForMobile();
        window.addEventListener('resize', adjustLayoutForMobile);

        // Touch-friendly interactions
        const isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints;
        if (isTouchDevice) {
            // Tambah active state untuk touch
            const cards = document.querySelectorAll('.group.bg-white');
            cards.forEach(card => {
                card.addEventListener('touchstart', () => {
                    card.classList.add('scale-98', 'shadow-lg');
                });
                card.addEventListener('touchend', () => {
                    setTimeout(() => {
                        card.classList.remove('scale-98', 'shadow-lg');
                    }, 150);
                });
            });
        }

        // Animasi untuk grid items
        const gridItems = document.querySelectorAll('.animate-slide-up');
        const observerOptions = {
            threshold: 0.05,
            rootMargin: '0px 0px -20px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        gridItems.forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(10px)';
            item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(item);
        });
    });
</script>
@endsection
