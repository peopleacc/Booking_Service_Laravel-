@extends('layouts.admin')

@section('title', 'Edit Layanan - Admin')
@section('page-title', 'Edit Layanan Service')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('admin.services.index') }}"
                class="inline-flex items-center gap-2 text-gray-400 hover:text-white transition">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Layanan
            </a>
        </div>

        <!-- Form Card -->
        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="p-6 border-b border-white/10 flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center">
                    <i class="bi bi-pencil text-blue-400 text-xl"></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-white font-['Poppins']">Edit Layanan</h2>
                    <p class="text-xs text-gray-500">Perbarui data layanan service</p>
                </div>
            </div>

            <form action="{{ route('admin.services.update', $service->id_service) }}" method="POST" class="p-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-gray-400 text-sm mb-2">ID Service</label>
                    <input type="text" value="{{ $service->id_service }}"
                        class="w-full h-12 px-4 bg-white/5 border border-white/10 rounded-xl text-gray-500" readonly
                        disabled>
                </div>

                <div>
                    <label class="block text-gray-400 text-sm mb-2">Jenis Service</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-wrench text-gray-500"></i>
                        </div>
                        <input type="text" name="jenis_service" value="{{ old('jenis_service', $service->jenis_service) }}"
                            class="w-full h-12 pl-12 pr-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 transition"
                            placeholder="Contoh: Ganti Oli, Tune Up, dll" required>
                    </div>
                    @error('jenis_service')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-400 text-sm mb-2">Harga (Rp)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-currency-dollar text-gray-500"></i>
                        </div>
                        <input type="number" name="harga" value="{{ old('harga', $service->harga) }}" min="0" step="1000"
                            class="w-full h-12 pl-12 pr-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 transition"
                            placeholder="Contoh: 50000" required>
                    </div>
                    @error('harga')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit"
                        class="flex-1 h-12 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white rounded-xl font-semibold transition flex items-center justify-center gap-2 shadow-lg shadow-amber-500/30">
                        <i class="bi bi-check-lg"></i> Update Layanan
                    </button>
                    <a href="{{ route('admin.services.index') }}"
                        class="px-6 h-12 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition flex items-center justify-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection