<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\AntrianService;
use App\Models\Customer;
use App\Models\Kendaraan;
use App\Models\Mekanik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function index($no_police)
    {
        $customer = Customer::find(Session::get('user_id'));
        $kendaraan = Kendaraan::where('no_police', $no_police)
            ->where('id_customer', $customer->id_customer)
            ->firstOrFail();

        // Get current queue being processed
        $currentQueue = AntrianService::where('status_service', 'processed')->first();

        // Get customer's active booking (any vehicle)
        $activeBooking = AntrianService::whereHas('kendaraan', function ($q) use ($customer) {
            $q->where('id_customer', $customer->id_customer);
        })
            ->active()
            ->orderBy('waktu_service', 'desc')
            ->first();

        // Get booking history
        $history = AntrianService::whereHas('kendaraan', function ($q) use ($customer) {
            $q->where('id_customer', $customer->id_customer);
        })
            ->orderBy('waktu_service', 'desc')
            ->limit(10)
            ->get();

        // Count active mechanics
        $activeMekanik = Mekanik::aktif()->count();

        // Check if customer has ANY active booking (for restriction)
        $hasActiveBooking = $this->customerHasActiveBooking($customer);

        return view('customer.booking', compact(
            'customer',
            'kendaraan',
            'currentQueue',
            'activeBooking',
            'history',
            'activeMekanik',
            'hasActiveBooking'
        ));
    }

    public function store(Request $request, $no_police)
    {
        $request->validate([
            'kendala' => 'required|string',
        ]);

        $customer = Customer::find(Session::get('user_id'));
        $kendaraan = Kendaraan::where('no_police', $no_police)
            ->where('id_customer', $customer->id_customer)
            ->firstOrFail();

        // Check if customer has ANY active booking (strict check)
        if ($this->customerHasActiveBooking($customer)) {
            return back()->withErrors(['booking' => 'Anda masih memiliki booking yang belum selesai! Harap tunggu hingga status menjadi "finish".']);
        }

        AntrianService::create([
            'no_police' => $no_police,
            'deskripsi_masalah' => $request->kendala,
            'status_service' => 'pending',
            'waktu_service' => now(),
        ]);

        return redirect()->route('customer.booking', $no_police)
            ->with('success', 'Booking service berhasil!');
    }

    public function destroy($id_urut)
    {
        $customer = Customer::find(Session::get('user_id'));

        $antrian = AntrianService::where('id_urut', $id_urut)
            ->where('status_service', 'pending')
            ->whereHas('kendaraan', function ($q) use ($customer) {
                $q->where('id_customer', $customer->id_customer);
            })
            ->firstOrFail();

        $no_police = $antrian->no_police;
        $antrian->delete();

        return redirect()->route('customer.booking', $no_police)
            ->with('success', 'Booking berhasil dibatalkan!');
    }

    public function uploadBuktiPembayaran(Request $request, $id_urut)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $customer = Customer::find(Session::get('user_id'));

        $antrian = AntrianService::where('id_urut', $id_urut)
            ->where('status_service', 'waiting-payment')
            ->whereHas('kendaraan', function ($q) use ($customer) {
                $q->where('id_customer', $customer->id_customer);
            })
            ->firstOrFail();

        // Store the image
        if ($request->hasFile('bukti_pembayaran')) {
            // Delete old image if exists
            if ($antrian->bukti_pembayaran) {
                Storage::disk('public')->delete($antrian->bukti_pembayaran);
            }

            $path = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
            $antrian->bukti_pembayaran = $path;
            $antrian->save();
        }

        return redirect()->route('customer.booking', $antrian->no_police)
            ->with('success', 'Bukti pembayaran berhasil diupload!');
    }

    public function cetakNota($id_urut)
    {
        $customer = Customer::find(Session::get('user_id'));

        $antrian = AntrianService::with(['kendaraan.customer', 'services'])
            ->where('id_urut', $id_urut)
            ->whereHas('kendaraan', function ($q) use ($customer) {
                $q->where('id_customer', $customer->id_customer);
            })
            ->firstOrFail();

        return view('customer.nota', compact('antrian'));
    }

    private function customerHasActiveBooking($customer)
    {
        return AntrianService::whereHas('kendaraan', function ($q) use ($customer) {
            $q->where('id_customer', $customer->id_customer);
        })
            ->whereIn('status_service', ['pending', 'processed', 'waiting', 'waiting-payment'])
            ->exists();
    }
}
