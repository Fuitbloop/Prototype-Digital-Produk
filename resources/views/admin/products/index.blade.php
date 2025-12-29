@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
<div class="p-3 sm:p-4 lg:p-6">
    <!-- Header -->
    <div class="mb-4 sm:mb-6 lg:mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-900">Kelola Produk</h1>
                <p class="text-sm sm:text-base text-gray-600 mt-1">Kelola semua produk yang tersedia</p>
            </div>
            <a href="{{ route('admin.products.create') }}"
               class="mt-3 sm:mt-0 inline-flex items-center justify-center px-4 py-2.5 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors duration-300 w-full sm:w-auto">
                <i class='bx bx-plus mr-2'></i> Tambah Produk
            </a>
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

    <!-- Products Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 sm:px-6 border-b border-gray-200">
            <h2 class="text-base sm:text-lg font-bold text-gray-900">Daftar Produk</h2>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">Total {{ $products->total() }} produk</p>
        </div>

        <!-- Responsive Table Container -->
        <div class="overflow-x-auto -mx-2 sm:mx-0">
            <div class="inline-block min-w-full align-middle px-2 sm:px-0">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-3 sm:px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                                #
                            </th>
                            <th scope="col" class="px-3 sm:px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                                Thumbnail
                            </th>
                            <th scope="col" class="px-3 sm:px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap min-w-[150px]">
                                Judul
                            </th>
                            <th scope="col" class="px-3 sm:px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                                Harga
                            </th>
                            <th scope="col" class="px-3 sm:px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                                Bank
                            </th>
                            <th scope="col" class="px-3 sm:px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                                File
                            </th>
                            <th scope="col" class="px-3 sm:px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                                Dibuat
                            </th>
                            <th scope="col" class="px-3 sm:px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($products as $p)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <!-- ID -->
                            <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">#{{ $p->id }}</div>
                            </td>

                            <!-- Thumbnail -->
                            @php
                                $thumbnail = $p->thumbnail ?? $p->thumbnail_path ?? $p->thumbnail_url ?? null;
                                $filePath = $p->file_path ?? $p->file ?? null;
                            @endphp
                            <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap">
                                <div class="flex-shrink-0">
                                    @if($thumbnail)
                                        <img src="{{ asset('storage/'.$thumbnail) }}"
                                             alt="thumb-{{ $p->id }}"
                                             class="w-12 h-9 sm:w-16 sm:h-12 object-cover rounded border border-gray-200">
                                    @else
                                        <div class="w-12 h-9 sm:w-16 sm:h-12 flex items-center justify-center bg-gray-100 rounded border border-dashed border-gray-300">
                                            <i class='bx bx-image text-gray-400 text-sm sm:text-base'></i>
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- Title -->
                            <td class="px-3 sm:px-6 py-3 sm:py-4">
                                <div class="text-sm font-medium text-gray-900 max-w-[120px] sm:max-w-xs truncate" title="{{ $p->title }}">
                                    {{ $p->title }}
                                </div>
                            </td>

                            <!-- Price -->
                            <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-900">Rp {{ number_format($p->price) }}</div>
                            </td>

                            <!-- Bank -->
                            <td class="px-3 sm:px-6 py-3 sm:py-4">
                                @if(isset($p->bankAccount) && $p->bankAccount)
                                    <div class="text-sm">
                                        <div class="font-medium text-gray-900 truncate max-w-[80px] sm:max-w-none">{{ $p->bankAccount->bank_name }}</div>
                                        <div class="text-xs text-gray-500 truncate max-w-[80px] sm:max-w-none">{{ $p->bankAccount->account_number ?? '-' }}</div>
                                    </div>
                                @else
                                    <span class="text-sm text-gray-500">-</span>
                                @endif
                            </td>

                            <!-- File -->
                            <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap">
                                @if($filePath)
                                    <a href="{{ asset('storage/'.$filePath) }}"
                                       target="_blank"
                                       class="inline-flex items-center text-xs sm:text-sm text-blue-600 hover:text-blue-700">
                                        <i class='bx bx-link-external mr-1'></i> File
                                    </a>
                                @else
                                    <span class="text-xs sm:text-sm text-gray-500">-</span>
                                @endif
                            </td>

                            <!-- Created At -->
                            <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap">
                                <div class="text-xs sm:text-sm text-gray-500">
                                    {{ $p->created_at ? $p->created_at->format('d/m/Y') : '-' }}
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="px-3 sm:px-6 py-3 sm:py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('admin.products.edit', $p) }}"
                                       class="inline-flex items-center text-xs sm:text-sm text-blue-600 hover:text-blue-700 px-2 py-1 rounded hover:bg-blue-50 transition-colors">
                                        <i class='bx bx-edit mr-1'></i>
                                        <span class="hidden sm:inline">Edit</span>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Hapus produk ini?')"
                                                class="inline-flex items-center text-xs sm:text-sm text-red-600 hover:text-red-700 px-2 py-1 rounded hover:bg-red-50 transition-colors">
                                            <i class='bx bx-trash mr-1'></i>
                                            <span class="hidden sm:inline">Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-4 sm:px-6 py-8 sm:py-12 text-center">
                                <div class="text-gray-400 inline-flex flex-col items-center">
                                    <i class='bx bx-package text-3xl sm:text-4xl mb-3'></i>
                                    <p class="text-base sm:text-lg font-medium text-gray-900">Belum ada produk</p>
                                    <p class="text-xs sm:text-sm text-gray-500 mt-1 max-w-xs sm:max-w-md">Tambahkan produk baru untuk mulai menjual</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
    <div class="mt-4 sm:mt-6">
        <div class="overflow-x-auto">
            <div class="inline-block min-w-full">
                {{ $products->links('vendor.pagination.tailwind') }}
            </div>
        </div>
    </div>
    @endif
</div>

<style>
/* Custom scrollbar for better mobile experience */
.overflow-x-auto::-webkit-scrollbar {
    height: 6px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #a1a1a1;
}
</style>
@endsection
