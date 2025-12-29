@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="p-3 sm:p-4 lg:p-6">
    <!-- Header -->
    <div class="mb-4 sm:mb-6 lg:mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900">Verifikasi Pembayaran</h1>
                <p class="text-sm sm:text-base text-gray-600 mt-1">Kelola dan verifikasi semua pembayaran dari pengguna</p>
            </div>
            <div class="flex items-center gap-2 mt-3 sm:mt-0">
                <span class="text-xs sm:text-sm text-gray-600 bg-gray-100 px-3 py-1.5 rounded-lg">
                    Total: {{ $allPayments->count() }}
                </span>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-green-50 border border-green-200 text-green-700 text-sm sm:text-base rounded-lg">
            <div class="flex items-center">
                <i class='bx bx-check-circle text-green-600 text-lg sm:text-xl mr-2'></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 sm:mb-6 p-3 sm:p-4 bg-red-50 border border-red-200 text-red-700 text-sm sm:text-base rounded-lg">
            <div class="flex items-center">
                <i class='bx bx-error-circle text-red-600 text-lg sm:text-xl mr-2'></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Filter Tabs -->
    <div class="mb-4 sm:mb-6 bg-white rounded-xl shadow-sm border border-gray-200 p-3 sm:p-4">
        <div class="flex flex-wrap gap-1 sm:gap-2">
            <a href="{{ route('admin.payments.index') }}"
               class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition-colors duration-200 {{ $currentStatus == null ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <i class='bx bx-list-ul mr-1.5 sm:mr-2'></i>
                Semua
                <span class="ml-1.5 sm:ml-2 bg-gray-200 text-gray-700 text-xs px-1.5 py-0.5 rounded">
                    {{ $allPayments->count() }}
                </span>
            </a>

            <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}"
               class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition-colors duration-200 {{ $currentStatus == 'pending' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <i class='bx bx-time mr-1.5 sm:mr-2'></i>
                Menunggu
                <span class="ml-1.5 sm:ml-2 bg-yellow-100 text-yellow-800 text-xs px-1.5 py-0.5 rounded">
                    {{ $pendingCount }}
                </span>
            </a>

            <a href="{{ route('admin.payments.index', ['status' => 'approved']) }}"
               class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition-colors duration-200 {{ $currentStatus == 'approved' ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <i class='bx bx-check-circle mr-1.5 sm:mr-2'></i>
                Disetujui
                <span class="ml-1.5 sm:ml-2 bg-green-100 text-green-800 text-xs px-1.5 py-0.5 rounded">
                    {{ $approvedCount }}
                </span>
            </a>

            <a href="{{ route('admin.payments.index', ['status' => 'rejected']) }}"
               class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 rounded-lg text-xs sm:text-sm font-medium transition-colors duration-200 {{ $currentStatus == 'rejected' ? 'bg-red-100 text-red-800 border border-red-200' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                <i class='bx bx-x-circle mr-1.5 sm:mr-2'></i>
                Ditolak
                <span class="ml-1.5 sm:ml-2 bg-red-100 text-red-800 text-xs px-1.5 py-0.5 rounded">
                    {{ $rejectedCount }}
                </span>
            </a>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 sm:px-6 border-b border-gray-200">
            <h2 class="text-base sm:text-lg font-bold text-gray-900">Daftar Pembayaran</h2>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                @if($currentStatus)
                    Status: <span class="font-medium capitalize">{{ $currentStatus }}</span>
                    • {{ $payments->count() }} pembayaran
                @else
                    Semua status • {{ $payments->count() }} pembayaran
                @endif
            </p>
        </div>

        @if($payments->count() > 0)
        <!-- Mobile View (Cards) -->
        <div class="block lg:hidden divide-y divide-gray-200">
            @foreach($payments as $payment)
            <div class="p-3 sm:p-4 hover:bg-gray-50 transition-colors duration-200">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1 min-w-0">
                        <!-- ID & Status -->
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-xs sm:text-sm font-bold text-gray-900">#{{ $payment->order->id }}</span>
                            @if($payment->status === 'pending')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full mr-1 animate-pulse"></span>
                                    Menunggu
                                </span>
                            @elseif($payment->status === 'approved')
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

                        <!-- User Info -->
                        <div class="mb-2">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $payment->order->user->name }}</p>
                            <p class="text-xs text-gray-500 truncate mt-0.5">{{ $payment->order->user->email }}</p>
                        </div>

                        <!-- Bank & Amount -->
                        <div class="grid grid-cols-2 gap-3 mb-3">
                            <div>
                                <p class="text-xs text-gray-500">Bank</p>
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $payment->bank_name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $payment->account_number ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Total</p>
                                <p class="text-sm font-bold text-gray-900">Rp {{ number_format($payment->order->total_price) }}</p>
                            </div>
                        </div>

                        <!-- Date & Actions -->
                        <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                            <div>
                                <p class="text-xs text-gray-500">Tanggal</p>
                                <p class="text-xs font-medium text-gray-900">
                                    {{ $payment->created_at?->format('d/m/Y') ?? '-' }}
                                </p>
                            </div>

                            <div class="flex items-center space-x-2">
                                @if($payment->proof_image)
                                <a href="{{ asset('storage/'.$payment->proof_image) }}"
                                   target="_blank"
                                   class="inline-flex items-center text-xs text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded">
                                    <i class='bx bx-image mr-1'></i> Bukti
                                </a>
                                @endif

                                <div class="flex items-center space-x-1">
                                    @if($payment->status === 'pending')
                                    <form action="{{ route('admin.payments.approve', $payment) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                onclick="return confirm('Setujui pembayaran ini?')"
                                                class="inline-flex items-center text-xs text-green-600 hover:text-green-700 bg-green-50 hover:bg-green-100 px-2 py-1 rounded">
                                            <i class='bx bx-check mr-1'></i> Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                onclick="return confirm('Tolak pembayaran ini?')"
                                                class="inline-flex items-center text-xs text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 px-2 py-1 rounded">
                                            <i class='bx bx-x mr-1'></i> Tolak
                                        </button>
                                    </form>
                                    @endif

                                    <!-- Tombol Hapus untuk semua status kecuali pending -->
                                    @if($payment->status !== 'pending')
                                    <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Hapus data pembayaran ini? Tindakan ini tidak dapat dibatalkan.')"
                                                class="inline-flex items-center text-xs text-gray-600 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 px-2 py-1 rounded">
                                            <i class='bx bx-trash mr-1'></i> Hapus
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Desktop View (Table) -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                            Order ID
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                            Pengguna
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                            Total
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                            Bank
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                            Bukti
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                            Tanggal
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($payments as $payment)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <!-- Order ID -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">#{{ $payment->order->id }}</div>
                        </td>

                        <!-- User -->
                        <td class="px-6 py-4">
                            <div class="text-sm">
                                <div class="font-medium text-gray-900">{{ $payment->order->user->name }}</div>
                                <div class="text-xs text-gray-500 mt-0.5">{{ $payment->order->user->email }}</div>
                            </div>
                        </td>

                        <!-- Total -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold text-gray-900">Rp {{ number_format($payment->order->total_price) }}</div>
                        </td>

                        <!-- Bank -->
                        <td class="px-6 py-4">
                            <div class="text-sm">
                                <div class="font-medium text-gray-900">{{ $payment->bank_name }}</div>
                                <div class="text-xs text-gray-500 mt-0.5">{{ $payment->account_number ?? '-' }}</div>
                            </div>
                        </td>

                        <!-- Proof Image -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($payment->proof_image)
                                <a href="{{ asset('storage/'.$payment->proof_image) }}"
                                   target="_blank"
                                   class="inline-flex items-center text-sm text-blue-600 hover:text-blue-700 font-medium bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors duration-200">
                                    <i class='bx bx-image mr-1'></i> Lihat Bukti
                                </a>
                            @else
                                <span class="text-sm text-gray-500">-</span>
                            @endif
                        </td>

                        <!-- Status -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($payment->status === 'pending')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-200">
                                    <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2 animate-pulse"></span>
                                    Menunggu
                                </span>
                            @elseif($payment->status === 'approved')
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

                        <!-- Created At -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-500">{{ $payment->created_at?->format('d M Y') ?? '-' }}</div>
                            <div class="text-xs text-gray-400">{{ $payment->created_at?->format('H:i') ?? '' }}</div>
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-2">
                                @if($payment->status === 'pending')
                                    <form action="{{ route('admin.payments.approve', $payment) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                onclick="return confirm('Setujui pembayaran ini?')"
                                                class="inline-flex items-center text-green-600 hover:text-green-700 font-medium text-sm bg-green-50 hover:bg-green-100 px-3 py-1.5 rounded-lg transition-colors duration-200">
                                            <i class='bx bx-check mr-1'></i> Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                onclick="return confirm('Tolak pembayaran ini?')"
                                                class="inline-flex items-center text-red-600 hover:text-red-700 font-medium text-sm bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors duration-200">
                                            <i class='bx bx-x mr-1'></i> Tolak
                                        </button>
                                    </form>
                                @endif

                                <!-- Tombol Hapus untuk semua status kecuali pending -->
                                @if($payment->status !== 'pending')
                                <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Hapus data pembayaran ini? Tindakan ini tidak dapat dibatalkan.')"
                                            class="inline-flex items-center text-gray-600 hover:text-gray-700 font-medium text-sm bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg transition-colors duration-200">
                                        <i class='bx bx-trash mr-1'></i> Hapus
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <!-- Empty State -->
        <div class="p-6 sm:p-8 lg:p-12 text-center">
            <div class="text-gray-400 inline-flex flex-col items-center">
                <i class='bx bx-credit-card text-3xl sm:text-4xl lg:text-5xl mb-3'></i>
                <p class="text-base sm:text-lg lg:text-xl font-medium text-gray-900">
                    @if($currentStatus)
                        Tidak ada pembayaran dengan status "{{ $currentStatus }}"
                    @else
                        Belum ada pembayaran
                    @endif
                </p>
                <p class="text-xs sm:text-sm text-gray-500 mt-1 max-w-xs sm:max-w-md">
                    @if($currentStatus)
                        Tidak ditemukan data pembayaran dengan status yang dipilih.
                    @else
                        Tidak ada pembayaran yang perlu diverifikasi saat ini.
                    @endif
                </p>
            </div>
        </div>
        @endif
    </div>

    <!-- Pagination Section - Hanya tampil jika menggunakan pagination -->
    @php
        $hasPagination = method_exists($payments, 'hasPages') && $payments->hasPages();
    @endphp

    @if($hasPagination)
    <div class="mt-4 sm:mt-6">
        <div class="overflow-x-auto">
            <div class="inline-block min-w-full">
                {{ $payments->links('vendor.pagination.tailwind') }}
            </div>
        </div>
    </div>
    @endif
</div>

<style>
/* Custom scrollbar for better mobile experience */
.overflow-x-auto::-webkit-scrollbar {
    height: 4px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 2px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 2px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #a1a1a1;
}

/* Better touch targets for mobile */
@media (max-width: 640px) {
    a, button {
        min-height: 32px;
        min-width: 32px;
    }
}
</style>
@endsection
