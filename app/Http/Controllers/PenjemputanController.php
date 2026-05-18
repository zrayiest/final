<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Alamat;
use App\Models\Sampah;
use App\Models\Armada;
use App\Models\Sesi;
use App\Models\Profil;
use App\Models\PesananSampah;
use App\Models\PesananItem;
use App\Models\Extra;
use App\Models\FotoPesanan;
use App\Models\Jadwal;
use App\Models\JadwalHarian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PenjemputanController extends Controller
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

                    // ambil jadwal harian
                    $jadwalHarian = JadwalHarian::whereDate('tanggal', $tanggal)
                        ->where('sesi_id', $sesi->id)
                        ->first();

                    // kalau belum ada booking
                    $slotTerisi = $jadwalHarian
                        ? $jadwalHarian->slot_terisi
                        : 0;

                    // hitung sisa slot
                    $slotTersisa =
                        $sesi->kouta_slot - $slotTerisi;

                    $dataSesi->push([
                        'id_sesi' => $sesi->id,
                        'jam_buka' => $sesi->jam_buka,
                        'jam_tutup' => $sesi->jam_tutup,
                        'slot_tersisa' => $slotTersisa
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

    public function jadwal(Request $request)
    {
        $session = $request->session()->all();

        $alamats = Alamat::where('id_user', Auth::id())
            ->latest()
            ->get();
        $profil = Profil::first();

        $jadwals = $this->kalender();

        return view('penjemputan.jadwal', compact('alamats', 'profil', 'jadwals', 'session'));
    }

    public function storeJadwal(Request $request)
    {
        $request->validate([
            'id_alamat' => 'required|exists:alamats,id',
            'id_sesi' => 'required|exists:sesis,id',
            'tanggal' => 'required|date',
            'posisi_sampah' => 'required|in:open,bin',
        ]);

        $alamat = Alamat::where('id', $request->id_alamat)
            ->where('id_user', Auth::id())
            ->firstOrFail();

        $profil = Profil::first();
        $jarak = $this->hitungJarak($profil, $alamat);

        $request->session()->put([
            'jadwal' => $request->only([
                'id_alamat',
                'id_sesi',
                'tanggal',
                'posisi_sampah'
            ]),
            'jarak' => $jarak
        ]);
        // dd(session('step1'));
        return redirect()->route('penjemputan.sampah');
    }

    public function sampah(Request $request)
    {
        $session = $request->session()->all();
        $sampahs = Sampah::latest()
            ->paginate(8)
            ->withQueryString();
        return view('penjemputan.sampah', compact('sampahs', 'session'));
    }

    public function storeSampah(Request $request)
    {
        $request->validate([
            'sampahs' => 'required|array|min:1',
            'sampahs.*' => 'exists:sampahs,id'
        ]);

        $request->session()->put(['sampah' => $request->sampahs]);

        return redirect()->route('penjemputan.foto');
    }

    public function foto(Request $request)
    {
        if (!session('jadwal') || !session('sampah')) {
            return redirect()->route('penjemputan.jadwal');
        }

        return view('penjemputan.foto');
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

        return redirect()->route('penjemputan.armada');
    }

    public function armada(Request $request)
    {
        $step1 = session('jadwal');
        $step2 = session('sampah');
        $jarak = session('jarak');

        if (!$step1 || !$step2) {
            return redirect()->route('penjemputan.jadwal');
        }

        return view('penjemputan.armada', [
            'step1' => $step1,
            'step2' => $step2,
            'jarak' => $jarak,
            'armadas' => Armada::all()
                ->unique('jenis_armada')
                ->values(),
            'extras' => Extra::all(),
        ]);
    }

    public function storeArmada(Request $request)
    {
        $request->validate([
            'id_armada' => 'required|exists:armadas,id',
            'pesanan_items' => 'nullable|array',
        ]);

        $items = collect($request->pesanan_items ?? [])
            ->filter(fn($item) => ($item['kuantitas'] ?? 0) > 0)
            ->map(function ($item, $idExtra) {

                return [
                    'id_extra' => $idExtra,
                    'kuantitas' => $item['kuantitas']
                ];
            })
            ->values()
            ->toArray();

        $armada = Armada::findOrFail($request->id_armada);

        $jarak = session('jarak', 0);

        // 🔥 HITUNG ULANG DI BACKEND (WAJIB)
        $ongkos = ceil(($armada->tarif_per_km * $jarak) / 100) * 100;

        session([
            'armada' => [
                'id_armada' => $request->id_armada,
                'pesanan_items' => $items
            ],
            'ongkos_jemput' => $ongkos
        ]);
        // dd(session('armada'));

        // dd(session()->all());
        return redirect()->route('penjemputan.review');
    }

    public function review(Request $request)
    {
        $session = $request->session()->all();

        $alamat = null;
        $sesi = null;
        $armada = null;

        $sampahs = collect();
        $extras = collect();

        if (isset($session['jadwal'])) {

            $alamat = Alamat::find(
                $session['jadwal']['id_alamat']
            );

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

        if (isset($session['armada']['id_armada'])) {

            $armada = Armada::find(
                $session['armada']['id_armada']
            );
        }

        if (isset($session['armada']['pesanan_items'])) {

            $items = $session['armada']['pesanan_items'];

            $extraIds = collect($items)
                ->pluck('id_extra')
                ->toArray();

            $extraModels = Extra::whereIn(
                'id',
                $extraIds
            )->get()->keyBy('id');

            $extras = collect($items)->map(function ($item) use ($extraModels) {

                return [
                    'extra' => $extraModels[$item['id_extra']] ?? null,
                    'kuantitas' => $item['kuantitas']
                ];
            });
        }

        return view('penjemputan.review', compact(
            'session',
            'alamat',
            'sesi',
            'sampahs',
            'armada',
            'extras'
        ));
    }

    public function simpanPesanan(Request $request)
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
                ],
                [
                    'slot_terisi' => 0
                ]
            );

            $jadwalHarian->increment('slot_terisi');

            // dd($jadwalHarian);

            $pesanan = Pesanan::create([
                'kode_unik' => $kodeUnik,
                'id_user' => $userId,
                'tipe_layanan' => 1, // Jemput
                'id_alamat' => $session['jadwal']['id_alamat'],
                'id_armada' => $session['armada']['id_armada'] ?? null,
                'jadwal_harian_id' => $jadwalHarian->id,
                'posisi_sampah' => $session['jadwal']['posisi_sampah'] ?? null,
                'metode_pencairan' => $request->metode_pencairan,
                'ongkos_jemput' => $session['ongkos_jemput'] ?? 0,
                'status' => 1, // Pending
                'is_update_ongkir' => 1,
            ]);

            // dd($pesanan);

            foreach ($session['sampah'] as $id_sampah) {

                PesananSampah::create([
                    'id_pesanan' => $pesanan->id,
                    'id_sampah' => $id_sampah
                ]);
            }

            if (!empty($session['armada']['pesanan_items'])) {

                foreach ($session['armada']['pesanan_items'] as $item) {

                    PesananItem::create([
                        'id_pesanan' => $pesanan->id,
                        'id_extra' => $item['id_extra'],
                        'kuantitas' => $item['kuantitas']
                    ]);
                }
            }

            // dd([
            //     'pesanan' => $pesanan,

            //     'pesanan_sampah' => PesananSampah::where(
            //         'id_pesanan',
            //         $pesanan->id
            //     )->get(),

            //     'pesanan_items' => PesananItem::where(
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
            'armada',
            'foto',
            'jarak',
            'ongkos_jemput'
        ]);

        return redirect()->route(
            'penjemputan.book',
            $pesanan->id
        );
    }

    public function book($id)
    {
        $pesanan = Pesanan::with([
            'jadwalHarian.sesi',
            'alamat',
            'armada',
            'fotos'
        ])->findOrFail($id);

        $profil = Profil::first();

        return view('penjemputan.book', [
            'pesanan' => $pesanan,
            'kodeUnik' => $pesanan->kode_unik,
            'profil' => $profil,
        ]);
    }

    /**
     * Hitung jarak dengan OpenRouteService
     */
    private function hitungJarak($profil, $alamat)
    {
        if (!$profil || !$alamat) {
            return 5; // Default 5km
        }

        try {
            $apiKey = config('services.ors.key');
            if (!$apiKey) {
                return 5;
            }

            $response = Http::withHeaders(['Authorization' => $apiKey])
                ->post('https://api.openrouteservice.org/v2/directions/driving-car', [
                    'coordinates' => [
                        [$profil->longitude_depot, $profil->latitude_depot],
                        [$alamat->longitude, $alamat->latitude]
                    ]
                ]);

            if ($response->successful()) {
                $distance = $response->json()['routes'][0]['summary']['distance'] / 1000;
                return round($distance, 2);
            }
        } catch (\Exception $e) {
            Log::error('ORS Distance Error: ' . $e->getMessage());
        }

        return 5; // Fallback
    }

    /**
     * Generate unique kode BSIS-XXXX
     */
    private function generateKodeUnik()
    {
        do {
            $kode = 'BSIS-' . strtoupper(Str::random(6));
        } while (Pesanan::where('kode_unik', $kode)->exists());

        return $kode;
    }

    // ========== SETOR MANDIRI ==========
    public function setorMandiri()
    {
        return view('setor-mandiri.index');
    }

    public function storeSetorMandiri(Request $request)
    {
        $userId = Auth::id();

        $request->validate([
            'estimasi_kemasan' => 'required|integer|min:1'
        ]);

        $kodeUnik = $this->generateKodeUnik();
        $pesanan = Pesanan::create([
            'kode_unik' => $kodeUnik,
            'id_user' => $userId,
            'tipe_layanan' => 2, // Setor Mandiri
            'estimasi_kemasan' => $request->estimasi_kemasan,
            'metode_pencairan' => 1,
            'ongkos_jemput' => 0,
            'status' => 1
        ]);

        return redirect()->route('penjemputan.step5')->with('pesanan', $pesanan);
    }

    // ========== PESANAN SAYA ==========
    public function pesananSaya()
    {
        $userId = Auth::id();
        $pesanans = Pesanan::with(['alamat', 'armada', 'slot.jadwal'])
            ->where('id_user', $userId)
            ->latest()
            ->paginate(10);

        return view('pesanan-saya.index', compact('pesanans'));
    }

    public function batalPesanan(Pesanan $pesanan)
    {
        $userId = Auth::id();

        if ($pesanan->id_user !== $userId || $pesanan->status !== 1) {
            return back()->with('error', 'Tidak dapat membatalkan pesanan ini');
        }

        $pesanan->update(['status' => 5]); // Cancelled
        return back()->with('success', 'Pesanan berhasil dibatalkan');
    }
}
