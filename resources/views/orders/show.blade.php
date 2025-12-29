@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Detail Pesanan #{{ $order->id }}</h1>

<div class="bg-white p-6 rounded shadow max-w-2xl">

    <!-- Status -->
    <div class="mb-4">
        <span class="px-3 py-1 rounded text-white text-sm
            {{ $order->status === 'approved' ? 'bg-green-500' : ($order->status === 'rejected' ? 'bg-red-500' : 'bg-yellow-500') }}">
            Status: {{ ucfirst($order->status) }}
        </span>
    </div>

    <!-- Produk -->
    <h2 class="font-semibold mb-2">Produk</h2>
    <ul class="list-disc ml-5 mb-4">
        @foreach($order->items as $item)
            <li>{{ $item->product->title }}</li>
        @endforeach
    </ul>

    <!-- Total -->
    <p class="font-semibold mb-4">
        Total: Rp {{ number_format($order->total_price) }}
    </p>

    <!-- Payment Status -->
    @if($order->status === 'approved')
        <div class="bg-green-100 text-green-700 p-4 rounded">
            Pembayaran disetujui. Produk siap diunduh.
        </div>

        <!-- DOWNLOAD -->
        <div class="mt-4 space-y-2">
            @foreach($order->items as $item)
                <a href="{{ asset('storage/'.$item->product->file_path) }}"
                   class="block text-blue-600 hover:underline">
                    Download {{ $item->product->title }}
                </a>
            @endforeach
        </div>

    @elseif($order->status === 'rejected')
        <div class="bg-red-100 text-red-700 p-4 rounded">
            Pembayaran anda kami tolak, pastikan bukti transfer sesuai dan benar.
        </div>
    @else
        <div class="bg-yellow-100 text-yellow-700 p-4 rounded">
            Menunggu verifikasi pembayaran oleh admin.
        </div>
    @endif
</div>
@endsection
