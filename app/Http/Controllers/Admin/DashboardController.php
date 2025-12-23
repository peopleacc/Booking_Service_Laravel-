<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AntrianService;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::find(Session::get('user_id'));
        $riwayat = AntrianService::with(['kendaraan', 'mekanik'])
            ->orderBy('waktu_service', 'desc')
            ->limit(20)
            ->get();

        return view('admin.dashboard', compact('pegawai', 'riwayat'));
    }
}
