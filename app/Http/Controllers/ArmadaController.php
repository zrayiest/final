<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Armada;
use Illuminate\Support\Facades\Storage;

class ArmadaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Armada::query();

        // Filter Search
        if (request()->filled('search')) {
            $query->where('jenis_armada', 'LIKE', '%' . request()->search . '%')
                ->orWhere('plat_nomor', 'LIKE', '%' . request()->search . '%');
        }

        // Filter Sort (Urutan)
        if (request()->sort == 'tarif_asc') {
            $query->orderBy('tarif_per_km', 'asc');
        } elseif (request()->sort == 'tarif_desc') {
            $query->orderBy('tarif_per_km', 'desc');
        } elseif (request()->sort == 'jenis_armada_asc') {
            $query->orderBy('jenis_armada', 'asc');
        } elseif (request()->sort == 'jenis_armada_desc') {
            $query->orderBy('jenis_armada', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $all_armada = $query->paginate(5)->withQueryString();

        if ($request->ajax()) {
            return view('admin.armada.table', compact('all_armada'))->render();
        }

        return view('admin.armada.index', compact('all_armada'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis_armada' => 'required',
            'plat_nomor' => 'required',
            'kapasitas' => 'required|integer',
            'tarif_per_km' => 'required|numeric|min:0',
            'foto_armada' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Proses Upload Foto
        $nama_foto = null;
        if ($request->hasFile('foto_armada')) {
            $foto = $request->file('foto_armada');
            $nama_foto = time() . '.' . $foto->getClientOriginalExtension();
            $foto->storeAs('public/uploads/armada', $nama_foto);
        }

        Armada::create([
            'jenis_armada' => $request->jenis_armada,
            'plat_nomor' => $request->plat_nomor,
            'kapasitas' => $request->kapasitas,
            'tarif_per_km' => $request->tarif_per_km,
            'foto_armada' => $nama_foto,
        ]);

        return redirect()->back()->with('success', 'Data berhasil ditambah!');
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'jenis_armada' => 'required',
            'plat_nomor' => 'required',
            'kapasitas' => 'required|integer',
            'tarif_per_km' => 'required|numeric|min:0',
            'foto_armada' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $armada = Armada::findOrFail($id);
        $nama_foto = $armada->foto_armada; // Nama foto lama

        // Proses Upload Foto
        if ($request->hasFile('foto_armada')) {
            // Hapus foto lama jika ada
            if ($nama_foto) {
                Storage::delete('public/uploads/armada/' . $nama_foto);
            }

            $foto = $request->file('foto_armada');
            $nama_foto = time() . '.' . $foto->getClientOriginalExtension();
            $foto->storeAs('public/uploads/armada', $nama_foto);
        }

        $armada->update([
            'jenis_armada' => $request->jenis_armada,
            'plat_nomor' => $request->plat_nomor,
            'kapasitas' => $request->kapasitas,
            'tarif_per_km' => $request->tarif_per_km,
            'foto_armada' => $nama_foto,
        ]);

        return redirect()->back()->with('success', 'Data berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $armada = Armada::findOrFail($id);

        // Hapus foto dari storage jika ada
        if ($armada->foto_armada) {
            Storage::delete('public/uploads/armada/' . $armada->foto_armada);
        }

        $armada->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
}
