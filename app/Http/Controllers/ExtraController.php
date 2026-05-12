<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Extra;

class ExtraController extends Controller
{
    public function index(Request $request)
    {
        $query = Extra::query();

        // Filter Search
        if ($request->filled('search')) {
            $query->where('nama', 'LIKE', '%' . $request->search . '%');
        } else {
            $query->orderBy('created_at', 'desc');
        }


        $all_extra = $query->paginate(5)->withQueryString();

        if ($request->ajax()) {
            return view('admin.extra.table', compact('all_extra'))->render();
        }

        return view('admin.extra.index', compact('all_extra'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
        ]);

        Extra::create([
            'nama' => $request->nama,
        ]);

        return redirect()->back()->with('success', 'Data berhasil ditambah!');
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required',
        ]);

        $extra = Extra::findOrFail($id);

        $extra->update([
            'nama' => $request->nama,
        ]);

        return redirect()->back()->with('success', 'Data berhasil diubah!');
    }

    public function destroy(string $id)
    {
        $extra = Extra::findOrFail($id);
        $extra->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
}
