@extends('layouts.app')

@section('title', 'UD AGUNG MAKMUR - Booking Service Bengkel')

@section('content')
    <!-- Navbar -->
    <nav class="fixed top-0 left-0 w-full z-50 glass-card">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center space-x-3">
                    <div
                        class="w-12 h-12 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="bi bi-wrench-adjustable text-white text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white font-['Poppins']">UD AGUNG MAKMUR</h2>
                        <p class="text-xs text-gray-400">Professional Auto Service</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#" class="text-gray-300 hover:text-amber-400 transition font-medium">Home</a>
                    <a href="#layanan" class="text-gray-300 hover:text-amber-400 transition font-medium">Layanan</a>
                    <a href="#tentang" class="text-gray-300 hover:text-amber-400 transition font-medium">Tentang</a>
                    <a href="{{ route('login') }}" class="btn-primary text-white px-6 py-2.5 rounded-full font-semibold">
                        <i class="bi bi-box-arrow-in-right mr-2"></i>Sign In
                    </a>
                </div>
                <button id="mobileMenuBtn" class="md:hidden text-white text-2xl">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden px-4 pb-4">
            <div class="flex flex-col space-y-3">
                <a href="#" class="text-gray-300 hover:text-amber-400 transition py-2">Home</a>
                <a href="#layanan" class="text-gray-300 hover:text-amber-400 transition py-2">Layanan</a>
                <a href="#tentang" class="text-gray-300 hover:text-amber-400 transition py-2">Tentang</a>
                <a href="{{ route('login') }}"
                    class="btn-primary text-white px-6 py-2.5 rounded-full font-semibold text-center">Sign In</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="min-h-screen flex items-center justify-center pt-20 pb-16 relative overflow-hidden">
        <!-- Decorative Elements -->
        <div class="absolute top-32 left-10 opacity-20">
            <i class="bi bi-gear-fill text-amber-500 text-8xl float-animation"></i>
        </div>
        <div class="absolute bottom-32 right-10 opacity-20">
            <i class="bi bi-tools text-amber-500 text-7xl float-animation" style="animation-delay: 1s;"></i>
        </div>
        <div class="absolute top-1/2 right-1/4 opacity-10">
            <i class="bi bi-wrench text-amber-500 text-6xl float-animation" style="animation-delay: 0.5s;"></i>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="text-center md:text-left">
                    <div
                        class="inline-flex items-center bg-amber-500/10 border border-amber-500/30 rounded-full px-4 py-2 mb-6">
                        <i class="bi bi-stars text-amber-400 mr-2"></i>
                        <span class="text-amber-400 text-sm font-medium">Bengkel Terpercaya Sejak 2010</span>
                    </div>
                    <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight font-['Poppins']">
                        Solusi Terbaik untuk
                        <span class="gradient-text">Kendaraan Anda</span>
                    </h1>
                    <p class="text-lg text-gray-400 mb-8 leading-relaxed">
                        Layanan service profesional dengan teknisi berpengalaman dan peralatan modern.
                        Booking sekarang dan nikmati kemudahan antrian online!
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                        <a href="{{ route('login') }}"
                            class="btn-primary text-white px-8 py-4 rounded-full text-lg font-semibold inline-flex items-center justify-center">
                            <i class="bi bi-calendar-check mr-2"></i>Booking Sekarang
                        </a>
                        <a href="{{ route('register') }}"
                            class="glass-card text-white px-8 py-4 rounded-full text-lg font-semibold inline-flex items-center justify-center hover:bg-white/10 transition">
                            <i class="bi bi-person-plus mr-2"></i>Daftar Gratis
                        </a>
                    </div>
                    <!-- Trust Badges -->
                    <div class="flex items-center justify-center md:justify-start gap-8 mt-10">
                        <div class="text-center">
                            <p class="text-3xl font-bold text-amber-400">5000+</p>
                            <p class="text-sm text-gray-500">Pelanggan</p>
                        </div>
                        <div class="w-px h-12 bg-gray-700"></div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-amber-400">15+</p>
                            <p class="text-sm text-gray-500">Tahun Pengalaman</p>
                        </div>
                        <div class="w-px h-12 bg-gray-700"></div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-amber-400">4.9</p>
                            <p class="text-sm text-gray-500">Rating</p>
                        </div>
                    </div>
                </div>

                <!-- Right Content - Car Illustration -->
                <div class="relative hidden md:block">
                    <div class="relative">
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-amber-500/20 to-orange-600/20 rounded-3xl blur-3xl">
                        </div>
                        <div class="glass-card rounded-3xl p-8 relative">
                            <div class="text-center">
                                <i class="bi bi-car-front-fill text-amber-400 text-9xl mb-4 glow-animation"></i>
                                <div class="flex justify-center gap-4 mt-6">
                                    <div class="glass-card-dark px-4 py-3 rounded-xl">
                                        <i class="bi bi-speedometer2 text-amber-400 text-2xl"></i>
                                        <p class="text-xs text-gray-400 mt-1">Tune Up</p>
                                    </div>
                                    <div class="glass-card-dark px-4 py-3 rounded-xl">
                                        <i class="bi bi-gear-wide-connected text-amber-400 text-2xl"></i>
                                        <p class="text-xs text-gray-400 mt-1">Mesin</p>
                                    </div>
                                    <div class="glass-card-dark px-4 py-3 rounded-xl">
                                        <i class="bi bi-disc text-amber-400 text-2xl"></i>
                                        <p class="text-xs text-gray-400 mt-1">Rem</p>
                                    </div>
                                    <div class="glass-card-dark px-4 py-3 rounded-xl">
                                        <i class="bi bi-droplet-half text-amber-400 text-2xl"></i>
                                        <p class="text-xs text-gray-400 mt-1">Oli</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="layanan" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 font-['Poppins']">Layanan Kami</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">
                    Kami menyediakan berbagai layanan perawatan dan perbaikan kendaraan dengan standar kualitas tinggi
                </p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Service Card 1 -->
                <div class="glass-card rounded-2xl p-8 hover:bg-white/10 transition group">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <i class="bi bi-speedometer2 text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 font-['Poppins']">Tune Up & Service Rutin</h3>
                    <p class="text-gray-400">Perawatan berkala untuk menjaga performa optimal kendaraan Anda termasuk ganti
                        oli, filter, dan pengecekan mesin.</p>
                </div>

                <!-- Service Card 2 -->
                <div class="glass-card rounded-2xl p-8 hover:bg-white/10 transition group">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <i class="bi bi-gear-wide-connected text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 font-['Poppins']">Perbaikan Mesin</h3>
                    <p class="text-gray-400">Diagnosa dan perbaikan masalah mesin dengan teknologi scanner modern dan
                        teknisi berpengalaman.</p>
                </div>

                <!-- Service Card 3 -->
                <div class="glass-card rounded-2xl p-8 hover:bg-white/10 transition group">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition">
                        <i class="bi bi-lightning-charge text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-3 font-['Poppins']">Kelistrikan</h3>
                    <p class="text-gray-400">Perbaikan sistem kelistrikan, aki, alternator, starter, dan komponen elektronik
                        lainnya.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-card rounded-3xl p-12 text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 opacity-10">
                    <i class="bi bi-wrench-adjustable-circle text-amber-500 text-9xl"></i>
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4 font-['Poppins'] relative z-10">
                    Siap Booking Service?
                </h2>
                <p class="text-gray-400 mb-8 max-w-xl mx-auto relative z-10">
                    Daftar sekarang dan nikmati kemudahan booking service online. Antri dari rumah, datang sesuai jadwal!
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center relative z-10">
                    <a href="{{ route('register') }}"
                        class="btn-primary text-white px-10 py-4 rounded-full text-lg font-semibold inline-flex items-center justify-center">
                        <i class="bi bi-rocket-takeoff mr-2"></i>Mulai Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-8 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center space-x-3 mb-4 md:mb-0">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center">
                        <i class="bi bi-wrench-adjustable text-white text-xl"></i>
                    </div>
                    <span class="text-white font-bold font-['Poppins']">UD AGUNG MAKMUR</span>
                </div>
                <p class="text-gray-500 text-sm">© {{ date('Y') }} UD Agung Makmur. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobileMenuBtn')?.addEventListener('click', function () {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        });
    </script>
@endsection