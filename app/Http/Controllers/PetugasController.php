<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PetugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::query()->where('role', User::ROLE_PETUGAS); // Hanya tampilkan petugas

        // seacrh
        if (request('search')) {
            $users->where('name', 'like', '%' . request('search') . '%');
        }

        // sort
        if (request()->sort == 'name_asc') {
            $users->orderBy('name', 'asc');
        } elseif (request()->sort == 'name_desc') {
            $users->orderBy('name', 'desc');
        } else {
            $users->orderBy('created_at', 'desc');
        }

        $petugas = $users->paginate(5)->withQueryString();

        if (request()->ajax()) {
            return view('admin.petugas.table', compact('petugas'))->render();
        }

        return view('admin.petugas.index', compact('petugas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'no_telp' => 'required',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_telp' => $request->no_telp,
            'role' => User::ROLE_PETUGAS, // Default saat daftar adalah Petugas
        ]);

        return redirect()->route('admin.petugas.index')->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users,email,' . $user->id,
            'no_telp' => 'required',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'no_telp' => $request->no_telp,
        ]);

        return redirect()->route('petugas.index')->with('success', 'Data berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('petugas.index')->with('success', 'Data berhasil dihapus.');
    }
}
