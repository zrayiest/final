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
        Route::get('/penjemputan', [PenjemputanController::class, 'step1'])->name('penjemputan.step1');
        Route::post('/penjemputan/step1', [PenjemputanController::class, 'storeStep1'])->name('penjemputan.store.step1');
        Route::get('/penjemputan/step2', [PenjemputanController::class, 'step2'])->name('penjemputan.step2');
        Route::post('/penjemputan/step2', [PenjemputanController::class, 'storeStep2'])->name('penjemputan.store.step2');
        Route::get('/penjemputan/step3', [PenjemputanController::class, 'step3'])->name('penjemputan.step3');
        Route::post('/penjemputan/step3', [PenjemputanController::class, 'storeStep3'])->name('penjemputan.store.step3');
        Route::get('/penjemputan/step4', [PenjemputanController::class, 'step4'])->name('penjemputan.step4');
        Route::get('/penjemputan/step5', [PenjemputanController::class, 'step5'])->name('penjemputan.step5');

        // Setor Mandiri
        Route::get('/setor-mandiri', [PenjemputanController::class, 'setorMandiri'])->name('setor.mandiri');
        Route::post('/setor-mandiri', [PenjemputanController::class, 'storeSetorMandiri'])->name('setor.mandiri.store');

        // Pesanan Saya
        Route::get('/pesanan-saya', [PenjemputanController::class, 'pesananSaya'])->name('pesanan.saya');
        Route::post('/pesanan/{pesanan}/batal', [PenjemputanController::class, 'batalPesanan'])->name('pesanan.batal');
    });
});
