@extends('layouts.admin')

@section('title', 'Layanan Service - Admin')
@section('page-title', 'Kelola Layanan Service')

@section('content')
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white font-['Poppins']">Daftar Layanan Service</h2>
            <p class="text-gray-400 text-sm">Kelola jenis layanan dan harga service</p>
        </div>
        <a href="{{ route('admin.services.create') }}"
            class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white rounded-xl font-semibold transition shadow-lg shadow-amber-500/30">
            <i class="bi bi-plus-lg"></i> Tambah Layanan
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="glass-card rounded-xl p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-tools text-green-400"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-white">{{ count($services) }}</p>
                    <p class="text-xs text-gray-400">Total Layanan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Services Table -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-white/10 flex items-center gap-3">
            <div class="w-10 h-10 bg-green-500/20 rounded-xl flex items-center justify-center">
                <i class="bi bi-tools text-green-400 text-xl"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-white font-['Poppins']">Layanan Service</h3>
                <p class="text-xs text-gray-500">Daftar semua jenis layanan</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-white/5">
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">ID</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Jenis Service</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Harga</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-400 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($services as $service)
                        <tr class="hover:bg-white/5 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 bg-gray-500/20 text-gray-300 rounded text-xs font-mono">
                                    {{ $service->id_service }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center">
                                        <i class="bi bi-wrench text-green-400"></i>
                                    </div>
                                    <span class="text-white font-medium">{{ $service->jenis_service }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-amber-400 font-semibold">
                                    Rp {{ number_format($service->harga, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.services.edit', $service->id_service) }}"
                                        class="p-2 bg-blue-500/20 hover:bg-blue-500/30 text-blue-400 rounded-lg transition"
                                        title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.services.destroy', $service->id_service) }}" method="POST"
                                        class="inline" onsubmit="return confirm('Yakin hapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2 bg-red-500/20 hover:bg-red-500/30 text-red-400 rounded-lg transition"
                                            title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-500/20 rounded-full flex items-center justify-center mb-4">
                                        <i class="bi bi-tools text-gray-500 text-3xl"></i>
                                    </div>
                                    <p class="text-gray-400 font-medium">Belum ada layanan service</p>
                                    <p class="text-gray-500 text-sm mb-4">Tambahkan layanan pertama Anda</p>
                                    <a href="{{ route('admin.services.create') }}"
                                        class="inline-flex items-center gap-2 px-4 py-2 bg-amber-500/20 text-amber-400 rounded-lg hover:bg-amber-500/30 transition">
                                        <i class="bi bi-plus-lg"></i> Tambah Layanan
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection