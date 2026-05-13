<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
    {
        $profil = Profil::firstOrCreate();
        return view('admin.profil.index', compact('profil'));
    }

    public function update(Request $request, Profil $profil)
    {
        $request->validate([
            'nama_instansi' => 'required|string|max:255',
            'alamat' => 'required|string|max:500',
            'latitude_depot' => 'nullable|numeric|between:-90,90',
            'longitude_depot' => 'nullable|numeric|between:-180,180',
            'kontak_cs' => 'nullable|string|max:20',
        ]);

        $profil->update($request->only([
            'nama_instansi',
            'alamat',
            'latitude_depot',
            'longitude_depot',
            'kontak_cs'
        ]));

        return redirect()
            ->route('profil.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
