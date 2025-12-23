<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AntrianService;

class CetakController extends Controller
{
    public function invoice($id_urut)
    {
        $antrian = AntrianService::with(['kendaraan.customer', 'services'])
            ->findOrFail($id_urut);

        return view('admin.cetak', compact('antrian'));
    }
}
