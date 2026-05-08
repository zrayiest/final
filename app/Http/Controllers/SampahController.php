<?php

namespace App\Http\Controllers;

use App\Models\Sampah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SampahController extends Controller
{
    public function index(Request $request)
    {
        $query = Sampah::query();

        // Filter Search
        if ($request->filled('search')) {
            $query->where('nama_sampah', 'LIKE', '%' . $request->search . '%');
        }

        // Filter Sort (Urutan)
        if ($request->sort == 'harga_asc') {
            $query->orderBy('harga', 'asc');
        } elseif ($request->sort == 'harga_desc') {
            $query->orderBy('harga', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }
        $all_sampah = $query->paginate(5)->withQueryString();

        if ($request->ajax()) {
            return view('admin.sampah.table', compact('all_sampah'))->render();
        }

        return view('admin.sampah.index', compact('all_sampah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_sampah' => 'required',
            'harga' => 'required|numeric',
            'foto_sampah' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Proses Upload Foto
        $foto = $request->file('foto_sampah');
        $nama_foto = time() . '.' . $foto->getClientOriginalExtension();
        $foto->storeAs('public/uploads/sampah', $nama_foto);

        Sampah::create([
            'nama_sampah' => $request->nama_sampah,
            'harga' => $request->harga,
            'foto_sampah' => $nama_foto,
        ]);

        return redirect()->back()->with('success', 'Data berhasil ditambah!');
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_sampah' => 'required',
            'harga' => 'required|numeric',
            'foto_sampah' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $sampah = Sampah::findOrFail($id);
        $nama_foto = $sampah->foto_sampah; // Nama foto lama

        // Jika user upload foto baru
        if ($request->hasFile('foto_sampah')) {
            // Hapus foto lama dari storage
            Storage::delete('public/uploads/sampah/' . $sampah->foto_sampah);

            // Upload foto baru
            $foto = $request->file('foto_sampah');
            $nama_foto = time() . '.' . $foto->getClientOriginalExtension();
            $foto->storeAs('public/uploads/sampah', $nama_foto);
        }

        $sampah->update([
            'nama_sampah' => $request->nama_sampah,
            'harga' => $request->harga,
            'foto_sampah' => $nama_foto,
        ]);

        return redirect()->back()->with('success', 'Data berhasil diubah!');
    }

    public function destroy(string $id)
    {
        $sampah = Sampah::findOrFail($id);

        // Hapus foto dari folder sebelum hapus data di DB
        Storage::delete('public/uploads/sampah/' . $sampah->foto_sampah);
        $sampah->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
}
