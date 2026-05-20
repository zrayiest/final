<?php

use App\Http\Controllers\AlamatController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\PenjemputanController;
use App\Http\Controllers\SampahController;
use App\Http\Controllers\ExtraController;
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProfilNasabahController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\SetorMandiriController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Models\Armada;
use Illuminate\Support\Facades\Request;

// --- RUTE PUBLIK ---
Route::get('/', function () {
    return view('dashboard');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard'); // Guest & Nasabah pakai ini

Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');
Route::post('/register', [UserController::class, 'register'])->name('register');

Route::post('/logout', [UserController::class, 'logout'])->name('logout');

Route::middleware('auth')->get('/api/armada/{armada}/tarif', function (Armada $armada, Request $request) {
    $jarak = (float) $request->query('jarak', 0);
    $ongkos = $jarak * $armada->tarif_per_km;

    return response()->json([
        'success' => true,
        'ongkos' => round($ongkos, 0),
        'formatted' => 'Rp ' . number_format(round($ongkos, 0), 0, ',', '.'), // ✅ FIXED!
        'jarak' => $jarak,
        'tarif_per_km' => $armada->tarif_per_km
    ]);
})->name('api.armada.tarif');

// --- RUTE TERPROTEKSI (Harus Login) ---
Route::middleware(['auth'])->group(function () {

    // Khusus Admin
    Route::middleware(['role:2'])->prefix('admin')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
        Route::resource('sampah', SampahController::class);
        Route::resource('faq', FaqController::class);
        Route::resource('info', InfoController::class);
        Route::resource('extra', ExtraController::class);
        Route::resource('armada', ArmadaController::class);
        Route::resource('jadwal', JadwalController::class);
        Route::resource('sesi', SesiController::class);
        Route::resource('petugas', PetugasController::class);
        Route::resource('nasabah', NasabahController::class);
        Route::resource('profil', ProfilController::class); // CRUD Profil Bank Sampah Induk
        Route::prefix('penjadwalan')->name('penjadwalan.')->group(function () {
            Route::get('/', function () {
                return view('admin.penjadwalan.index');
            })->name('index');

            Route::get('/create', function () {
                return view('admin.penjadwalan.create');
            })->name('create');
        });
    });

    // Khusus Nasabah
    Route::middleware(['role:1'])->group(function () {
        Route::get('/nasabah/dashboard', function () {
            return view('nasabah.dashboard');
        })->name('nasabah.dashboard');

        Route::resource('akun', ProfilNasabahController::class); // CRUD Profil Nasabah
        Route::resource('alamat', AlamatController::class); // CRUD Alamat Nasabah

        // Multi-step Penjemputan
        Route::get('/penjemputan', [PenjemputanController::class, 'jadwal'])
            ->name('penjemputan.jadwal');

        Route::post('/penjemputan/jadwal', [PenjemputanController::class, 'storeJadwal'])
            ->name('penjemputan.store.jadwal');


        Route::get('/penjemputan/sampah', [PenjemputanController::class, 'sampah'])
            ->name('penjemputan.sampah');

        Route::post('/penjemputan/sampah', [PenjemputanController::class, 'storeSampah'])
            ->name('penjemputan.store.sampah');


        Route::get('/penjemputan/foto', [PenjemputanController::class, 'foto'])
            ->name('penjemputan.foto');

        Route::post('/penjemputan/foto', [PenjemputanController::class, 'storeFoto'])
            ->name('penjemputan.store.foto');


        Route::get('/penjemputan/armada', [PenjemputanController::class, 'armada'])
            ->name('penjemputan.armada');

        Route::post('/penjemputan/armada', [PenjemputanController::class, 'storeArmada'])
            ->name('penjemputan.store.armada');


        Route::get('/penjemputan/review', [PenjemputanController::class, 'review'])
            ->name('penjemputan.review');

        Route::post(
            '/penjemputan/book',
            [PenjemputanController::class, 'simpanPesanan']
        )->name('penjemputan.store.book');

        Route::get(
            '/penjemputan/book/{id}',
            [PenjemputanController::class, 'book']
        )->name('penjemputan.book');

        // SETOR MANDIRI
        Route::prefix('setor-mandiri')
            ->name('setor.mandiri.')
            ->group(function () {

                // STEP 1 - Jadwal
                Route::get('/', [SetorMandiriController::class, 'jadwal'])
                    ->name('jadwal');

                Route::post('/', [SetorMandiriController::class, 'storeJadwal'])
                    ->name('jadwal.store');

                // STEP 2 - Sampah
                Route::get('/sampah', [SetorMandiriController::class, 'sampah'])
                    ->name('sampah');

                Route::post('/sampah', [SetorMandiriController::class, 'storeSampah'])
                    ->name('sampah.store');

                //  STEP 3 - Foto
                Route::get('/foto', [SetorMandiriController::class, 'foto'])
                    ->name('foto');

                Route::post('/foto', [SetorMandiriController::class, 'storefoto'])
                    ->name('foto.store');

                //  STEP 4 - Review
                Route::get('/review', [SetorMandiriController::class, 'review'])
                    ->name('review');

                // STEP 5 - Book
                Route::get('/book/{id}', [SetorMandiriController::class, 'book'])
                    ->name('book');

                Route::post('/book', [SetorMandiriController::class, 'storebook'])
                    ->name('book.store');
            });

        // Pesanan Saya
        Route::get('/pesanan-saya', [PenjemputanController::class, 'pesananSaya'])->name('pesanan.saya');
        Route::post('/pesanan/{pesanan}/batal', [PenjemputanController::class, 'batalPesanan'])->name('pesanan.batal');
    });
});
