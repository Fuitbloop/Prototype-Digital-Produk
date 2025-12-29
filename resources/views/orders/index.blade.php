@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Pesanan Saya</h1>

@if($orders->isEmpty())
    <p>Belum ada pesanan.</p>
@else
<table class="w-full bg-white shadow rounded">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3">ID</th>
            <th class="p-3">Total</th>
            <th class="p-3">Status</th>
            <th class="p-3">Tanggal</th>
            <th class="p-3"></th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr class="border-t">
            <td class="p-3 text-center">#{{ $order->id }}</td>
            <td class="p-3 text-center">Rp {{ number_format($order->total_price) }}</td>
            <td class="p-3 text-center">
                <span class="px-3 py-1 rounded text-white text-sm
                    {{ $order->status === 'approved' ? 'bg-green-500' : ($order->status === 'rejected' ? 'bg-red-500' : 'bg-yellow-500') }}">
                    {{ ucfirst($order->status) }}
                </span>
            </td>
            <td class="p-3 text-center">{{ $order->created_at->format('d M Y') }}</td>
            <td class="p-3 text-center">
                <a href="{{ route('orders.show', $order) }}"
                   class="text-blue-600 hover:underline">
                    Detail
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif
@endsection
