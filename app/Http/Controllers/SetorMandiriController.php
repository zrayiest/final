<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\JadwalHarian;
use App\Models\Pesanan;
use App\Models\PesananSampah;
use App\Models\Profil;
use App\Models\Sampah;
use App\Models\Sesi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\FotoPesanan;
use Illuminate\Support\Str;

class SetorMandiriController extends Controller
{
    public function kalender()
    {
        Carbon::setLocale('id');

        $kalender = collect();

        for ($i = 0; $i < 7; $i++) {

            $tanggal = now()->addDays($i);

            $hari = $tanggal->translatedFormat('l');

            $jadwal = Jadwal::with('sesis')
                ->where('hari', $hari)
                ->first();

            $disabled = false;

            $dataSesi = collect();

            // kalau hari libur
            if (!$jadwal || $jadwal->status_libur) {

                $disabled = true;
            } else {

                foreach ($jadwal->sesis as $sesi) {

                    $dataSesi->push([
                        'id_sesi' => $sesi->id,
                        'jam_buka' => $sesi->jam_buka,
                        'jam_tutup' => $sesi->jam_tutup
                    ]);
                }
            }

            $kalender->push([
                'tanggal' => $tanggal->format('Y-m-d'),
                'hari' => $hari,
                'disabled' => $disabled,
                'sesis' => $dataSesi
            ]);
        }

        return $kalender;
    }

    public function jadwal()
    {
        $profil = Profil::first();

        $kalender = $this->kalender();

        return view('setor-mandiri.jadwal', compact(
            'profil',
            'kalender'
        ));
    }

    public function storeJadwal(Request $request)
    {
        $request->validate([
            'id_sesi' => 'required|exists:sesis,id',
            'tanggal' => 'required|date',
        ]);

        $request->session()->put([
            'jadwal' => $request->only([
                'id_sesi',
                'tanggal'
            ]),
        ]);

        // dd(session('jadwal'));
        return redirect()->route('setor.mandiri.sampah');
    }

    public function sampah(Request $request)
    {
        $session = $request->session()->all();
        $sampahs = Sampah::latest()
            ->paginate(8)
            ->withQueryString();
        return view('setor-mandiri.sampah', compact('sampahs', 'session'));
    }

    public function storeSampah(Request $request)
    {
        $request->validate([
            'sampahs' => 'required|array|min:1',
            'sampahs.*' => 'exists:sampahs,id'
        ]);

        $request->session()->put(['sampah' => $request->sampahs]);
        // dd(session('sampah'));
        return redirect()->route('setor.mandiri.foto');
    }

    public function foto(Request $request)
    {
        if (!session('jadwal') || !session('sampah')) {
            return redirect()->route('setor.mandiri.jadwal');
        }

        return view('setor-mandiri.foto');
    }

    public function storeFoto(Request $request)
    {
        $request->validate([
            'foto_sampah.0' => 'required|image|max:2048',
            'foto_sampah.*' => 'nullable|image|max:2048',
        ]);

        $paths = [];

        if ($request->hasFile('foto_sampah')) {

            foreach ($request->file('foto_sampah') as $foto) {

                if (!$foto) continue;

                $namaFile =
                    'foto-sampah-' .
                    time() . '-' .
                    uniqid() . '.' .
                    $foto->getClientOriginalExtension();

                $path = $foto->storeAs(
                    'temp',
                    $namaFile,
                    'public'
                );

                $paths[] = $path;
            }
        }

        session([
            'foto' => [
                'foto_sampah' => $paths
            ]
        ]);

        // dd(session('foto'));

        return redirect()->route('setor.mandiri.review');
    }

    public function review(Request $request)
    {
        $session = $request->session()->all();
        $sesi = null;
        $sampahs = collect();
        $profil = Profil::first();


        if (isset($session['jadwal'])) {

            $sesi = Sesi::find(
                $session['jadwal']['id_sesi']
            );
        }

        if (isset($session['sampah'])) {

            $sampahs = Sampah::whereIn(
                'id',
                $session['sampah']
            )->get();
        }

        return view('setor-mandiri.review', compact(
            'session',
            'sesi',
            'sampahs',
            'profil',
        ));
    }

    public function storeBook(Request $request)
    {
        $request->validate([
            'metode_pencairan' => 'required|in:tabungan,transfer',
        ]);

        $session = $request->session()->all();
        $userId = Auth::id();
        $kodeUnik = $this->generateKodeUnik();

        $pesanan = DB::transaction(function () use (
            $session,
            $userId,
            $kodeUnik,
            $request
        ) {

            $jadwalHarian = JadwalHarian::firstOrCreate(
                [
                    'tanggal' => $session['jadwal']['tanggal'],
                    'sesi_id' => $session['jadwal']['id_sesi'],
                ]
            );

            // dd($jadwalHarian);

            $pesanan = Pesanan::create([
                'kode_unik' => $kodeUnik,
                'id_user' => $userId,
                'tipe_layanan' => 2, // Jemput
                'jadwal_harian_id' => $jadwalHarian->id,
                'metode_pencairan' => $request->metode_pencairan,
                'status' => 1, // Pending
            ]);

            // dd($pesanan);

            foreach ($session['sampah'] as $id_sampah) {

                PesananSampah::create([
                    'id_pesanan' => $pesanan->id,
                    'id_sampah' => $id_sampah
                ]);
            }

            // dd([
            //     'pesanan' => $pesanan,

            //     'pesanan_sampah' => PesananSampah::where(
            //         'id_pesanan',
            //         $pesanan->id
            //     )->get(),
            // ]);

            $fotos = $session['foto']['foto_sampah'] ?? [];

            $fotos = is_array($fotos)
                ? $fotos
                : [$fotos];

            $hasilFoto = [];

            foreach ($fotos as $foto) {

                if (Storage::disk('public')->exists($foto)) {

                    $extension = pathinfo(
                        $foto,
                        PATHINFO_EXTENSION
                    );

                    $namaBaru =
                        $kodeUnik . '-' .
                        Str::random(5) . '.' .
                        $extension;

                    $pathBaru = 'pesanan/' . $namaBaru;
                    Storage::disk('public')->move(
                        $foto,
                        $pathBaru
                    );

                    FotoPesanan::create([
                        'id_pesanan' => $pesanan->id,
                        'file_foto' => $pathBaru,
                    ]);

                    $hasilFoto[] = [
                        'foto_lama' => $foto,
                        'foto_baru' => $pathBaru,
                        'exists_after_move' => Storage::disk('public')
                            ->exists($pathBaru),
                    ];
                }
            }

            // dd($hasilFoto);

            return $pesanan;
        });

        // dd([
        //     'pesanan' => $pesanan,
        //     'jadwal_harian' => $pesanan->jadwalHarian,
        // ]);

        $request->session()->forget([
            'jadwal',
            'sampah',
            'foto',
        ]);

        return redirect()->route(
            'setor.mandiri.book',
            $pesanan->id
        );
    }

    public function book($id)
    {
        $pesanan = Pesanan::with([
            'jadwalHarian.sesi'
        ])->findOrFail($id);

        $profil = Profil::first();

        return view('setor-mandiri.book', compact(
            'pesanan',
            'profil',
        ));
    }

    private function generateKodeUnik()
    {
        do {
            $kode = 'BSIS-' . strtoupper(Str::random(6));
        } while (Pesanan::where('kode_unik', $kode)->exists());

        return $kode;
    }
}
