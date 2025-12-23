@extends('layouts.admin')

@section('title', 'Edit Mekanik - Admin')
@section('page-title', 'Edit Mekanik')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('admin.mekanik.index') }}"
                class="inline-flex items-center gap-2 text-gray-400 hover:text-white transition">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Mekanik
            </a>
        </div>

        <!-- Form Card -->
        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="p-6 border-b border-white/10 flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center">
                    <i class="bi bi-pencil text-blue-400 text-xl"></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-white font-['Poppins']">Edit Mekanik</h2>
                    <p class="text-xs text-gray-500">Perbarui data mekanik</p>
                </div>
            </div>

            <form action="{{ route('admin.mekanik.update', $mekanik->id_mekanik) }}" method="POST" class="p-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-gray-400 text-sm mb-2">ID Mekanik</label>
                    <input type="text" value="{{ $mekanik->id_mekanik }}"
                        class="w-full h-12 px-4 bg-white/5 border border-white/10 rounded-xl text-gray-500" readonly
                        disabled>
                </div>

                <div>
                    <label class="block text-gray-400 text-sm mb-2">Nama Mekanik</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-person text-gray-500"></i>
                        </div>
                        <input type="text" name="nama" value="{{ old('nama', $mekanik->nama) }}"
                            class="w-full h-12 pl-12 pr-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 transition"
                            placeholder="Masukkan nama mekanik" required>
                    </div>
                    @error('nama')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-400 text-sm mb-2">Nomor Telepon</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-telephone text-gray-500"></i>
                        </div>
                        <input type="text" name="no_telepon" value="{{ old('no_telepon', $mekanik->no_telepon) }}"
                            class="w-full h-12 pl-12 pr-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 transition"
                            placeholder="Contoh: 081234567890" required>
                    </div>
                    @error('no_telepon')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-400 text-sm mb-2">Status Kehadiran</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="bi bi-toggle-on text-gray-500"></i>
                        </div>
                        <select name="status_hadir"
                            class="w-full h-12 pl-12 pr-4 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 transition appearance-none"
                            required>
                            <option value="aktif" class="bg-slate-800" {{ old('status_hadir', $mekanik->status_hadir) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="tidak aktif" class="bg-slate-800" {{ old('status_hadir', $mekanik->status_hadir) == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                            <i class="bi bi-chevron-down text-gray-500"></i>
                        </div>
                    </div>
                    @error('status_hadir')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit"
                        class="flex-1 h-12 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white rounded-xl font-semibold transition flex items-center justify-center gap-2 shadow-lg shadow-amber-500/30">
                        <i class="bi bi-check-lg"></i> Update Mekanik
                    </button>
                    <a href="{{ route('admin.mekanik.index') }}"
                        class="px-6 h-12 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition flex items-center justify-center">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection