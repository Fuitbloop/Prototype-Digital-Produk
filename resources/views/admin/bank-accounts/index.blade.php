@extends('layouts.admin')

@section('title', 'Kelola Rekening Bank')

@section('content')
<div class="p-4 lg:p-6">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Kelola Rekening Bank</h1>
            <p class="text-gray-600 mt-2">Kelola semua rekening bank untuk pembayaran</p>
        </div>
        <a href="{{ route('admin.bank-accounts.create') }}"
           class="mt-4 lg:mt-0 inline-flex items-center px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition-all">
            <i class='bx bx-plus mr-2'></i> Tambah Rekening
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
            <div class="flex items-center">
                <i class='bx bx-check-circle text-green-600 text-xl mr-3'></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Bank Accounts Table -->
    <div class="bg-white rounded-xl lg:rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto table-responsive">
            <table class="w-full min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                            #
                        </th>
                        <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                            Bank
                        </th>
                        <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                            No Rekening
                        </th>
                        <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                            Pemilik
                        </th>
                        <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                            Status
                        </th>
                        <th class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider whitespace-nowrap">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($accounts as $account)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <!-- ID -->
                        <td class="px-4 lg:px-6 py-3 lg:py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">#{{ $account->id }}</div>
                        </td>

                        <!-- Bank Name -->
                        <td class="px-4 lg:px-6 py-3 lg:py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $account->bank_name }}</div>
                        </td>

                        <!-- Account Number -->
                        <td class="px-4 lg:px-6 py-3 lg:py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $account->account_number }}</div>
                        </td>

                        <!-- Account Owner -->
                        <td class="px-4 lg:px-6 py-3 lg:py-4">
                            <div class="text-sm text-gray-900">{{ $account->account_owner }}</div>
                        </td>

                        <!-- Status -->
                        <td class="px-4 lg:px-6 py-3 lg:py-4 whitespace-nowrap">
                            @if($account->is_active)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                            bg-green-100 text-green-800">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                            bg-red-100 text-red-800">
                                    <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="px-4 lg:px-6 py-3 lg:py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-3">
                                <a href="{{ route('admin.bank-accounts.edit', $account) }}"
                                   class="inline-flex items-center text-sm text-blue-600 hover:text-blue-700">
                                    <i class='bx bx-edit mr-1'></i> Edit
                                </a>
                                <form action="{{ route('admin.bank-accounts.toggle', $account) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            onclick="return confirm('{{ $account->is_active ? 'Nonaktifkan' : 'Aktifkan' }} rekening ini?')"
                                            class="inline-flex items-center text-sm {{ $account->is_active ? 'text-yellow-600 hover:text-yellow-700' : 'text-green-600 hover:text-green-700' }}">
                                        <i class='bx bx-{{ $account->is_active ? 'toggle-right' : 'toggle-left' }} mr-1'></i>
                                        {{ $account->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
