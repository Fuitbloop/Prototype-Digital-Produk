@extends('layouts.admin')

@section('title', 'Dashboard Admin - ArulShop')

@section('content')
<div class="p-3 sm:p-4 lg:p-6">
    <!-- Header -->
    <div class="mb-4 sm:mb-6 lg:mb-8">
        <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900">Dashboard Admin</h1>
        <p class="text-sm sm:text-base text-gray-600 mt-1 sm:mt-2">Overview sistem dan manajemen pesanan</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 lg:gap-6 mb-6 sm:mb-8 lg:mb-10">
        <!-- Total Orders -->
        <div class="bg-white rounded-lg sm:rounded-xl shadow-sm border border-gray-200 p-3 sm:p-4 lg:p-5 hover:shadow-md transition-all duration-300">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 bg-blue-50 rounded-lg lg:rounded-xl flex items-center justify-center mr-3 lg:mr-4">
                    <i class='bx bx-package text-blue-600 text-xl sm:text-2xl lg:text-3xl'></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs sm:text-sm lg:text-base text-gray-500 font-medium truncate">Total Pesanan</p>
                    <p class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-900 mt-0.5 sm:mt-1">{{ $orders->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="bg-white rounded-lg sm:rounded-xl shadow-sm border border-gray-200 p-3 sm:p-4 lg:p-5 hover:shadow-md transition-all duration-300">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 bg-yellow-50 rounded-lg lg:rounded-xl flex items-center justify-center mr-3 lg:mr-4">
                    <i class='bx bx-time text-yellow-600 text-xl sm:text-2xl lg:text-3xl'></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs sm:text-sm lg:text-base text-gray-500 font-medium truncate">Menunggu</p>
                    <p class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-900 mt-0.5 sm:mt-1">
                        {{ $orders->where('status', 'pending')->count() }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Approved Orders -->
        <div class="bg-white rounded-lg sm:rounded-xl shadow-sm border border-gray-200 p-3 sm:p-4 lg:p-5 hover:shadow-md transition-all duration-300">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 bg-green-50 rounded-lg lg:rounded-xl flex items-center justify-center mr-3 lg:mr-4">
                    <i class='bx bx-check-circle text-green-600 text-xl sm:text-2xl lg:text-3xl'></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs sm:text-sm lg:text-base text-gray-500 font-medium truncate">Disetujui</p>
                    <p class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-900 mt-0.5 sm:mt-1">
                        {{ $orders->where('status', 'approved')->count() }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Rejected Orders -->
        <div class="bg-white rounded-lg sm:rounded-xl shadow-sm border border-gray-200 p-3 sm:p-4 lg:p-5 hover:shadow-md transition-all duration-300">
            <div class="flex items-center">
                <div class="w-10 h-10 sm:w-12 sm:h-12 lg:w-14 lg:h-14 bg-red-50 rounded-lg lg:rounded-xl flex items-center justify-center mr-3 lg:mr-4">
                    <i class='bx bx-x-circle text-red-600 text-xl sm:text-2xl lg:text-3xl'></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs sm:text-sm lg:text-base text-gray-500 font-medium truncate">Ditolak</p>
                    <p class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-900 mt-0.5 sm:mt-1">
                        {{ $orders->where('status', 'rejected')->count() }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-6 sm:mb-8 lg:mb-10">
        <!-- Total Revenue -->
        <div class="bg-white rounded-lg sm:rounded-xl lg:rounded-2xl shadow-sm border border-gray-200 p-4 sm:p-5 lg:p-6">
            <div class="flex items-center justify-between mb-3 sm:mb-4">
                <div>
                    <h2 class="text-base sm:text-lg lg:text-xl font-bold text-gray-900">Total Pendapatan</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">Semua pesanan yang disetujui</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-green-50 rounded-lg lg:rounded-xl flex items-center justify-center">
                    <i class='bx bx-money text-green-600 text-xl sm:text-2xl'></i>
                </div>
            </div>
            <div class="flex items-baseline">
                <span class="text-2xl sm:text-3xl lg:text-4xl font-bold text-green-600">
                    Rp {{ number_format($orders->where('status', 'approved')->sum('total_price')) }}
                </span>
            </div>
            <div class="mt-3 sm:mt-4 pt-3 sm:pt-4 border-t border-gray-100">
                <p class="text-xs sm:text-sm text-gray-600">
                    <span class="font-medium">{{ $orders->where('status', 'approved')->count() }}</span> pesanan sukses
                </p>
            </div>
        </div>

        <!-- Average Order Value -->
        <div class="bg-white rounded-lg sm:rounded-xl lg:rounded-2xl shadow-sm border border-gray-200 p-4 sm:p-5 lg:p-6">
            <div class="flex items-center justify-between mb-3 sm:mb-4">
                <div>
                    <h2 class="text-base sm:text-lg lg:text-xl font-bold text-gray-900">Rata-rata Pesanan</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">Nilai rata-rata per pesanan</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-purple-50 rounded-lg lg:rounded-xl flex items-center justify-center">
                    <i class='bx bx-trending-up text-purple-600 text-xl sm:text-2xl'></i>
                </div>
            </div>
            <div class="flex items-baseline">
                @php
                    $approvedOrders = $orders->where('status', 'approved');
                    $totalApproved = $approvedOrders->count();
                    $totalRevenue = $approvedOrders->sum('total_price');
                    $averageOrder = $totalApproved > 0 ? $totalRevenue / $totalApproved : 0;
                @endphp
                <span class="text-2xl sm:text-3xl lg:text-4xl font-bold text-purple-600">
                    Rp {{ number_format($averageOrder) }}
                </span>
            </div>
            <div class="mt-3 sm:mt-4 pt-3 sm:pt-4 border-t border-gray-100">
                <p class="text-xs sm:text-sm text-gray-600">
                    Berdasarkan <span class="font-medium">{{ $totalApproved }}</span> pesanan yang disetujui
                </p>
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="bg-white rounded-lg sm:rounded-xl lg:rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-3 sm:px-4 lg:px-6 py-3 sm:py-4 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base sm:text-lg lg:text-xl font-bold text-gray-900">Pesanan Terbaru</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">10 pesanan terakhir yang masuk</p>
                </div>
                <a href="{{ route('admin.payments.index') }}"
                   class="text-xs sm:text-sm text-blue-600 hover:text-blue-700 font-medium inline-flex items-center bg-blue-50 hover:bg-blue-100 px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg transition-colors duration-200">
                    Lihat Semua <i class='bx bx-chevron-right ml-1'></i>
                </a>
            </div>
        </div>

        <!-- Mobile View (Cards) -->
        <div class="block lg:hidden divide-y divide-gray-200">
            @forelse($orders->take(10) as $order)
            <div class="p-3 sm:p-4 hover:bg-gray-50 transition-colors duration-200">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-xs sm:text-sm font-bold text-gray-900">#{{ $order->id }}</span>
                            @if($order->status === 'pending')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full mr-1 animate-pulse"></span>
                                    Menunggu
                                </span>
                            @elseif($order->status === 'approved')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1"></span>
                                    Disetujui
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full mr-1"></span>
                                    Ditolak
                                </span>
                            @endif
                        </div>
                        <div class="mb-2">
                            <p class="text-xs sm:text-sm font-medium text-gray-900 truncate">{{ $order->user->name }}</p>
                            <p class="text-xs text-gray-500 truncate mt-0.5">{{ $order->user->email }}</p>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                            <div>
                                <p class="text-xs text-gray-500">Total</p>
                                <p class="text-sm sm:text-base font-bold text-gray-900">Rp {{ number_format($order->total_price) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500">{{ $order->created_at->format('d/m/Y') }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $order->created_at->format('H:i') }}</p>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('admin.payments.index') }}"
                       class="text-blue-600 hover:text-blue-700 ml-2 mt-1 flex-shrink-0">
                        <i class='bx bx-chevron-right text-xl'></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="p-6 sm:p-8 text-center">
                <div class="text-gray-400 inline-flex flex-col items-center">
                    <i class='bx bx-package text-3xl sm:text-4xl mb-3'></i>
                    <p class="text-sm sm:text-base font-medium text-gray-900">Belum ada pesanan</p>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1 max-w-xs">Tidak ada pesanan yang perlu dikelola saat ini</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Desktop View (Table) -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">ID Pesanan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Pelanggan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Total</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($orders->take(10) as $order)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">#{{ $order->id }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm">
                                <div class="font-medium text-gray-900">{{ $order->user->name }}</div>
                                <div class="text-xs text-gray-500 mt-0.5">{{ $order->user->email }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold text-gray-900">Rp {{ number_format($order->total_price) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($order->status === 'pending')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-200">
                                    <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2 animate-pulse"></span>
                                    Menunggu
                                </span>
                            @elseif($order->status === 'approved')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                    Disetujui
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                                    <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                    Ditolak
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y') }}</div>
                            <div class="text-xs text-gray-400">{{ $order->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <a href="{{ route('admin.payments.index') }}"
                               class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium text-sm bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors duration-200">
                                Detail <i class='bx bx-chevron-right ml-1 text-base'></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="text-gray-400 inline-flex flex-col items-center">
                                <i class='bx bx-package text-4xl mb-3'></i>
                                <p class="text-lg font-medium text-gray-900">Belum ada pesanan</p>
                                <p class="text-gray-500 mt-1 text-sm max-w-md">Tidak ada pesanan yang perlu dikelola saat ini. Semua pesanan akan muncul di sini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
