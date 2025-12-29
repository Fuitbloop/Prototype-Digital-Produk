@extends('layouts.app')

@section('title', 'Checkout - ArulShop')

@section('content')
<div class="py-8 animate-fade-in">
    <div class="max-w-4xl mx-auto">
        <!-- Back Navigation -->
        <div class="mb-8">
            <a href="{{ route('cart.index') }}"
               class="inline-flex items-center text-gray-600 hover:text-primary-600
                      transition-colors duration-300 group">
                <i class='bx bx-chevron-left mr-2 group-hover:-translate-x-1
                   transition-transform'></i>
                Kembali ke Keranjang
            </a>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 mb-2">Checkout</h1>
        <p class="text-gray-600 mb-8">Lengkapi informasi pembayaran Anda</p>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Order Summary -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Ringkasan Pesanan</h2>

                    <div class="space-y-4">
                        @foreach($cart as $item)
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center mr-4">
                                    @if(isset($item['thumbnail']) && $item['thumbnail'])
                                        <img src="{{ asset('storage/'.$item['thumbnail']) }}"
                                             alt="{{ $item['title'] }}"
                                             class="w-full h-full object-cover rounded-lg">
                                    @else
                                        <i class='bx bx-package text-gray-400 text-xl'></i>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="font-medium text-gray-900">{{ $item['title'] }}</h3>
                                    <p class="text-sm text-gray-500">Rp {{ number_format($item['price']) }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">Rp {{ number_format($item['price']) }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Total -->
                    <div class="pt-4 mt-4 border-t border-gray-100">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-gray-900">Total</span>
                            <span class="text-2xl font-bold text-primary-600">
                                Rp {{ number_format($total) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Payment Form -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Informasi Pembayaran</h2>

                    <form action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Bank Selection -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-3">
                                Pilih Bank Tujuan
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($banks as $bank)
                                <label class="relative">
                                    <input type="radio" name="bank_id" value="{{ $bank->id }}"
                                           class="sr-only peer"
                                           {{ $loop->first ? 'checked' : '' }}>
                                    <div class="p-4 border-2 border-gray-200 rounded-xl
                                               peer-checked:border-primary-500 peer-checked:bg-primary-50
                                               hover:border-gray-300 transition-all duration-200
                                               cursor-pointer">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-blue-50 rounded-lg
                                                       flex items-center justify-center mr-3">
                                                <i class='bx bx-building-house text-blue-600'></i>
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-900">{{ $bank->bank_name }}</p>
                                                <p class="text-sm text-gray-600">{{ $bank->account_number }}</p>
                                                <p class="text-xs text-gray-500">a.n {{ $bank->account_owner }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Proof Image Upload -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-3">
                                Upload Bukti Transfer
                            </label>
                            <div class="border-2 border-dashed border-gray-300 rounded-xl
                                       p-8 text-center hover:border-primary-500
                                       transition-colors duration-200"
                                 id="uploadArea">
                                <input type="file" name="proof_image" id="proofImage"
                                       class="hidden" accept="image/*" required>
                                <i class='bx bx-cloud-upload text-4xl text-gray-400 mb-3'></i>
                                <p class="text-gray-600 mb-2">
                                    <span class="font-semibold">Klik untuk upload</span> atau drag & drop
                                </p>
                                <p class="text-sm text-gray-500">Format: JPG, PNG (max 2MB)</p>
                                <div id="preview" class="mt-4 hidden">
                                    <img id="previewImage" class="mx-auto max-h-48 rounded-lg">
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                                class="w-full py-4 bg-gradient-to-r from-primary-500
                                       to-primary-600 text-white font-bold rounded-xl
                                       shadow-lg hover:shadow-xl hover:-translate-y-0.5
                                       transition-all duration-300 flex items-center
                                       justify-center group text-lg">
                            <i class='bx bx-check-circle mr-3 text-xl'></i>
                            <span>Konfirmasi Pembayaran</span>
                        </button>

                        <!-- Security Note -->
                        <p class="text-xs text-gray-500 mt-4 text-center">
                            <i class='bx bx-lock-alt'></i>
                            Pembayaran Anda aman dan terenkripsi
                        </p>
                    </form>
                </div>
            </div>

            <!-- Payment Instructions -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sticky top-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Cara Pembayaran</h2>

                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-primary-600 font-bold text-sm">1</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Transfer ke Rekening</p>
                                <p class="text-sm text-gray-600">Transfer sesuai total ke rekening yang dipilih</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-primary-600 font-bold text-sm">2</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Upload Bukti Transfer</p>
                                <p class="text-sm text-gray-600">Upload screenshot bukti transfer</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-primary-600 font-bold text-sm">3</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Tunggu Verifikasi</p>
                                <p class="text-sm text-gray-600">Admin akan memverifikasi dalam 1x24 jam</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-primary-600 font-bold text-sm">4</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Akses Produk</p>
                                <p class="text-sm text-gray-600">Setelah diverifikasi, produk dapat diakses</p>
                            </div>
                        </div>
                    </div>

                    <!-- Important Notes -->
                    <div class="mt-8 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
                        <div class="flex items-start">
                            <i class='bx bx-info-circle text-yellow-600 text-xl mr-3 mt-0.5'></i>
                            <div>
                                <p class="font-medium text-yellow-800 mb-1">Penting!</p>
                                <p class="text-sm text-yellow-700">
                                    Pastikan total transfer sesuai dengan jumlah yang tertera.
                                    Upload bukti transfer yang jelas dan terbaca.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Support Info -->
                    <div class="mt-6 p-4 bg-gray-50 rounded-xl">
                        <p class="text-sm text-gray-600 mb-2">
                            <i class='bx bx-support mr-2'></i>
                            Butuh bantuan?
                        </p>
                        <p class="text-sm text-gray-800 font-medium">
                            Hubungi: 0812-3456-7890
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('proofImage');
    const preview = document.getElementById('preview');
    const previewImage = document.getElementById('previewImage');

    // Click to upload
    uploadArea.addEventListener('click', () => {
        fileInput.click();
    });

    // Drag and drop
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('border-primary-500', 'bg-primary-50');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('border-primary-500', 'bg-primary-50');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('border-primary-500', 'bg-primary-50');

        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            previewFile(e.dataTransfer.files[0]);
        }
    });

    // File input change
    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length) {
            previewFile(e.target.files[0]);
        }
    });

    function previewFile(file) {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImage.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            alert('Harap upload file gambar');
            fileInput.value = '';
        }
    }

    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const button = this.querySelector('button[type="submit"]');
        const originalText = button.innerHTML;

        if (!fileInput.files.length) {
            e.preventDefault();
            alert('Harap upload bukti transfer');
            return;
        }

        button.innerHTML = `
            <div class="flex items-center justify-center">
                <i class='bx bx-loader-alt animate-spin mr-3'></i>
                <span>Memproses...</span>
            </div>
        `;
        button.disabled = true;
    });
});
</script>

<style>
#uploadArea {
    cursor: pointer;
    transition: all 0.3s ease;
}

#uploadArea:hover {
    border-color: #0ea5e9;
    background-color: #f0f9ff;
}
</style>
@endsection
