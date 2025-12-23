<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class KendaraanController extends Controller
{
    public function index()
    {
        $customer = Customer::find(Session::get('user_id'));
        $kendaraan = $customer->kendaraan;
        return view('customer.kendaraan.index', compact('customer', 'kendaraan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_police' => 'required|string|max:20|unique:kendaraan,no_police',
            'nama_kendaraan' => 'required|string|max:50',
            'jenis_kendaraan' => 'required|in:motor,mobil',
        ]);

        Kendaraan::create([
            'no_police' => $request->no_police,
            'nama_kendaraan' => $request->nama_kendaraan,
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'id_customer' => Session::get('user_id'),
        ]);

        return redirect()->route('customer.kendaraan.index')
            ->with('success', 'Kendaraan berhasil ditambahkan!');
    }

    public function destroy($no_police)
    {
        $kendaraan = Kendaraan::where('no_police', $no_police)
            ->where('id_customer', Session::get('user_id'))
            ->firstOrFail();

        $kendaraan->delete();

        return redirect()->route('customer.kendaraan.index')
            ->with('success', 'Kendaraan berhasil dihapus!');
    }
}
