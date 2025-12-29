@extends('layouts.app')

@section('title', 'Daftar Akun Baru - ArulShop')

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center py-8 px-4">
    <div class="w-full max-w-md">
        <!-- Back to Home Button -->
        <div class="mb-6">
            <a href="{{ route('home') }}"
               class="inline-flex items-center text-gray-600 hover:text-primary-600
                      transition-colors duration-300 group">
                <i class='bx bx-chevron-left mr-2 group-hover:-translate-x-1
                   transition-transform'></i>
                Kembali ke Beranda
            </a>
        </div>

        <!-- Register Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100
                   overflow-hidden animate-slide-up">
            <!-- Card Header -->
            <div class="bg-gradient-to-r from-primary-50 to-blue-50
                       px-6 py-8 text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-600
                           rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class='bx bx-user-plus text-white text-2xl'></i>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                    Daftar Akun Baru
                </h1>
                <p class="text-gray-600 mt-2">
                    Bergabunglah dan mulai jelajahi materi bahasa Inggris premium
                </p>
            </div>

            <!-- Card Body -->
            <div class="px-6 py-8">
                <!-- Error Messages -->
                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200
                               rounded-xl animate-shake">
                        <div class="flex items-center">
                            <i class='bx bx-error text-red-500 text-xl mr-3'></i>
                            <div>
                                @foreach($errors->all() as $error)
                                    <p class="text-red-700 text-sm">{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Register Form -->
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Name Input -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center
                                       pointer-events-none">
                                <i class='bx bx-user text-gray-400 group-focus-within:text-primary-500'></i>
                            </div>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   autofocus
                                   class="pl-10 w-full px-4 py-3 border border-gray-300
                                          rounded-xl focus:ring-2 focus:ring-primary-500
                                          focus:border-transparent transition-all duration-300
                                          focus:shadow-lg focus:shadow-primary-500/10
                                          placeholder-gray-400"
                                   placeholder="Nama lengkap Anda">
                        </div>
                    </div>

                    <!-- Email Input -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat Email
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center
                                       pointer-events-none">
                                <i class='bx bx-envelope text-gray-400 group-focus-within:text-primary-500'></i>
                            </div>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   class="pl-10 w-full px-4 py-3 border border-gray-300
                                          rounded-xl focus:ring-2 focus:ring-primary-500
                                          focus:border-transparent transition-all duration-300
                                          focus:shadow-lg focus:shadow-primary-500/10
                                          placeholder-gray-400"
                                   placeholder="you@example.com">
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kata Sandi
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center
                                       pointer-events-none">
                                <i class='bx bx-lock-alt text-gray-400 group-focus-within:text-primary-500'></i>
                            </div>
                            <input type="password"
                                   name="password"
                                   required
                                   class="pl-10 w-full px-4 py-3 border border-gray-300
                                          rounded-xl focus:ring-2 focus:ring-primary-500
                                          focus:border-transparent transition-all duration-300
                                          focus:shadow-lg focus:shadow-primary-500/10
                                          placeholder-gray-400"
                                   placeholder="Minimal 8 karakter">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <button type="button"
                                        onclick="togglePassword(this)"
                                        class="text-gray-400 hover:text-gray-600">
                                    <i class='bx bx-hide'></i>
                                </button>
                            </div>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">
                            Gunakan kombinasi huruf, angka, dan simbol
                        </p>
                    </div>

                    <!-- Confirm Password Input -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Konfirmasi Kata Sandi
                        </label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center
                                       pointer-events-none">
                                <i class='bx bx-lock-alt text-gray-400 group-focus-within:text-primary-500'></i>
                            </div>
                            <input type="password"
                                   name="password_confirmation"
                                   required
                                   class="pl-10 w-full px-4 py-3 border border-gray-300
                                          rounded-xl focus:ring-2 focus:ring-primary-500
                                          focus:border-transparent transition-all duration-300
                                          focus:shadow-lg focus:shadow-primary-500/10
                                          placeholder-gray-400"
                                   placeholder="Ulangi kata sandi">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <button type="button"
                                        onclick="togglePassword(this)"
                                        class="text-gray-400 hover:text-gray-600">
                                    <i class='bx bx-hide'></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Terms Agreement -->
                    <div class="flex items-start">
                        <input type="checkbox"
                               name="terms"
                               id="terms"
                               required
                               class="mt-1 w-4 h-4 text-primary-600 border-gray-300
                                      rounded focus:ring-primary-500">
                        <label for="terms" class="ml-2 text-sm text-gray-600">
                            Saya menyetujui
                            <a href="#" class="text-primary-600 hover:text-primary-700 font-medium">
                                Syarat & Ketentuan
                            </a>
                            dan
                            <a href="#" class="text-primary-600 hover:text-primary-700 font-medium">
                                Kebijakan Privasi
                            </a>
                            ArulShop
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            class="w-full py-3.5 bg-gradient-to-r from-primary-500
                                   to-primary-600 text-white font-semibold rounded-xl
                                   shadow-lg hover:shadow-xl hover:-translate-y-0.5
                                   transition-all duration-300 flex items-center
                                   justify-center group">
                        <span>Buat Akun</span>
                        <i class='bx bx-user-plus ml-2 text-lg
                               group-hover:scale-110 transition-transform'></i>
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-gray-500">Atau daftar dengan</span>
                    </div>
                </div>

                <!-- Google Register -->
                @if(config('services.google.client_id'))
                <a href="{{ route('auth.google') }}"
                   class="flex items-center justify-center w-full py-3.5
                          border-2 border-gray-300 text-gray-700 font-semibold
                          rounded-xl hover:border-primary-500 hover:text-primary-600
                          transition-all duration-300 group">
                    <i class='bx bxl-google text-xl mr-3 group-hover:text-red-500'></i>
                    <span>Daftar dengan Google</span>
                </a>
                @endif

                <!-- Login Link -->
                <div class="mt-8 text-center">
                    <p class="text-gray-600">
                        Sudah punya akun?
                        <a href="{{ route('login') }}"
                           class="font-semibold text-primary-600 hover:text-primary-700
                                  transition-colors">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Benefits -->
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-gradient-to-br from-green-50 to-green-100
                       p-4 rounded-xl border border-green-200">
                <div class="flex items-center mb-2">
                    <i class='bx bx-check-circle text-green-600 text-xl mr-2'></i>
                    <span class="font-semibold text-green-800">Akses Lengkap</span>
                </div>
                <p class="text-xs text-green-700">
                    Dapatkan akses ke semua materi premium
                </p>
            </div>
            <div class="bg-gradient-to-br from-blue-50 to-blue-100
                       p-4 rounded-xl border border-blue-200">
                <div class="flex items-center mb-2">
                    <i class='bx bx-download text-blue-600 text-xl mr-2'></i>
                    <span class="font-semibold text-blue-800">Download Instan</span>
                </div>
                <p class="text-xs text-blue-700">
                    Unduh materi langsung setelah pembelian
                </p>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }

    .animate-shake {
        animation: shake 0.5s ease-in-out;
    }

    /* Responsive adjustments */
    @media (max-width: 640px) {
        .min-h-\[calc\(100vh-4rem\)\] {
            min-height: calc(100vh - 4rem);
        }

        .px-6 {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .py-8 {
            padding-top: 1.5rem;
            padding-bottom: 1.5rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        window.togglePassword = function(button) {
            const input = button.closest('.relative').querySelector('input');
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bx-hide');
                icon.classList.add('bx-show');
            } else {
                input.type = 'password';
                icon.classList.remove('bx-show');
                icon.classList.add('bx-hide');
            }
        };

        // Add focus effects to form inputs
        const inputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="password"]');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-primary-500/20', 'rounded-xl');
            });

            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-primary-500/20', 'rounded-xl');
            });
        });

        // Password strength indicator
        const passwordInput = document.querySelector('input[name="password"]');
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                const strength = checkPasswordStrength(password);
                updatePasswordStrength(strength);
            });
        }

        // Form submission animation
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const button = this.querySelector('button[type="submit"]');
                const originalText = button.innerHTML;

                button.innerHTML = `
                    <div class="flex items-center justify-center">
                        <i class='bx bx-loader-alt animate-spin mr-2'></i>
                        <span>Membuat Akun...</span>
                    </div>
                `;
                button.disabled = true;
            });
        }

        // Auto-focus first input
        const firstInput = document.querySelector('input[type="text"]');
        if (firstInput) {
            setTimeout(() => {
                firstInput.focus();
            }, 300);
        }
    });

    function checkPasswordStrength(password) {
        let strength = 0;

        // Length check
        if (password.length >= 8) strength++;
        if (password.length >= 12) strength++;

        // Complexity checks
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;

        return Math.min(strength, 5);
    }

    function updatePasswordStrength(strength) {
        // Implement if you want to show password strength meter
        // console.log('Password strength:', strength);
    }
</script>
@endsection
