@extends('layouts.app')

@section('title', $product->title . ' - ArulShop')

@section('content')

{{-- ================= POPUP SUCCESS ================= --}}
@if(session('success'))
<div id="cartSuccessModal"
     class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-sm w-full text-center
                animate-scale-in">
        <div class="flex justify-center mb-4">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center">
                <i class='bx bx-check text-4xl text-green-600'></i>
            </div>
        </div>

        <h3 class="text-xl font-bold text-gray-800 mb-2">
            Berhasil
        </h3>

        <p class="text-gray-600 mb-6">
            {{ session('success') }}
        </p>

        <button onclick="closeCartModal()"
                class="w-full bg-primary-600 hover:bg-primary-700
                       text-white font-semibold py-2 rounded-lg transition">
            OK
        </button>
    </div>
</div>
@endif
{{-- ================= END POPUP ================= --}}

<div class="py-8 animate-fade-in">
    <div class="max-w-6xl mx-auto">

        <!-- Breadcrumb -->
        <nav class="flex items-center text-sm text-gray-500 mb-8">
            <a href="{{ route('home') }}" class="hover:text-primary-600">Beranda</a>
            <i class='bx bx-chevron-right mx-2'></i>
            <a href="{{ route('products.index') }}" class="hover:text-primary-600">Produk</a>
            <i class='bx bx-chevron-right mx-2'></i>
            <span class="text-gray-700 font-medium truncate">{{ $product->title }}</span>
        </nav>

        <div class="grid lg:grid-cols-2 gap-12">

            {{-- ================= KIRI ================= --}}
            <div>
                <div class="bg-white rounded-2xl shadow p-8">
                    @php
                        $thumb = $product->thumbnail ?? null;
                    @endphp

                    @if($thumb)
                        <img src="{{ asset('storage/'.$thumb) }}"
                             class="w-full h-80 object-cover rounded-xl mb-6">
                    @else
                        <div class="h-80 flex items-center justify-center bg-gray-100 rounded-xl mb-6">
                            <i class='bx bxs-package text-6xl text-gray-400'></i>
                        </div>
                    @endif

                    <div class="flex justify-center gap-6 text-sm text-gray-600">
                        <span class="flex items-center">
                            <i class='bx bx-download mr-2 text-primary-500'></i>Download Instan
                        </span>
                        <span class="flex items-center">
                            <i class='bx bx-shield-quarter mr-2 text-primary-500'></i>Aman
                        </span>
                    </div>
                </div>
            </div>

            {{-- ================= KANAN ================= --}}
            <div>
                <h1 class="text-3xl font-bold mb-4">{{ $product->title }}</h1>

                <div class="text-4xl font-bold text-primary-600 mb-6">
                    Rp {{ number_format($product->price) }}
                </div>

                <p class="text-gray-600 mb-8">
                    {{ $product->description }}
                </p>

                <!-- ADD TO CART -->
                <form action="{{ route('cart.add', $product) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full py-4 bg-primary-600 hover:bg-primary-700
                                   text-white font-bold rounded-xl transition
                                   flex items-center justify-center gap-3">
                        <i class='bx bx-cart text-xl'></i>
                        Tambah ke Keranjang
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

@include('layouts.footer')

{{-- ================= JS ================= --}}
<script>
    function closeCartModal() {
        const modal = document.getElementById('cartSuccessModal');
        if (modal) modal.remove();
    }

    // auto close after 2.5s
    setTimeout(closeCartModal, 2500);
</script>

{{-- ================= ANIMATION ================= --}}
<style>
@keyframes scale-in {
    from {
        opacity: 0;
        transform: scale(.85);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}
.animate-scale-in {
    animation: scale-in .25s ease-out;
}
</style>

@endsection
