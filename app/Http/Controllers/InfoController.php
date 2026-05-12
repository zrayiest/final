<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Info;

class InfoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Info::query();

        // Filter Search
        if ($request->filled('search')) {
            $query->where('isi', 'LIKE', '%' . $request->search . '%');
        } else {
            $query->orderBy('created_at', 'desc');
        }


        $all_info = $query->paginate(5)->withQueryString();

        if ($request->ajax()) {
            return view('admin.info.table', compact('all_info'))->render();
        }

        return view('admin.info.index', compact('all_info'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'isi' => 'required',
            'status_aktif' => 'boolean',
        ]);

        Info::create([
            'isi' => $request->isi,
            'status_aktif' => $request->status_aktif,
        ]);

        return redirect()->back()->with('success', 'Data berhasil ditambah!');
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'isi' => 'required',
            'status_aktif' => 'boolean',
        ]);

        $info = Info::findOrFail($id);

        $info->update([
            'isi' => $request->isi,
            'status_aktif' => $request->status_aktif,
        ]);

        return redirect()->back()->with('success', 'Data berhasil diubah!');
    }

    public function destroy(string $id)
    {
        $info = Info::findOrFail($id);
        $info->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
}
