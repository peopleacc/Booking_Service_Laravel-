<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AntrianService;
use App\Models\Detail;
use App\Models\Mekanik;
use App\Models\Service;
use Illuminate\Http\Request;

class KelolaAntrianController extends Controller
{
    public function index()
    {
        // Pending queue
        $pending = AntrianService::with(['kendaraan.customer'])
            ->pending()
            ->orderBy('waktu_service', 'asc')
            ->limit(10)
            ->get();

        // Waiting queue (skipped)
        $waiting = AntrianService::with(['kendaraan.customer'])
            ->waiting()
            ->limit(10)
            ->get();

        // In process queue
        $processed = AntrianService::with(['kendaraan.customer'])
            ->whereIn('status_service', ['processed', 'waiting-payment'])
            ->limit(10)
            ->get();

        // Available mechanics
        $mekanik = Mekanik::available()->get();

        // All services
        $services = Service::all();

        return view('admin.kelola-antrian', compact(
            'pending',
            'waiting',
            'processed',
            'mekanik',
            'services'
        ));
    }

    public function process(Request $request)
    {
        $request->validate([
            'id_urut' => 'required|exists:antrian_service,id_urut',
            'id_mekanik' => 'required|exists:mekanik,id_mekanik',
        ]);

        AntrianService::where('id_urut', $request->id_urut)
            ->update([
                'status_service' => 'processed',
                'id_mekanik' => $request->id_mekanik,
            ]);

        return redirect()->route('admin.kelola-antrian')
            ->with('success', 'Antrian berhasil diproses!');
    }

    public function waiting(Request $request)
    {
        $request->validate([
            'id_urut' => 'required|exists:antrian_service,id_urut',
        ]);

        AntrianService::where('id_urut', $request->id_urut)
            ->update(['status_service' => 'waiting']);

        return redirect()->route('admin.kelola-antrian')
            ->with('success', 'Antrian dipindahkan ke waiting!');
    }

    public function finish(Request $request)
    {
        $request->validate([
            'id_urut' => 'required|exists:antrian_service,id_urut',
            'services' => 'required|array|min:1',
            'services.*' => 'exists:services,id_service',
        ]);

        // Insert service details
        foreach ($request->services as $serviceId) {
            Detail::create([
                'id_service' => $serviceId,
                'id_urut' => $request->id_urut,
            ]);
        }

        // Update status
        AntrianService::where('id_urut', $request->id_urut)
            ->update([
                'status_service' => 'waiting-payment',
                'id_mekanik' => null,
            ]);

        return redirect()->route('admin.kelola-antrian')
            ->with('success', 'Service selesai, menunggu pembayaran!');
    }

    public function completePayment(Request $request)
    {
        $request->validate([
            'id_urut' => 'required|exists:antrian_service,id_urut',
            'jenis_pembayaran' => 'required|in:cash,transfer',
        ]);

        AntrianService::where('id_urut', $request->id_urut)
            ->update([
                'status_service' => 'finish',
                'jenis_pembayaran' => $request->jenis_pembayaran,
                'tanggal_selesai' => now(),
            ]);

        return redirect()->route('admin.kelola-antrian')
            ->with('success', 'Pembayaran selesai!');
    }
}
