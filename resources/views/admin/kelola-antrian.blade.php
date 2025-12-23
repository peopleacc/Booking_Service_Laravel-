@extends('layouts.admin')

@section('title', 'Kelola Antrian - Admin')
@section('page-title', 'Kelola Antrian')

@section('content')
    <!-- Stats Overview -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="glass-card rounded-xl p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-yellow-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-hourglass-split text-yellow-400"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-white">{{ count($pending) }}</p>
                    <p class="text-xs text-gray-400">Pending</p>
                </div>
            </div>
        </div>
        <div class="glass-card rounded-xl p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-orange-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-clock text-orange-400"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-white">{{ count($waiting) }}</p>
                    <p class="text-xs text-gray-400">Waiting</p>
                </div>
            </div>
        </div>
        <div class="glass-card rounded-xl p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-gear-wide-connected text-blue-400"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-white">{{ count($processed) }}</p>
                    <p class="text-xs text-gray-400">Proses</p>
                </div>
            </div>
        </div>
        <div class="glass-card rounded-xl p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-people text-green-400"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-white">{{ count($mekanik) }}</p>
                    <p class="text-xs text-gray-400">Mekanik</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid lg:grid-cols-2 gap-6 mb-6">
        <!-- Pending Queue -->
        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="p-4 border-b border-white/10 flex items-center gap-3">
                <div class="w-8 h-8 bg-yellow-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-hourglass-split text-yellow-400"></i>
                </div>
                <h3 class="text-lg font-semibold text-white font-['Poppins']">Antrian Pending</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-white/5">
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">Waktu</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">Plat</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">Customer</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-400 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($pending as $p)
                            <tr class="hover:bg-white/5 transition">
                                <td class="px-4 py-3">
                                    <span class="text-gray-300 text-sm">{{ $p->waktu_service->format('H:i') }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 bg-amber-500/20 text-amber-400 rounded text-xs font-medium">{{ $p->no_police }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-gray-300 text-sm">{{ $p->kendaraan->customer->nama_customer ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" onclick="showProcessModal({{ json_encode($p) }})"
                                        class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-400 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                                        <i class="bi bi-play-fill mr-1"></i>Proses
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                                    <i class="bi bi-inbox text-2xl mb-2 block"></i>
                                    Tidak ada antrian pending
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Process Form -->
        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="p-4 border-b border-white/10 flex items-center gap-3">
                <div class="w-8 h-8 bg-amber-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-wrench text-amber-400"></i>
                </div>
                <h3 class="text-lg font-semibold text-white font-['Poppins']">Form Proses Antrian</h3>
            </div>
            <div class="p-4">
                <form id="processForm" action="{{ route('admin.antrian.process') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="id_urut" id="formIdUrut">

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Plat Nomor</label>
                        <input type="text" id="formPlat"
                            class="w-full h-12 px-4 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:border-amber-500" readonly>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Nama Customer</label>
                        <input type="text" id="formNama"
                            class="w-full h-12 px-4 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:border-amber-500" readonly>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Kendala</label>
                        <textarea id="formKendala"
                            class="w-full h-20 px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white resize-none focus:outline-none focus:border-amber-500" readonly></textarea>
                    </div>

                    <div>
                        <label class="block text-gray-400 text-sm mb-2">Pilih Mekanik</label>
                        <select name="id_mekanik" id="formMekanik"
                            class="w-full h-12 px-4 bg-white/10 border border-white/20 rounded-xl text-white focus:outline-none focus:border-amber-500" required>
                            <option value="" class="bg-slate-800">-- Pilih Mekanik --</option>
                            @foreach($mekanik as $m)
                                <option value="{{ $m->id_mekanik }}" class="bg-slate-800">{{ $m->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit"
                            class="flex-1 h-12 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-xl font-medium transition flex items-center justify-center gap-2">
                            <i class="bi bi-play-circle"></i> Service
                        </button>
                        <button type="button" onclick="submitWaiting()"
                            class="flex-1 h-12 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition flex items-center justify-center gap-2 border border-white/20">
                            <i class="bi bi-pause-circle"></i> Waiting
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Second Row Tables -->
    <div class="grid lg:grid-cols-2 gap-6">
        <!-- Waiting Queue -->
        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="p-4 border-b border-white/10 flex items-center gap-3">
                <div class="w-8 h-8 bg-orange-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-clock text-orange-400"></i>
                </div>
                <h3 class="text-lg font-semibold text-white font-['Poppins']">Antrian Terlewat (Waiting)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-white/5">
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">No</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">Plat</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">Status</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-400 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($waiting as $w)
                            <tr class="hover:bg-white/5 transition">
                                <td class="px-4 py-3"><span class="text-white font-medium">{{ $w->id_urut }}</span></td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 bg-amber-500/20 text-amber-400 rounded text-xs font-medium">{{ $w->no_police }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 bg-orange-500/20 text-orange-400 rounded text-xs">{{ $w->status_service }}</span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" onclick="showProcessModal({{ json_encode($w) }})"
                                        class="bg-blue-500/20 hover:bg-blue-500/30 text-blue-400 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                                        <i class="bi bi-play-fill mr-1"></i>Proses
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                                    <i class="bi bi-inbox text-2xl mb-2 block"></i>
                                    Tidak ada antrian waiting
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- In Process Queue -->
        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="p-4 border-b border-white/10 flex items-center gap-3">
                <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center">
                    <i class="bi bi-gear-wide-connected text-blue-400"></i>
                </div>
                <h3 class="text-lg font-semibold text-white font-['Poppins']">Antrian Proses</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-white/5">
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">No</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">Plat</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-400 uppercase">Status</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-400 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($processed as $pr)
                            <tr class="hover:bg-white/5 transition">
                                <td class="px-4 py-3"><span class="text-white font-medium">{{ $pr->id_urut }}</span></td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 bg-amber-500/20 text-amber-400 rounded text-xs font-medium">{{ $pr->no_police }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    @if($pr->status_service == 'processed')
                                        <span class="px-2 py-1 bg-blue-500/20 text-blue-400 rounded text-xs">{{ $pr->status_service }}</span>
                                    @else
                                        <span class="px-2 py-1 bg-purple-500/20 text-purple-400 rounded text-xs">{{ $pr->status_service }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($pr->status_service == 'processed')
                                        <button type="button" onclick="showFinishModal({{ $pr->id_urut }})"
                                            class="bg-green-500/20 hover:bg-green-500/30 text-green-400 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                                            <i class="bi bi-check-lg mr-1"></i>Finish
                                        </button>
                                    @elseif($pr->status_service == 'waiting-payment')
                                        <div class="flex items-center justify-center gap-2">
                                            @if($pr->bukti_pembayaran)
                                                <span class="px-2 py-1 bg-green-500/20 text-green-400 rounded text-xs" title="Bukti sudah diupload">
                                                    <i class="bi bi-image"></i>
                                                </span>
                                            @else
                                                <span class="px-2 py-1 bg-yellow-500/20 text-yellow-400 rounded text-xs" title="Menunggu bukti">
                                                    <i class="bi bi-clock"></i>
                                                </span>
                                            @endif
                                            <button type="button" onclick="showPaymentModal({{ $pr->id_urut }})"
                                                class="bg-purple-500/20 hover:bg-purple-500/30 text-purple-400 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                                                <i class="bi bi-credit-card mr-1"></i>Bayar
                                            </button>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                                    <i class="bi bi-inbox text-2xl mb-2 block"></i>
                                    Tidak ada antrian dalam proses
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Finish Modal -->
    <div id="finishModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex justify-center items-center hidden z-50">
        <div class="glass-card rounded-2xl shadow-2xl w-full max-w-md mx-4 border border-white/20">
            <div class="p-6 border-b border-white/10 flex items-center gap-3">
                <div class="w-10 h-10 bg-green-500/20 rounded-xl flex items-center justify-center">
                    <i class="bi bi-check-circle text-green-400 text-xl"></i>
                </div>
                <h2 class="text-xl font-bold text-white font-['Poppins']">Selesaikan Service</h2>
            </div>
            <form action="{{ route('admin.antrian.finish') }}" method="POST">
                @csrf
                <input type="hidden" name="id_urut" id="finishIdUrut">
                <div class="p-6">
                    <p class="text-gray-300 mb-4">Pilih Service yang dilakukan:</p>
                    <div class="space-y-2 bg-white/5 p-4 rounded-xl max-h-60 overflow-y-auto border border-white/10">
                        @foreach($services as $s)
                            <label class="flex items-center space-x-3 p-2 hover:bg-white/5 rounded-lg cursor-pointer">
                                <input type="checkbox" name="services[]" value="{{ $s->id_service }}" 
                                    class="w-5 h-5 rounded border-white/30 text-amber-500 focus:ring-amber-500 bg-white/10">
                                <span class="text-gray-300">{{ $s->jenis_service }}</span>
                                <span class="text-amber-400 ml-auto text-sm">Rp {{ number_format($s->harga, 0, ',', '.') }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="p-6 border-t border-white/10 flex gap-3">
                    <button type="button" onclick="closeFinishModal()"
                        class="flex-1 h-12 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition">Batal</button>
                    <button type="submit" 
                        class="flex-1 h-12 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl font-medium transition">Proses Pembayaran</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Payment Modal -->
    <div id="paymentModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm flex justify-center items-center hidden z-50">
        <div class="glass-card rounded-2xl shadow-2xl w-full max-w-md mx-4 border border-white/20">
            <div class="p-6 border-b border-white/10 flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-500/20 rounded-xl flex items-center justify-center">
                    <i class="bi bi-credit-card text-purple-400 text-xl"></i>
                </div>
                <h2 class="text-xl font-bold text-white font-['Poppins']">Konfirmasi Pembayaran</h2>
            </div>
            <form action="{{ route('admin.antrian.complete-payment') }}" method="POST">
                @csrf
                <input type="hidden" name="id_urut" id="paymentIdUrut">
                <div class="p-6">
                    <!-- Bukti Pembayaran Preview -->
                    <div id="buktiPembayaranSection" class="mb-4 hidden">
                        <p class="text-gray-300 mb-2 flex items-center gap-2">
                            <i class="bi bi-image text-amber-400"></i> Bukti Pembayaran Customer:
                        </p>
                        <div class="bg-white/5 p-3 rounded-xl border border-white/10">
                            <img id="buktiPembayaranImg" src="" alt="Bukti Pembayaran" 
                                class="rounded-lg max-h-48 w-auto mx-auto cursor-pointer" 
                                onclick="openImageModal(this.src)">
                            <p class="text-center text-gray-500 text-xs mt-2">Klik gambar untuk memperbesar</p>
                        </div>
                    </div>
                    <div id="noBuktiSection" class="mb-4 hidden">
                        <div class="bg-yellow-500/10 border border-yellow-500/30 rounded-xl p-3 text-center">
                            <i class="bi bi-exclamation-triangle text-yellow-400 text-2xl"></i>
                            <p class="text-yellow-400 text-sm mt-1">Customer belum mengupload bukti pembayaran</p>
                        </div>
                    </div>

                    <p class="text-gray-300 mb-4">Pilih Jenis Pembayaran:</p>
                    <div class="space-y-3">
                        <label class="flex items-center space-x-3 p-4 bg-white/5 hover:bg-white/10 rounded-xl cursor-pointer border border-white/10 transition">
                            <input type="radio" name="jenis_pembayaran" value="cash" 
                                class="w-5 h-5 text-amber-500 focus:ring-amber-500 bg-white/10 border-white/30" required>
                            <i class="bi bi-cash-stack text-green-400 text-xl"></i>
                            <span class="text-white font-medium">Cash</span>
                        </label>
                        <label class="flex items-center space-x-3 p-4 bg-white/5 hover:bg-white/10 rounded-xl cursor-pointer border border-white/10 transition">
                            <input type="radio" name="jenis_pembayaran" value="transfer" 
                                class="w-5 h-5 text-amber-500 focus:ring-amber-500 bg-white/10 border-white/30">
                            <i class="bi bi-bank text-blue-400 text-xl"></i>
                            <span class="text-white font-medium">Transfer</span>
                        </label>
                    </div>
                </div>
                <div class="p-6 border-t border-white/10 flex gap-3">
                    <button type="button" onclick="closePaymentModal()"
                        class="flex-1 h-12 bg-white/10 hover:bg-white/20 text-white rounded-xl font-medium transition">Batal</button>
                    <button type="submit" 
                        class="flex-1 h-12 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl font-medium transition">Selesai</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Image Zoom Modal -->
    <div id="imageModal" class="fixed inset-0 bg-black/90 flex justify-center items-center hidden z-[60]" onclick="closeImageModal()">
        <img id="zoomedImage" src="" alt="Bukti Pembayaran" class="max-w-full max-h-full p-4">
        <button onclick="closeImageModal()" class="absolute top-4 right-4 text-white text-3xl">&times;</button>
    </div>

    @push('scripts')
        <script>
            // Store processed items data for payment proof lookup
            const processedItems = @json($processed);

            function showProcessModal(data) {
                document.getElementById('formIdUrut').value = data.id_urut;
                document.getElementById('formPlat').value = data.no_police;
                document.getElementById('formNama').value = data.kendaraan?.customer?.nama_customer || '-';
                document.getElementById('formKendala').value = data.deskripsi_masalah;
            }

            function submitWaiting() {
                const form = document.getElementById('processForm');
                form.action = '{{ route("admin.antrian.waiting") }}';
                form.submit();
            }

            function showFinishModal(id) {
                document.getElementById('finishIdUrut').value = id;
                document.getElementById('finishModal').classList.remove('hidden');
            }

            function closeFinishModal() {
                document.getElementById('finishModal').classList.add('hidden');
            }

            function showPaymentModal(id) {
                document.getElementById('paymentIdUrut').value = id;
                
                // Find the item and check for bukti pembayaran
                const item = processedItems.find(p => p.id_urut == id);
                const buktiSection = document.getElementById('buktiPembayaranSection');
                const noBuktiSection = document.getElementById('noBuktiSection');
                const buktiImg = document.getElementById('buktiPembayaranImg');
                
                if (item && item.bukti_pembayaran) {
                    buktiImg.src = '/storage/' + item.bukti_pembayaran;
                    buktiSection.classList.remove('hidden');
                    noBuktiSection.classList.add('hidden');
                } else {
                    buktiSection.classList.add('hidden');
                    noBuktiSection.classList.remove('hidden');
                }
                
                document.getElementById('paymentModal').classList.remove('hidden');
            }

            function closePaymentModal() {
                document.getElementById('paymentModal').classList.add('hidden');
            }

            function openImageModal(src) {
                document.getElementById('zoomedImage').src = src;
                document.getElementById('imageModal').classList.remove('hidden');
                event.stopPropagation();
            }

            function closeImageModal() {
                document.getElementById('imageModal').classList.add('hidden');
            }

            document.addEventListener('click', function (e) {
                if (e.target.id === 'finishModal') closeFinishModal();
                if (e.target.id === 'paymentModal') closePaymentModal();
            });
        </script>
    @endpush
@endsection