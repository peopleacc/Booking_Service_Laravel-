@extends('layouts.customer')

@section('title', 'Dashboard - Customer')
@section('page-title', 'Dashboard')

@section('content')
    <!-- Welcome Banner -->
    <div class="glass-card rounded-3xl overflow-hidden mb-8 relative">
        <div class="absolute inset-0 bg-gradient-to-r from-amber-500/10 to-orange-600/10"></div>
        <div class="absolute top-0 right-0 opacity-10">
            <i class="bi bi-car-front-fill text-amber-500 text-[12rem] -mt-10 -mr-10"></i>
        </div>
        <div class="relative p-8 md:p-12">
            <div class="flex flex-col md:flex-row items-center gap-8">
                <!-- Welcome Text -->
                <div class="flex-1 text-center md:text-left">
                    <div
                        class="inline-flex items-center bg-amber-500/20 border border-amber-500/30 rounded-full px-4 py-1.5 mb-4">
                        <i class="bi bi-hand-wave text-amber-400 mr-2"></i>
                        <span class="text-amber-400 text-sm font-medium">Selamat Datang!</span>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-4 font-['Poppins']">
                        Halo, {{ $customer->nama_customer }}!
                    </h1>
                    <p class="text-gray-400 text-lg mb-6 max-w-xl">
                        Kelola kendaraan dan booking service dengan mudah. Nikmati kemudahan antrian online!
                    </p>
                    <a href="{{ route('customer.kendaraan.index') }}"
                        class="btn-primary inline-flex items-center gap-2 px-8 py-4 rounded-xl text-white font-semibold text-lg">
                        <i class="bi bi-wrench-adjustable-circle"></i>
                        Booking Service Sekarang
                    </a>
                </div>

                <!-- Illustration -->
                <div class="hidden md:block">
                    <div class="w-64 h-64 relative">
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-amber-500/20 to-orange-600/20 rounded-full blur-3xl">
                        </div>
                        <div class="relative glass-card rounded-3xl p-8 text-center">
                            <i class="bi bi-car-front-fill text-amber-400 text-7xl mb-4 block"></i>
                            <div class="grid grid-cols-3 gap-2">
                                <div class="bg-white/10 p-2 rounded-lg">
                                    <i class="bi bi-speedometer2 text-amber-400"></i>
                                </div>
                                <div class="bg-white/10 p-2 rounded-lg">
                                    <i class="bi bi-gear text-blue-400"></i>
                                </div>
                                <div class="bg-white/10 p-2 rounded-lg">
                                    <i class="bi bi-tools text-green-400"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Booking Service -->
        <a href="{{ route('customer.kendaraan.index') }}"
            class="glass-card rounded-2xl p-6 hover:bg-white/10 transition group">
            <div class="flex items-start gap-4">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition">
                    <i class="bi bi-calendar-plus text-white text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-white mb-1 font-['Poppins']">Booking Service</h3>
                    <p class="text-gray-400 text-sm">Jadwalkan service kendaraan Anda</p>
                </div>
            </div>
        </a>

        <!-- Kendaraan Saya -->
        <a href="{{ route('customer.kendaraan.index') }}"
            class="glass-card rounded-2xl p-6 hover:bg-white/10 transition group">
            <div class="flex items-start gap-4">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition">
                    <i class="bi bi-car-front text-white text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-white mb-1 font-['Poppins']">Kendaraan Saya</h3>
                    <p class="text-gray-400 text-sm">Kelola data kendaraan Anda</p>
                </div>
            </div>
        </a>

        <!-- Status Antrian -->
        <div class="glass-card rounded-2xl p-6 hover:bg-white/10 transition group cursor-default">
            <div class="flex items-start gap-4">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center group-hover:scale-110 transition">
                    <i class="bi bi-list-check text-white text-2xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-white mb-1 font-['Poppins']">Status Antrian</h3>
                    <p class="text-gray-400 text-sm">Pantau status service real-time</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Layanan Kami -->
        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-amber-500/20 rounded-xl flex items-center justify-center">
                    <i class="bi bi-tools text-amber-400"></i>
                </div>
                <h3 class="text-lg font-semibold text-white font-['Poppins']">Layanan Tersedia</h3>
            </div>
            <div class="space-y-4">
                <div class="flex items-center gap-3 text-gray-300">
                    <i class="bi bi-check-circle-fill text-green-400"></i>
                    <span>Tune Up & Service Berkala</span>
                </div>
                <div class="flex items-center gap-3 text-gray-300">
                    <i class="bi bi-check-circle-fill text-green-400"></i>
                    <span>Perbaikan Mesin & Transmisi</span>
                </div>
                <div class="flex items-center gap-3 text-gray-300">
                    <i class="bi bi-check-circle-fill text-green-400"></i>
                    <span>Sistem Kelistrikan</span>
                </div>
                <div class="flex items-center gap-3 text-gray-300">
                    <i class="bi bi-check-circle-fill text-green-400"></i>
                    <span>Ganti Oli & Filter</span>
                </div>
                <div class="flex items-center gap-3 text-gray-300">
                    <i class="bi bi-check-circle-fill text-green-400"></i>
                    <span>Pengecekan Rem & Suspensi</span>
                </div>
            </div>
        </div>

        <!-- Jam Operasional -->
        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center">
                    <i class="bi bi-clock text-blue-400"></i>
                </div>
                <h3 class="text-lg font-semibold text-white font-['Poppins']">Jam Operasional</h3>
            </div>
            <div class="space-y-4">
                <div class="flex items-center justify-between py-3 border-b border-white/10">
                    <span class="text-gray-300">Senin - Jumat</span>
                    <span class="text-amber-400 font-medium">08:00 - 17:00</span>
                </div>
                <div class="flex items-center justify-between py-3 border-b border-white/10">
                    <span class="text-gray-300">Sabtu</span>
                    <span class="text-amber-400 font-medium">08:00 - 15:00</span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <span class="text-gray-300">Minggu</span>
                    <span class="text-red-400 font-medium">Tutup</span>
                </div>
            </div>
            <div class="mt-6 p-4 bg-amber-500/10 rounded-xl border border-amber-500/20">
                <p class="text-amber-400 text-sm flex items-center gap-2">
                    <i class="bi bi-info-circle"></i>
                    Booking online tersedia 24 jam!
                </p>
            </div>
        </div>
    </div>
@endsection