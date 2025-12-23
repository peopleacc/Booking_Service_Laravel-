@extends('layouts.app')

@section('title', 'Login - UD AGUNG MAKMUR')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-5xl grid md:grid-cols-2 gap-0 glass-card rounded-3xl overflow-hidden shadow-2xl">
            <!-- Left Side - Illustration -->
            <div
                class="hidden md:flex flex-col items-center justify-center p-12 bg-gradient-to-br from-amber-500/20 to-orange-600/20 relative">
                <div class="absolute top-8 left-8">
                    <div class="flex items-center space-x-3">
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center">
                            <i class="bi bi-wrench-adjustable text-white text-xl"></i>
                        </div>
                        <span class="text-white font-bold font-['Poppins']">UD AGUNG MAKMUR</span>
                    </div>
                </div>

                <!-- Decorative Elements -->
                <div class="absolute top-20 right-12 opacity-30">
                    <i class="bi bi-gear-fill text-amber-400 text-4xl float-animation"></i>
                </div>
                <div class="absolute bottom-20 left-12 opacity-30">
                    <i class="bi bi-tools text-amber-400 text-3xl float-animation" style="animation-delay: 0.5s;"></i>
                </div>

                <div class="text-center relative z-10">
                    <div class="mb-8">
                        <i class="bi bi-car-front-fill text-amber-400 text-8xl glow-animation"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-white mb-4 font-['Poppins']">Selamat Datang Kembali!</h2>
                    <p class="text-gray-300 text-lg leading-relaxed">
                        Login untuk mengakses layanan booking service dan pantau antrian kendaraan Anda.
                    </p>

                    <!-- Feature List -->
                    <div class="mt-8 space-y-4 text-left">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-amber-500/20 rounded-lg flex items-center justify-center">
                                <i class="bi bi-check-lg text-amber-400"></i>
                            </div>
                            <span class="text-gray-300">Booking service online</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-amber-500/20 rounded-lg flex items-center justify-center">
                                <i class="bi bi-check-lg text-amber-400"></i>
                            </div>
                            <span class="text-gray-300">Pantau status antrian realtime</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-amber-500/20 rounded-lg flex items-center justify-center">
                                <i class="bi bi-check-lg text-amber-400"></i>
                            </div>
                            <span class="text-gray-300">Riwayat service lengkap</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="flex items-center justify-center p-8 md:p-12 bg-white/5">
                <div class="w-full max-w-md">
                    <!-- Mobile Logo -->
                    <div class="flex items-center justify-center space-x-3 mb-8 md:hidden">
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center">
                            <i class="bi bi-wrench-adjustable text-white text-2xl"></i>
                        </div>
                        <span class="text-white font-bold text-xl font-['Poppins']">UD AGUNG MAKMUR</span>
                    </div>

                    <div class="text-center md:text-left mb-8">
                        <h1 class="text-3xl font-bold text-white mb-2 font-['Poppins']">Login</h1>
                        <p class="text-gray-400">Masuk ke akun Anda untuk melanjutkan</p>
                    </div>

                    <form action="{{ route('login') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Email Field -->
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">Email</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="bi bi-envelope text-gray-500"></i>
                                </div>
                                <input type="email" name="email" value="{{ old('email') }}"
                                    class="w-full h-14 pl-12 pr-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 transition"
                                    placeholder="nama@email.com" required />
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div>
                            <label class="block text-gray-300 text-sm font-medium mb-2">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="bi bi-lock text-gray-500"></i>
                                </div>
                                <input type="password" name="password" id="password"
                                    class="w-full h-14 pl-12 pr-12 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 transition"
                                    placeholder="Masukkan password" required />
                                <button type="button" onclick="togglePassword()"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                    <i id="eyeIcon" class="bi bi-eye text-gray-500 hover:text-amber-400 transition"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="btn-primary w-full h-14 rounded-xl text-white font-semibold text-lg flex items-center justify-center gap-2">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Login
                        </button>

                        <!-- Register Link -->
                        <div class="text-center pt-4">
                            <span class="text-gray-400">Belum punya akun?</span>
                            <a href="{{ route('register') }}"
                                class="text-amber-400 hover:text-amber-300 font-semibold ml-2 transition">
                                Daftar Sekarang
                            </a>
                        </div>

                        <!-- Error Messages -->
                        @if($errors->any())
                            <div class="bg-red-500/20 border border-red-500/50 rounded-xl p-4">
                                @foreach($errors->all() as $error)
                                    <p class="text-red-400 text-sm flex items-center gap-2">
                                        <i class="bi bi-exclamation-circle"></i>{{ $error }}
                                    </p>
                                @endforeach
                            </div>
                        @endif

                        @if(session('success'))
                            <div class="bg-green-500/20 border border-green-500/50 rounded-xl p-4">
                                <p class="text-green-400 text-sm flex items-center gap-2">
                                    <i class="bi bi-check-circle"></i>{{ session('success') }}
                                </p>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('bi-eye');
                eyeIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('bi-eye-slash');
                eyeIcon.classList.add('bi-eye');
            }
        }
    </script>
@endsection