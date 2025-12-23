@extends('layouts.admin')

@section('title', 'Dashboard - Admin')
@section('page-title', 'Dashboard')

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Antrian -->
        <div class="glass-card rounded-2xl p-6 hover:bg-white/10 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Total Antrian</p>
                    <p class="text-3xl font-bold text-white">{{ $riwayat->count() }}</p>
                </div>
                <div class="w-14 h-14 bg-amber-500/20 rounded-2xl flex items-center justify-center">
                    <i class="bi bi-list-ol text-amber-400 text-2xl"></i>
                </div>
            </div>
        </div>
        
        <!-- Pending -->
        <div class="glass-card rounded-2xl p-6 hover:bg-white/10 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Pending</p>
                    <p class="text-3xl font-bold text-white">{{ $riwayat->where('status_service', 'pending')->count() }}</p>
                </div>
                <div class="w-14 h-14 bg-yellow-500/20 rounded-2xl flex items-center justify-center">
                    <i class="bi bi-hourglass-split text-yellow-400 text-2xl"></i>
                </div>
            </div>
        </div>
        
        <!-- Dalam Proses -->
        <div class="glass-card rounded-2xl p-6 hover:bg-white/10 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Dalam Proses</p>
                    <p class="text-3xl font-bold text-white">{{ $riwayat->where('status_service', 'processed')->count() }}</p>
                </div>
                <div class="w-14 h-14 bg-blue-500/20 rounded-2xl flex items-center justify-center">
                    <i class="bi bi-gear-wide-connected text-blue-400 text-2xl"></i>
                </div>
            </div>
        </div>
        
        <!-- Selesai -->
        <div class="glass-card rounded-2xl p-6 hover:bg-white/10 transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Selesai</p>
                    <p class="text-3xl font-bold text-white">{{ $riwayat->where('status_service', 'finish')->count() }}</p>
                </div>
                <div class="w-14 h-14 bg-green-500/20 rounded-2xl flex items-center justify-center">
                    <i class="bi bi-check-circle text-green-400 text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Service Table -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-white/10">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-amber-500/20 rounded-xl flex items-center justify-center">
                        <i class="bi bi-clock-history text-amber-400 text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-white font-['Poppins']">Riwayat Service</h2>
                        <p class="text-sm text-gray-500">Semua data service kendaraan</p>
                    </div>
                </div>
                <a href="{{ route('admin.kelola-antrian') }}" class="btn-primary px-4 py-2 rounded-xl text-white text-sm font-medium flex items-center gap-2">
                    <i class="bi bi-plus-lg"></i> Kelola
                </a>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-white/5">
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Plat Nomor</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Kendala</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($riwayat as $index => $r)
                        <tr class="hover:bg-white/5 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-white font-medium">{{ $r->id_urut }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <i class="bi bi-calendar3 text-gray-500"></i>
                                    <span class="text-gray-300">{{ $r->waktu_service->format('d/m/Y H:i') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 bg-amber-500/20 text-amber-400 rounded-lg text-sm font-medium">
                                    {{ $r->no_police }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gray-300 text-sm">{{ Str::limit($r->deskripsi_masalah, 50) }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusClasses = [
                                        'pending' => 'bg-yellow-500/20 text-yellow-400',
                                        'processed' => 'bg-blue-500/20 text-blue-400',
                                        'waiting' => 'bg-orange-500/20 text-orange-400',
                                        'waiting-payment' => 'bg-purple-500/20 text-purple-400',
                                        'finish' => 'bg-green-500/20 text-green-400',
                                    ];
                                    $statusIcons = [
                                        'pending' => 'bi-hourglass-split',
                                        'processed' => 'bi-gear-wide-connected',
                                        'waiting' => 'bi-clock',
                                        'waiting-payment' => 'bi-credit-card',
                                        'finish' => 'bi-check-circle',
                                    ];
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium {{ $statusClasses[$r->status_service] ?? 'bg-gray-500/20 text-gray-400' }}">
                                    <i class="bi {{ $statusIcons[$r->status_service] ?? 'bi-question-circle' }}"></i>
                                    {{ ucfirst($r->status_service) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-500/20 rounded-full flex items-center justify-center mb-4">
                                        <i class="bi bi-inbox text-gray-500 text-3xl"></i>
                                    </div>
                                    <p class="text-gray-400 font-medium">Belum ada riwayat service</p>
                                    <p class="text-gray-500 text-sm">Data service akan muncul di sini</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection