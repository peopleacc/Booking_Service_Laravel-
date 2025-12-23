@extends('layouts.customer')

@section('title', 'Kendaraan - Customer')
@section('page-title', 'Kelola Kendaraan')

@section('content')
    <div class="grid lg:grid-cols-2 gap-6 mb-6">
        <!-- Form Tambah Kendaraan -->
        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="p-6 border-b border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-amber-500/20 rounded-xl flex items-center justify-center">
                        <i class="bi bi-plus-circle text-amber-400 text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-white font-['Poppins']">Tambah Kendaraan</h2>
                        <p class="text-xs text-gray-500">Daftarkan kendaraan baru</p>
                    </div>
                </div>
                <a href="{{ route('customer.dashboard') }}"
                    class="px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-xl text-sm font-medium transition flex items-center gap-2">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="p-6">
                <form action="{{ route('customer.kendaraan.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Plat Nomor</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-card-text text-gray-500"></i>
                            </div>
                            <input type="text" name="no_police" value="{{ old('no_police') }}"
                                class="w-full h-12 pl-12 pr-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 transition"
                                placeholder="Contoh: B 1234 ABC" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Nama Kendaraan</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-car-front text-gray-500"></i>
                            </div>
                            <input type="text" name="nama_kendaraan" value="{{ old('nama_kendaraan') }}"
                                class="w-full h-12 pl-12 pr-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 transition"
                                placeholder="Contoh: Honda Beat" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Jenis Kendaraan</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-tag text-gray-500"></i>
                            </div>
                            <select name="jenis_kendaraan"
                                class="w-full h-12 pl-12 pr-4 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 transition appearance-none"
                                required>
                                <option value="" class="bg-slate-800">-- Pilih Jenis --</option>
                                <option value="motor" class="bg-slate-800" {{ old('jenis_kendaraan') == 'motor' ? 'selected' : '' }}>Motor</option>
                                <option value="mobil" class="bg-slate-800" {{ old('jenis_kendaraan') == 'mobil' ? 'selected' : '' }}>Mobil</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <i class="bi bi-chevron-down text-gray-500"></i>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full h-14 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white rounded-xl font-semibold text-lg transition flex items-center justify-center gap-2 shadow-lg shadow-amber-500/30">
                        <i class="bi bi-plus-circle"></i> Tambah Kendaraan
                    </button>
                </form>
            </div>
        </div>

        <!-- Info Card -->
        <div class="space-y-6">
            <div class="glass-card rounded-2xl p-8 text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 opacity-10">
                    <i class="bi bi-car-front-fill text-amber-500 text-9xl -mt-6 -mr-6"></i>
                </div>
                <div class="relative z-10">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-amber-500 to-orange-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <i class="bi bi-car-front text-white text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-white mb-3 font-['Poppins']">Total Kendaraan</h3>
                    <p class="text-5xl font-bold text-amber-400 mb-4">{{ count($kendaraan) }}</p>
                    <p class="text-gray-400">kendaraan terdaftar</p>
                </div>
            </div>

            <div class="glass-card rounded-2xl p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center">
                        <i class="bi bi-info-circle text-blue-400"></i>
                    </div>
                    <h3 class="text-white font-semibold">Petunjuk</h3>
                </div>
                <ul class="space-y-3 text-gray-400 text-sm">
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-green-400 mt-0.5"></i>
                        <span>Tambahkan kendaraan terlebih dahulu</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-green-400 mt-0.5"></i>
                        <span>Pilih kendaraan untuk booking service</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="bi bi-check-circle text-green-400 mt-0.5"></i>
                        <span>Isi form kendala dan submit booking</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Daftar Kendaraan -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-white/10 flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center">
                <i class="bi bi-list-ul text-blue-400 text-xl"></i>
            </div>
            <div>
                <h2 class="text-lg font-semibold text-white font-['Poppins']">Daftar Kendaraan</h2>
                <p class="text-xs text-gray-500">Pilih kendaraan untuk booking service</p>
            </div>
        </div>

        @if(count($kendaraan) > 0)
            <div class="p-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($kendaraan as $k)
                    <div class="glass-card-dark rounded-xl p-5 hover:bg-white/10 transition group border border-white/10">
                        <div class="flex items-start justify-between mb-4">
                            <div
                                class="w-14 h-14 bg-gradient-to-br from-amber-500/20 to-orange-600/20 rounded-xl flex items-center justify-center">
                                @if($k->jenis_kendaraan == 'motor')
                                    <i class="bi bi-bicycle text-amber-400 text-2xl"></i>
                                @else
                                    <i class="bi bi-car-front text-amber-400 text-2xl"></i>
                                @endif
                            </div>
                            <span class="px-2 py-1 bg-white/10 text-gray-400 rounded-lg text-xs uppercase">
                                {{ $k->jenis_kendaraan }}
                            </span>
                        </div>

                        <h3 class="text-white font-semibold mb-1">{{ $k->nama_kendaraan }}</h3>
                        <p class="text-amber-400 font-medium mb-4">{{ $k->no_police }}</p>

                        <div class="flex gap-2">
                            <a href="{{ route('customer.booking', $k->no_police) }}"
                                class="flex-1 h-10 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white rounded-lg font-medium text-sm transition flex items-center justify-center gap-1">
                                <i class="bi bi-wrench"></i> Booking
                            </a>
                            <form action="{{ route('customer.kendaraan.destroy', $k->no_police) }}" method="POST" class="inline"
                                onsubmit="return confirm('Yakin hapus kendaraan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="h-10 px-3 bg-red-500/20 hover:bg-red-500/30 text-red-400 rounded-lg transition">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-12 text-center">
                <div class="w-20 h-20 bg-gray-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-car-front text-gray-500 text-4xl"></i>
                </div>
                <h3 class="text-white font-semibold mb-2">Belum Ada Kendaraan</h3>
                <p class="text-gray-500">Silakan tambahkan kendaraan Anda menggunakan form di atas</p>
            </div>
        @endif
    </div>

    <style>
        .glass-card-dark {
            background: rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
        }
    </style>
@endsection