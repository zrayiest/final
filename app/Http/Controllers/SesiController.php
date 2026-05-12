<?php

namespace App\Http\Controllers;

use App\Models\Sesi;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class SesiController extends Controller
{
    /**
     * Menampilkan form tambah sesi
     */
    public function create(Request $request)
    {
        $jadwal = Jadwal::findOrFail($request->jadwal_id);

        return view('admin.sesi.create', compact('jadwal'));
    }

    /**
     * Menyimpan sesi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_jadwal'   => 'required|exists:jadwals,id',
            'jam_buka'    => 'required',
            'jam_tutup'   => 'required|after:jam_buka',
            'kouta_slot'  => 'required|integer|min:1',
        ]);

        Sesi::create([
            'id_jadwal'  => $request->id_jadwal,
            'jam_buka'   => $request->jam_buka,
            'jam_tutup'  => $request->jam_tutup,
            'kouta_slot' => $request->kouta_slot,
        ]);

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Sesi berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit sesi
     */
    public function edit(string $id)
    {
        $sesi = Sesi::findOrFail($id);

        return view('admin.sesi.edit', compact('sesi'));
    }

    /**
     * Update sesi
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'jam_buka'    => 'required',
            'jam_tutup'   => 'required|after:jam_buka',
            'kouta_slot'  => 'required|integer|min:1',
        ]);

        $sesi = Sesi::findOrFail($id);

        $sesi->update([
            'jam_buka'   => $request->jam_buka,
            'jam_tutup'  => $request->jam_tutup,
            'kouta_slot' => $request->kouta_slot,
        ]);

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Sesi berhasil diubah!');
    }

    /**
     * Hapus sesi
     */
    public function destroy(string $id)
    {
        $sesi = Sesi::findOrFail($id);

        $sesi->delete();

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Sesi berhasil dihapus!');
    }
}
