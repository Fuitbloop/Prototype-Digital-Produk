@extends('layouts.admin')

@section('title', 'Tambah Produk Baru')

@section('content')
<div class="p-4 lg:p-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Tambah Produk Baru</h1>
        <p class="text-gray-600 mt-2">Tambahkan produk baru ke katalog</p>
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
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Title -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Judul</label>
                <input type="text"
                       name="title"
                       value="{{ old('title') }}"
                       required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                       placeholder="Nama produk">
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                <textarea name="description"
                          rows="4"
                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                          placeholder="Deskripsi produk">{{ old('description') }}</textarea>
            </div>

            <!-- Price and Bank -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Price -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp)</label>
                    <input type="number"
                           name="price"
                           value="{{ old('price') }}"
                           required
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                           placeholder="Harga produk">
                </div>

                <!-- Bank -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rekening Transfer</label>
                    <select name="bank_account_id"
                            required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                        <option value="">-- Pilih Bank --</option>
                        @foreach($banks as $bank)
                            <option value="{{ $bank->id }}" {{ old('bank_account_id') == $bank->id ? 'selected' : '' }}>
                                {{ $bank->bank_name }} - {{ $bank->account_number }}
                            </option>
                        @endforeach
                    </select>
                    <div class="mt-2">
                        <a href="{{ route('admin.bank-accounts.create') }}"
                           class="inline-flex items-center text-sm text-blue-600 hover:text-blue-700">
                            <i class='bx bx-plus mr-1'></i> Tambah Bank Baru
                        </a>
                    </div>
                </div>
            </div>

            <!-- File -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">File Produk</label>
                <input type="file"
                       name="file"
                       required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                <p class="mt-1 text-sm text-gray-500">Format yang didukung: PDF, ZIP, RAR, DOC, dll.</p>
            </div>

            <!-- Thumbnail -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Thumbnail (Opsional)</label>
                <input type="file"
                       name="thumbnail"
                       accept="image/*"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                <p class="mt-1 text-sm text-gray-500">Gambar thumbnail untuk produk</p>
            </div>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row sm:items-center space-y-3 sm:space-y-0 sm:space-x-3 pt-6 border-t border-gray-200">
                <button type="submit"
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all font-medium">
                    Simpan Produk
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
