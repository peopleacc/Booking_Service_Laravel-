@extends('layouts.customer')

@section('title', 'Booking - Customer')
@section('page-title', 'Booking Service')

@section('content')
    @if($hasActiveBooking)
        <!-- Active Booking Warning -->
        <div class="glass-card rounded-2xl p-4 mb-6 border border-yellow-500/30 bg-yellow-500/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-yellow-500/20 rounded-xl flex items-center justify-center">
                    <i class="bi bi-exclamation-triangle text-yellow-400 text-xl"></i>
                </div>
                <div>
                    <p class="text-yellow-400 font-semibold">Booking Aktif Terdeteksi</p>
                    <p class="text-gray-400 text-sm">Anda tidak dapat membuat booking baru hingga service saat ini selesai (status "finish").</p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid lg:grid-cols-2 gap-6 mb-6">
        <!-- Booking Form -->
        <div class="glass-card rounded-2xl overflow-hidden {{ $hasActiveBooking ? 'opacity-50 pointer-events-none' : '' }}">
            <div class="p-6 border-b border-white/10 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-amber-500/20 rounded-xl flex items-center justify-center">
                        <i class="bi bi-calendar-plus text-amber-400 text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-white font-['Poppins']">Form Booking</h2>
                        <p class="text-xs text-gray-500">Isi data untuk booking service</p>
                    </div>
                </div>
                <a href="{{ route('customer.kendaraan.index') }}"
                    class="px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-xl text-sm font-medium transition flex items-center gap-2">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="p-6">
                <form action="{{ route('customer.booking.store', $kendaraan->no_police) }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Plat Nomor</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-card-text text-gray-500"></i>
                            </div>
                            <input type="text" value="{{ $kendaraan->no_police }}"
                                class="w-full h-12 pl-12 pr-4 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none" readonly>
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Jenis Kendaraan</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="bi bi-car-front text-gray-500"></i>
                            </div>
                            <input type="text" value="{{ ucfirst($kendaraan->jenis_kendaraan) }}"
                                class="w-full h-12 pl-12 pr-4 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none" readonly>
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Kendala / Keluhan</label>
                        <div class="relative">
                            <textarea name="kendala" rows="4"
                                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-500 resize-none focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/30 transition"
                                placeholder="Tuliskan kendala atau keluhan kendaraan Anda..."
                                {{ $hasActiveBooking ? 'disabled' : 'required' }}>{{ old('kendala') }}</textarea>
                        </div>
                    </div>

                    <button type="submit" {{ $hasActiveBooking ? 'disabled' : '' }}
                        class="w-full h-14 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white rounded-xl font-semibold text-lg transition flex items-center justify-center gap-2 shadow-lg shadow-amber-500/30 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="bi bi-calendar-check"></i> Booking Service
                    </button>
                </form>
            </div>
        </div>

        <!-- Status Info -->
        <div class="space-y-6">
            <!-- Queue Info Cards -->
            <div class="grid grid-cols-2 gap-4">
                <div class="glass-card rounded-xl p-4">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-8 h-8 bg-green-500/20 rounded-lg flex items-center justify-center">
                            <i class="bi bi-person-gear text-green-400"></i>
                        </div>
                        <span class="text-gray-400 text-sm">Mekanik Aktif</span>
                    </div>
                    <p class="text-3xl font-bold text-white">{{ $activeMekanik }}</p>
                </div>
                <div class="glass-card rounded-xl p-4">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center">
                            <i class="bi bi-hash text-blue-400"></i>
                        </div>
                        <span class="text-gray-400 text-sm">Antrian Saat Ini</span>
                    </div>
                    @if($currentQueue)
                        <p class="text-3xl font-bold text-amber-400">{{ $currentQueue->id_urut }}</p>
                    @else
                        <p class="text-3xl font-bold text-gray-500">-</p>
                    @endif
                </div>
            </div>

            @if($activeBooking)
                <!-- Your Booking Status -->
                <div class="glass-card rounded-2xl overflow-hidden">
                    <div class="p-4 border-b border-white/10 flex items-center gap-3">
                        <div class="w-8 h-8 bg-amber-500/20 rounded-lg flex items-center justify-center">
                            <i class="bi bi-ticket-perforated text-amber-400"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-white font-['Poppins']">Booking Anda</h3>
                    </div>
                    <div class="p-4 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-gray-400">Nomor Antrian</span>
                            <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg">
                                <span class="text-white text-xl font-bold">{{ $activeBooking->id_urut }}</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between py-2 border-t border-white/10">
                            <span class="text-gray-400">Status</span>
                            @php
                                $statusClasses = [
                                    'pending' => 'bg-yellow-500/20 text-yellow-400',
                                    'processed' => 'bg-blue-500/20 text-blue-400',
                                    'waiting' => 'bg-orange-500/20 text-orange-400',
                                    'waiting-payment' => 'bg-purple-500/20 text-purple-400',
                                    'finish' => 'bg-green-500/20 text-green-400',
                                ];
                            @endphp
                            <span class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $statusClasses[$activeBooking->status_service] ?? 'bg-gray-500/20 text-gray-400' }}">
                                {{ ucfirst($activeBooking->status_service) }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-t border-white/10">
                            <span class="text-gray-400">Waktu Booking</span>
                            <span class="text-white">{{ $activeBooking->waktu_service->format('d/m/Y H:i') }}</span>
                        </div>

                        @if($activeBooking->status_service == 'waiting-payment')
                            <div class="mt-4 p-4 bg-purple-500/10 rounded-xl border border-purple-500/30">
                                <p class="text-purple-400 font-semibold mb-3 flex items-center gap-2">
                                    <i class="bi bi-receipt"></i> Detail Pembayaran
                                </p>
                                <div class="space-y-2">
                                    @foreach($activeBooking->services as $service)
                                        <div class="flex justify-between text-sm">
                                            <span class="text-gray-300">{{ $service->jenis_service }}</span>
                                            <span class="text-white">Rp {{ number_format($service->harga, 0, ',', '.') }}</span>
                                        </div>
                                    @endforeach
                                    <div class="flex justify-between pt-3 mt-2 border-t border-white/10 font-bold">
                                        <span class="text-white">Total</span>
                                        <span class="text-amber-400 text-lg">Rp {{ number_format($activeBooking->total_harga, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Upload Bukti Pembayaran -->
                            <div class="mt-4 p-4 bg-amber-500/10 rounded-xl border border-amber-500/30">
                                <p class="text-amber-400 font-semibold mb-3 flex items-center gap-2">
                                    <i class="bi bi-upload"></i> Upload Bukti Pembayaran
                                </p>
                                
                                @if($activeBooking->bukti_pembayaran)
                                    <div class="mb-4">
                                        <p class="text-green-400 text-sm mb-2"><i class="bi bi-check-circle"></i> Bukti sudah diupload</p>
                                        <img src="{{ asset('storage/' . $activeBooking->bukti_pembayaran) }}" 
                                            alt="Bukti Pembayaran" class="rounded-lg max-h-40 w-auto">
                                    </div>
                                @endif

                                <form action="{{ route('customer.booking.upload-bukti', $activeBooking->id_urut) }}" 
                                    method="POST" enctype="multipart/form-data" class="space-y-3">
                                    @csrf
                                    <input type="file" name="bukti_pembayaran" accept="image/*" required
                                        class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-amber-500/20 file:text-amber-400 hover:file:bg-amber-500/30 transition">
                                    <button type="submit"
                                        class="w-full h-10 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-lg font-medium text-sm transition">
                                        <i class="bi bi-upload mr-1"></i> Upload Bukti
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <!-- No Active Booking -->
                <div class="glass-card rounded-2xl p-8 text-center">
                    <div class="w-16 h-16 bg-amber-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-calendar-x text-amber-400 text-3xl"></i>
                    </div>
                    <h3 class="text-white font-semibold mb-2">Belum Ada Booking Aktif</h3>
                    <p class="text-gray-400 text-sm">Isi form di samping untuk membuat booking baru</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Riwayat Service -->
    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="p-6 border-b border-white/10 flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center">
                <i class="bi bi-clock-history text-blue-400 text-xl"></i>
            </div>
            <div>
                <h2 class="text-lg font-semibold text-white font-['Poppins']">Riwayat Service</h2>
                <p class="text-xs text-gray-500">Semua riwayat service kendaraan ini</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-white/5">
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Plat</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Kendala</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-400 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($history as $h)
                        <tr class="hover:bg-white/5 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <i class="bi bi-calendar3 text-gray-500"></i>
                                    <span class="text-gray-300">{{ $h->waktu_service->format('d/m/Y H:i') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 bg-amber-500/20 text-amber-400 rounded-lg text-sm font-medium">
                                    {{ $h->no_police }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-gray-300 text-sm">{{ Str::limit($h->deskripsi_masalah, 30) }}</span>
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
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium {{ $statusClasses[$h->status_service] ?? 'bg-gray-500/20 text-gray-400' }}">
                                    <i class="bi {{ $statusIcons[$h->status_service] ?? 'bi-question-circle' }}"></i>
                                    {{ ucfirst($h->status_service) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($h->status_service == 'pending')
                                    <form action="{{ route('customer.booking.destroy', $h->id_urut) }}" method="POST"
                                        class="inline" onsubmit="return confirm('Yakin batalkan booking?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-500/20 hover:bg-red-500/30 text-red-400 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                                            <i class="bi bi-x-lg mr-1"></i>Batalkan
                                        </button>
                                    </form>
                                @elseif($h->status_service == 'finish' || $h->status_service == 'waiting-payment')
                                    <a href="{{ route('customer.nota', $h->id_urut) }}" target="_blank"
                                        class="inline-flex items-center bg-green-500/20 hover:bg-green-500/30 text-green-400 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                                        <i class="bi bi-printer mr-1"></i>Cetak Nota
                                    </a>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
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
                                    <p class="text-gray-500 text-sm">Riwayat service akan muncul di sini</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection