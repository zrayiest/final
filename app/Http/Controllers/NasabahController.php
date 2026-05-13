<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class NasabahController extends Controller
{
    public function index()
    {
        $users = User::query()->where('role', User::ROLE_NASABAH); // Hanya tampilkan nasabah

        // search
        if (request('search')) {
            $users->where('name', 'like', '%' . request('search') . '%')
                ->orWhere('email', 'like', '%' . request('search') . '%')
                ->orWhere('no_buku_tabungan', 'like', '%' . request('search') . '%');
        }

        // sort
        if (request()->sort == 'name_asc') {
            $users->orderBy('name', 'asc');
        } elseif (request()->sort == 'name_desc') {
            $users->orderBy('name', 'desc');
        } else {
            $users->orderBy('created_at', 'desc');
        }

        $nasabah = $users->paginate(10)->withQueryString();

        if (request()->ajax()) {
            return view('admin.nasabah.table', compact('nasabah'))->render();
        }

        return view('admin.nasabah.index', compact('nasabah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'no_buku_tabungan' => 'required|unique:users,no_buku_tabungan,' . $id,
        ]);

        $nasabah = User::findOrFail($id);

        $nasabah->no_buku_tabungan = $request->no_buku_tabungan;

        $nasabah->save();

        return redirect()->route('nasabah.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
