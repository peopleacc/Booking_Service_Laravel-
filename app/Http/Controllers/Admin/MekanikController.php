<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mekanik;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MekanikController extends Controller
{
    public function index()
    {
        $mekaniks = Mekanik::orderBy('nama')->get();
        return view('admin.mekanik.index', compact('mekaniks'));
    }

    public function create()
    {
        return view('admin.mekanik.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'no_telepon' => 'required|string|max:20',
            'status_hadir' => 'required|in:aktif,tidak aktif',
        ]);

        $id = 'MKN' . strtoupper(Str::random(5));

        Mekanik::create([
            'id_mekanik' => $id,
            'nama' => $request->nama,
            'no_telepon' => $request->no_telepon,
            'status_hadir' => $request->status_hadir,
        ]);

        return redirect()->route('admin.mekanik.index')
            ->with('success', 'Mekanik berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $mekanik = Mekanik::findOrFail($id);
        return view('admin.mekanik.edit', compact('mekanik'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'no_telepon' => 'required|string|max:20',
            'status_hadir' => 'required|in:aktif,tidak aktif',
        ]);

        $mekanik = Mekanik::findOrFail($id);
        $mekanik->update([
            'nama' => $request->nama,
            'no_telepon' => $request->no_telepon,
            'status_hadir' => $request->status_hadir,
        ]);

        return redirect()->route('admin.mekanik.index')
            ->with('success', 'Mekanik berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $mekanik = Mekanik::findOrFail($id);
        $mekanik->delete();

        return redirect()->route('admin.mekanik.index')
            ->with('success', 'Mekanik berhasil dihapus!');
    }

    public function toggleStatus($id)
    {
        $mekanik = Mekanik::findOrFail($id);
        $mekanik->status_hadir = $mekanik->status_hadir === 'aktif' ? 'tidak aktif' : 'aktif';
        $mekanik->save();

        return redirect()->route('admin.mekanik.index')
            ->with('success', 'Status mekanik berhasil diubah!');
    }
}
