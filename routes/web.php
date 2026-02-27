<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PermohonanController;

use App\Http\Controllers\SuperAdmin\PersonelController;
use App\Http\Controllers\SuperAdmin\PersonelUmumController;
use App\Http\Controllers\SuperAdmin\ActivityLogController;
use App\Http\Controllers\SuperAdmin\KategoriController;

use App\Http\Controllers\Admin\DashboardController;

use App\Models\Barang;
use App\Models\User;
use App\Models\Permohonan;
use App\Models\ActivityLog;

/*
|--------------------------------------------------------------------------
| HOME (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('home');
})->name('home');

/*
|--------------------------------------------------------------------------
| PUBLIC AREA
|--------------------------------------------------------------------------
*/
Route::get('/barang', [BarangController::class, 'publicIndex'])
    ->name('barang.public');

Route::get('/permohonan', [PermohonanController::class, 'create'])
    ->name('permohonan.create');

Route::post('/permohonan', [PermohonanController::class, 'store'])
    ->name('permohonan.store');

Route::get('/cek-status', [PermohonanController::class, 'cekForm'])
    ->name('permohonan.cek');

Route::post('/cek-status', [PermohonanController::class, 'cekStatus'])
    ->name('permohonan.cek.proses');

/*
|--------------------------------------------------------------------------
| DASHBOARD REDIRECT BY ROLE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->get('/dashboard', function (Request $request) {

    $role = auth()->user()->role ?? 'user';

    if ($role === 'super_admin') {
        return redirect()->route('super.admin.dashboard');
    }

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');

})->name('dashboard');

/*
|--------------------------------------------------------------------------
| SUPER ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:super_admin'])
    ->prefix('super-admin')
    ->name('super.admin.')
    ->group(function () {

        Route::get('/manajemen-personel', [PersonelUmumController::class,'index'])
            ->name('personel.umum.index');

        Route::get('/manajemen-personel/{user}', [PersonelUmumController::class,'show'])
            ->name('personel.umum.show');

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD SUPER ADMIN
        |--------------------------------------------------------------------------
        */
        Route::get('/dashboard', function () {

            $personelInventaris = User::with('barangs')
                ->orderBy('name')
                ->get();

            // ===== DATA PIE CHART BARANG =====
            $chartBarang = [
                'Baik'     => Barang::where('status','Baik')->count(),
                'Rusak'    => Barang::where('status','Rusak')->count(),
                'Dipinjam' => Barang::where('status','Dipinjam')->count(),
            ];

            // ===== DATA PIE CHART PERMOHONAN =====
            $chartPermohonan = [
                'Pending'   => Permohonan::where('status','Pending')->count(),
                'Disetujui' => Permohonan::where('status','Disetujui')->count(),
                'Ditolak'   => Permohonan::where('status','Ditolak')->count(),
            ];

            return view('super_admin.dashboard', [

                // Personel
                'totalPersonel' => User::count(),
                'totalAdmin'    => User::where('role','admin')->count(),

                // Barang
                'totalBarang'    => Barang::count(),
                'barangBaik'     => Barang::whereRaw('LOWER(status) = ?', ['baik'])->count(),
                'barangRusak'    => Barang::whereRaw('LOWER(status) = ?', ['rusak'])->count(),
                'barangDipinjam' => Barang::whereRaw('LOWER(status) = ?', ['dipinjam'])->count(),

                // Permohonan
                'totalPermohonan' => Permohonan::count(),
                'pending'         => Permohonan::where('status','Pending')->count(),
                'disetujui'       => Permohonan::where('status','Disetujui')->count(),
                'ditolak'         => Permohonan::where('status','Ditolak')->count(),

                // Activity
                'latestLogs' => ActivityLog::latest()->take(5)->get(),

                // tabel inventaris personel
                'personelInventaris' => $personelInventaris,

                // ===== CHART DATA =====
                'chartBarangLabels'      => array_keys($chartBarang),
                'chartBarangData'        => array_values($chartBarang),
                'chartPermohonanLabels'  => array_keys($chartPermohonan),
                'chartPermohonanData'    => array_values($chartPermohonan),
            ]);

        })->name('dashboard');

        Route::get('/manajemen-admin', [PersonelController::class,'index'])
            ->name('personel.index');

        Route::post('/manajemen-admin', [PersonelController::class,'store'])
            ->name('personel.store');

        Route::get('/manajemen-admin/{user}/edit', [PersonelController::class,'edit'])
            ->name('personel.edit');

        Route::put('/manajemen-admin/{user}', [PersonelController::class,'update'])
            ->name('personel.update');

        Route::delete('/manajemen-admin/{user}', [PersonelController::class,'destroy'])
            ->name('personel.delete');

        Route::resource('kategori', KategoriController::class)
            ->names([
                'index'   => 'kategori.index',
                'create'  => 'kategori.create',
                'store'   => 'kategori.store',
                'edit'    => 'kategori.edit',
                'update'  => 'kategori.update',
                'destroy' => 'kategori.delete',
            ])
            ->except(['show']);

        Route::resource('barang', BarangController::class)
            ->names([
                'index'   => 'barang.index',
                'create'  => 'barang.create',
                'store'   => 'barang.store',
                'edit'    => 'barang.edit',
                'update'  => 'barang.update',
                'destroy' => 'barang.delete',
            ])
            ->except(['show']);

        Route::get('/permohonan', [PermohonanController::class,'index'])
            ->name('permohonan.index');

        Route::get('/activity-log', [ActivityLogController::class,'index'])
            ->name('activity.index');
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // ✅ KATEGORI (ADMIN CRUD)
        Route::resource('kategori', \App\Http\Controllers\Admin\KategoriController::class)
            ->names([
                'index'   => 'kategori.index',
                'create'  => 'kategori.create',
                'store'   => 'kategori.store',
                'edit'    => 'kategori.edit',
                'update'  => 'kategori.update',
                'destroy' => 'kategori.delete',
            ])
            ->except(['show']);

        Route::get('/barang', function () {
            return view('admin.barang.index');
        })->name('barang.index');

        Route::get('/permohonan', function () {
            return view('admin.permohonan.index');
        })->name('permohonan.index');

        Route::get('/activity-log', function () {
            return view('admin.activity.index');
        })->name('activity.index');
});

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';