<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $all_jadwal = Jadwal::with('sesis')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('admin.jadwal.index', compact('all_jadwal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hari' => 'required',
            'status_libur' => 'boolean',
        ]);

        Jadwal::create([
            'hari' => $request->hari,
            'status_libur' => $request->status_libur,
        ]);

        return redirect()->back()->with('success', 'Data berhasil ditambah!');
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'hari' => 'required',
            'status_libur' => 'boolean',
        ]);

        $jadwal = Jadwal::findOrFail($id);

        $jadwal->update([
            'hari' => $request->hari,
            'status_libur' => $request->status_libur,
        ]);

        return redirect()->back()->with('success', 'Data berhasil diubah!');
    }

    public function destroy(string $id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
}
