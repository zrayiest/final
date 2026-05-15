<?php

namespace App\Http\Controllers;

use App\Models\Alamat;
use GuzzleHttp\Psr7\Query;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlamatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alamats = Alamat::where('id_user', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('nasabah.alamat.index', compact('alamats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('nasabah.alamat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'inisial' => 'required|string|max:255',
            'detail_jalan' => 'required|string|max:255',
            'patokan' => 'nullable|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        Alamat::create([
            'id_user' => Auth::id(),
            'inisial' => $request->inisial,
            'detail_jalan' => $request->detail_jalan,
            'patokan' => $request->patokan,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect()->route('alamat.index')
            ->with('success', 'Alamat berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('nasabah.alamat.edit', [
            'alamat' => Alamat::findOrFail($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alamat $alamat)
    {
        $request->validate([
            'inisial' => 'required|string|max:255',
            'detail_jalan' => 'required|string|max:255',
            'patokan' => 'nullable|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $alamat->ownedBy(Auth::id())->firstOrFail();

        $alamat->update([
            'inisial' => $request->inisial,
            'detail_jalan' => $request->detail_jalan,
            'patokan' => $request->patokan,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect()
            ->route('alamat.index')
            ->with('success', 'Alamat berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alamat $alamat)
    {
        $alamat->ownedBy(Auth::id())->firstOrFail();

        $alamat->delete();

        return redirect()
            ->route('alamat.index')
            ->with('success', 'Alamat berhasil dihapus!');
    }
}
