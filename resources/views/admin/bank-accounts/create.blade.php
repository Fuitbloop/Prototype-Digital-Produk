@extends('layouts.admin')

@section('title', 'Tambah Rekening Baru')

@section('content')
<div class="p-4 lg:p-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Tambah Rekening Baru</h1>
        <p class="text-gray-600 mt-2">Tambahkan rekening bank baru untuk pembayaran</p>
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
        <form action="{{ route('admin.bank-accounts.store') }}" method="POST">
            @csrf

            <!-- Bank Name -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Bank</label>
                <input type="text"
                       name="bank_name"
                       value="{{ old('bank_name') }}"
                       required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                       placeholder="Contoh: BCA, Mandiri, BRI, dll.">
            </div>

            <!-- Account Number -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">No Rekening</label>
                <input type="text"
                       name="account_number"
                       value="{{ old('account_number') }}"
                       required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                       placeholder="Nomor rekening">
            </div>

            <!-- Account Owner -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pemilik</label>
                <input type="text"
                       name="account_owner"
                       value="{{ old('account_owner') }}"
                       required
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                       placeholder="Nama pemilik rekening">
            </div>

            <!-- Status -->
            <div class="mb-6">
                <div class="flex items-center">
                    <input type="checkbox"
                           name="is_active"
                           id="is_active"
                           {{ old('is_active', true) ? 'checked' : '' }}
                           class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="is_active" class="ml-2 block text-sm text-gray-700">
                        Aktifkan rekening ini
                    </label>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row sm:items-center space-y-3 sm:space-y-0 sm:space-x-3 pt-6 border-t border-gray-200">
                <button type="submit"
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all font-medium">
                    Simpan Rekening
                </button>
                <a href="{{ route('admin.bank-accounts.index') }}"
                   class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-all font-medium text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
