<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(Request $request)
    {
        $query = Faq::query();

        // Filter Search
        if ($request->filled('search')) {
            $query->where('pertanyaan', 'LIKE', '%' . $request->search . '%');
        } else {
            $query->orderBy('created_at', 'desc');
        }


        $all_faq = $query->paginate(5)->withQueryString();

        if ($request->ajax()) {
            return view('admin.faq.table', compact('all_faq'))->render();
        }

        return view('admin.faq.index', compact('all_faq'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pertanyaan' => 'required',
            'jawaban' => 'required',
        ]);

        Faq::create([
            'pertanyaan' => $request->pertanyaan,
            'jawaban' => $request->jawaban,
        ]);

        return redirect()->back()->with('success', 'Data berhasil ditambah!');
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'pertanyaan' => 'required',
            'jawaban' => 'required',
        ]);

        $faq = Faq::findOrFail($id);

        $faq->update([
            'pertanyaan' => $request->pertanyaan,
            'jawaban' => $request->jawaban,
        ]);

        return redirect()->back()->with('success', 'Data berhasil diubah!');
    }

    public function destroy(string $id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
}
