@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<div class="p-4 lg:p-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Edit Produk</h1>
        <p class="text-gray-600 mt-2">Perbarui informasi produk</p>
    </div>

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
            <div class="flex items-center mb-2">
                <i class='bx bx-error text-red-600 text-xl mr-3'></i>
                <span class="font-medium">Terdapat kesalahan:</span>
            </div>
            <ul class="list-disc list-inside ml-8 text-sm">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <div class="bg-white rounded-xl lg:rounded-2xl shadow-sm border border-gray-200 p-4 lg:p-6">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Title -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Judul</label>
                <input type="text"
                       name="title"
                       value="{{ old('title', $product->title) }}"
                       required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description"
                          rows="4"
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Price and Bank -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Price -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp)</label>
                    <input type="number"
                           name="price"
                           value="{{ old('price', $product->price) }}"
                           required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                </div>

                <!-- Bank -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rekening Transfer</label>
                    <select name="bank_account_id"
                            required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                        @foreach($banks as $bank)
                            <option value="{{ $bank->id }}" {{ $product->bank_account_id == $bank->id ? 'selected' : '' }}>
                                {{ $bank->bank_name }} - {{ $bank->account_number }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- File -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">File Produk</label>
                @if($product->file_path)
                    <div class="mb-3 p-3 bg-gray-50 rounded-lg border">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class='bx bx-file text-gray-600 text-xl mr-3'></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">File saat ini</p>
                                    <p class="text-xs text-gray-500 truncate max-w-xs">{{ basename($product->file_path) }}</p>
                                </div>
                            </div>
                            <a href="{{ asset('storage/'.$product->file_path) }}"
                               target="_blank"
                               class="text-sm text-blue-600 hover:text-blue-700">
                                Lihat
                            </a>
                        </div>
                    </div>
                @endif
                <input type="file"
                       name="file"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                <p class="mt-1 text-sm text-gray-500">Unggah file baru untuk mengganti file saat ini</p>
            </div>

            <!-- Thumbnail -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Thumbnail</label>
                @if($product->thumbnail)
                    <div class="mb-3">
                        <img src="{{ asset('storage/'.$product->thumbnail) }}"
                             alt="Current thumbnail"
                             class="w-32 h-24 object-cover rounded-lg border border-gray-300">
                    </div>
                @endif
                <input type="file"
                       name="thumbnail"
                       accept="image/*"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
            </div>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row sm:items-center space-y-3 sm:space-y-0 sm:space-x-3 pt-6 border-t border-gray-200">
                <button type="submit"
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all font-medium">
                    Update Produk
                </button>
                <a href="{{ route('admin.products.index') }}"
                   class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-all font-medium text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
