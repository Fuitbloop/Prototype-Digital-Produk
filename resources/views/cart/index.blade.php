@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6 text-gray-900">Keranjang Belanja</h1>

    @if(empty($cart))
        <div class="bg-white p-8 rounded-xl shadow text-center">
            <p class="text-gray-500">Keranjang masih kosong.</p>
            <a href="{{ route('products.index') }}"
               class="inline-block mt-4 text-primary-600 hover:underline">
                Lihat Produk
            </a>
        </div>
    @else
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-4 text-left">Produk</th>
                        <th class="p-4 text-center">Harga</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $item)
                        <tr class="border-t">
                            <td class="p-4 font-medium text-gray-800">
                                {{ $item['title'] }}
                            </td>
                            <td class="p-4 text-center text-gray-700">
                                Rp {{ number_format($item['price']) }}
                            </td>
                            <td class="p-4 text-center">
                                <form method="POST" action="{{ route('cart.remove', $id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-500 hover:underline text-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end mt-6">
            <a href="{{ route('checkout.index') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl font-medium shadow">
                Lanjut ke Checkout
            </a>
        </div>
    @endif
</div>
@endsection
