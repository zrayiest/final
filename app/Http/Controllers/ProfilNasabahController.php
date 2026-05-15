<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilNasabahController extends Controller
{
    public function index()
    {
        $nasabah = Auth::user();

        return view('nasabah.akun.index', compact('nasabah'));
    }

    public function edit()
    {
        $user = Auth::user();

        return view('nasabah.akun.edit', compact('user'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'no_telp' => 'required|string|max:20',

            'nama_bank' => 'nullable|string|max:100',
            'no_rekening' => 'nullable|string|max:50',
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'name' => $request->name,
            'no_telp' => $request->no_telp,
            'nama_bank' => $request->nama_bank,
            'no_rekening' => $request->no_rekening,
        ]);

        return redirect()
            ->route('akun.index')
            ->with('success', 'Data berhasil diperbarui');
    }
}
