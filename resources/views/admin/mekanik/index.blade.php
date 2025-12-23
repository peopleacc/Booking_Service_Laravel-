@extends('layouts.admin')

@section('title', 'Kelola Mekanik - Admin')
@section('page-title', 'Kelola Mekanik')

@section('content')
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white font-['Poppins']">Daftar Mekanik</h2>
            <p class="text-gray-400 text-sm">Kelola data mekanik bengkel</p>
        </div>
        <a href="{{ route('admin.mekanik.create') }}"
            class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white rounded-xl font-semibold transition shadow-lg shadow-amber-500/30">
            <i class="bi bi-plus-lg"></i> Tambah Mekanik
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="glass-card rounded-xl p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-people text-purple-400"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-white">{{ count($mekaniks) }}</p>
                    <p class="text-xs text-gray-400">Total Mekanik</p>
                </div>
            </div>
        </div>
        <div class="glass-card rounded-xl p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-check-circle text-green-400"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-white">{{ $mekaniks->where('status_hadir', 'aktif')->count() }}</p>
                    <p class="text-xs text-gray-400">Aktif</p>
                </div>
            </div>
        </div>
        <div class="glass-card rounded-xl p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-x-circle text-red-400"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-white">{{ $mekaniks->where('status_hadir', 'tidak aktif')->count() }}
                    </p>
                    <p class="text-xs text-gray-400">Tidak Aktif</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Mekanik Grid -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-white/10 flex items-center gap-3">
            <div class="w-10 h-10 bg-purple-500/20 rounded-xl flex items-center justify-center">
                <i class="bi bi-person-gear text-purple-400 text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-white font-['Poppins']">Data Mekanik</h3>
                <p class="text-xs text-gray-500">Daftar semua mekanik bengkel</p>
            </div>
        </div>

        @if(count($mekaniks) > 0)
            <div class="p-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($mekaniks as $mekanik)
                    <div class="bg-white/5 rounded-xl p-5 hover:bg-white/10 transition border border-white/10">
                        <div class="flex items-start justify-between mb-4">
                            <div
                                class="w-14 h-14 bg-gradient-to-br from-purple-500/20 to-pink-600/20 rounded-xl flex items-center justify-center">
                                <i class="bi bi-person-fill text-purple-400 text-2xl"></i>
                            </div>
                            <form action="{{ route('admin.mekanik.toggle-status', $mekanik->id_mekanik) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1 rounded-full text-xs font-medium transition
                                                {{ $mekanik->status_hadir === 'aktif'
                        ? 'bg-green-500/20 text-green-400 hover:bg-green-500/30'
                        : 'bg-red-500/20 text-red-400 hover:bg-red-500/30' }}">
                                    {{ $mekanik->status_hadir === 'aktif' ? 'Aktif' : 'Tidak Aktif' }}
                                </button>
                            </form>
                        </div>

                        <h3 class="text-white font-semibold mb-1">{{ $mekanik->nama }}</h3>
                        <p class="text-gray-400 text-sm mb-1">
                            <i class="bi bi-telephone mr-1"></i> {{ $mekanik->no_telepon }}
                        </p>
                        <p class="text-gray-500 text-xs mb-4">
                            <i class="bi bi-hash mr-1"></i> {{ $mekanik->id_mekanik }}
                        </p>

                        <div class="flex gap-2">
                            <a href="{{ route('admin.mekanik.edit', $mekanik->id_mekanik) }}"
                                class="flex-1 h-9 bg-blue-500/20 hover:bg-blue-500/30 text-blue-400 rounded-lg font-medium text-sm transition flex items-center justify-center gap-1">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <form action="{{ route('admin.mekanik.destroy', $mekanik->id_mekanik) }}" method="POST" class="inline"
                                onsubmit="return confirm('Yakin hapus mekanik ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="h-9 px-3 bg-red-500/20 hover:bg-red-500/30 text-red-400 rounded-lg transition">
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
                    <i class="bi bi-person-gear text-gray-500 text-4xl"></i>
                </div>
                <h3 class="text-white font-semibold mb-2">Belum Ada Mekanik</h3>
                <p class="text-gray-500 mb-4">Tambahkan mekanik pertama Anda</p>
                <a href="{{ route('admin.mekanik.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500/20 text-amber-400 rounded-lg hover:bg-amber-500/30 transition">
                    <i class="bi bi-plus-lg"></i> Tambah Mekanik
                </a>
            </div>
        @endif
    </div>
@endsection