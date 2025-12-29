@extends('layouts.app')

@section('title', 'Masuk ke Akun - ArulShop')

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

        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100
                   overflow-hidden animate-slide-up">
            <!-- Card Header -->
            <div class="bg-gradient-to-r from-primary-50 to-blue-50
                       px-6 py-8 text-center">
                <div class="w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-600
                           rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class='bx bx-lock-alt text-white text-2xl'></i>
                </div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                    Masuk ke Akun
                </h1>
                <p class="text-gray-600 mt-2">
                    Selamat datang kembali! Silakan masuk untuk melanjutkan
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

                <!-- Success Message -->
                @if(session('status'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200
                               rounded-xl animate-fade-in">
                        <div class="flex items-center">
                            <i class='bx bx-check-circle text-green-500 text-xl mr-3'></i>
                            <p class="text-green-700 text-sm">{{ session('status') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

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
                                   autofocus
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
                                   placeholder="••••••••">
                        </div>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input type="checkbox"
                                   name="remember"
                                   id="remember"
                                   class="w-4 h-4 text-primary-600 border-gray-300
                                          rounded focus:ring-primary-500">
                            <label for="remember" class="ml-2 text-sm text-gray-600">
                                Ingat saya
                            </label>
                        </div>
                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-sm text-primary-600 hover:text-primary-700
                                      transition-colors">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                            class="w-full py-3.5 bg-gradient-to-r from-primary-500
                                   to-primary-600 text-white font-semibold rounded-xl
                                   shadow-lg hover:shadow-xl hover:-translate-y-0.5
                                   transition-all duration-300 flex items-center
                                   justify-center group">
                        <span>Masuk ke Akun</span>
                        <i class='bx bx-log-in ml-2 text-lg
                               group-hover:translate-x-1 transition-transform'></i>
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-gray-500">Atau lanjutkan dengan</span>
                    </div>
                </div>

                <!-- Google Login -->
                @if(config('services.google.client_id'))
                <a href="{{ route('auth.google') }}"
                   class="flex items-center justify-center w-full py-3.5
                          border-2 border-gray-300 text-gray-700 font-semibold
                          rounded-xl hover:border-primary-500 hover:text-primary-600
                          transition-all duration-300 group">
                    <i class='bx bxl-google text-xl mr-3 group-hover:text-red-500'></i>
                    <span>Masuk dengan Google</span>
                </a>
                @endif

                <!-- Register Link -->
                <div class="mt-8 text-center">
                    <p class="text-gray-600">
                        Belum punya akun?
                        <a href="{{ route('register') }}"
                           class="font-semibold text-primary-600 hover:text-primary-700
                                  transition-colors">
                            Daftar sekarang
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Security Notice -->
        <div class="mt-6 p-4 bg-gray-50 rounded-xl border border-gray-200">
            <div class="flex items-start">
                <i class='bx bx-shield-quarter text-gray-400 mt-0.5 mr-3'></i>
                <div>
                    <p class="text-sm text-gray-600">
                        <span class="font-semibold">Keamanan akun Anda penting bagi kami.</span>
                        Data pribadi Anda dilindungi dengan enkripsi yang aman.
                    </p>
                </div>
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
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add focus effects to form inputs
        const inputs = document.querySelectorAll('input[type="email"], input[type="password"], input[type="text"]');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-primary-500/20', 'rounded-xl');
            });

            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-primary-500/20', 'rounded-xl');
            });
        });

        // Form submission animation
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const button = this.querySelector('button[type="submit"]');
                const originalText = button.innerHTML;

                button.innerHTML = `
                    <div class="flex items-center justify-center">
                        <i class='bx bx-loader-alt animate-spin mr-2'></i>
                        <span>Memproses...</span>
                    </div>
                `;
                button.disabled = true;
            });
        }

        // Auto-focus first input
        const firstInput = document.querySelector('input[type="email"]');
        if (firstInput) {
            setTimeout(() => {
                firstInput.focus();
            }, 300);
        }
    });
</script>
@endsection
