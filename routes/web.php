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
        // 🔥 ADMIN PAKAI DASHBOARD SUPER ADMIN JUGA
        return redirect()->route('super.admin.dashboard');
    }

    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');

})->name('dashboard');


/*
|--------------------------------------------------------------------------
| SUPER ADMIN AREA (SUPER ADMIN + ADMIN)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('super-admin')
    ->name('super.admin.')
    ->group(function () {

        Route::get('/manajemen-personel',
            [\App\Http\Controllers\SuperAdmin\PersonelUmumController::class,'index'])
            ->middleware('role:super_admin')
            ->name('personel.umum.index');

        Route::get('/manajemen-personel/{user}',
            [\App\Http\Controllers\SuperAdmin\PersonelUmumController::class,'show'])
            ->middleware('role:super_admin')
            ->name('personel.umum.show');

        Route::get('/dashboard', function () {

            $personelInventaris = User::with('barangs')
                ->orderBy('name')
                ->get();

            return view('super_admin.dashboard', [
                'totalPersonel' => User::count(),
                'totalAdmin'    => User::where('role','admin')->count(),
                'totalBarang'    => Barang::count(),
                'barangBaik'     => Barang::where('status','Baik')->count(),
                'barangRusak'    => Barang::where('status','Rusak')->count(),
                'barangDipinjam' => Barang::where('status','Dipinjam')->count(),
                'totalPermohonan' => Permohonan::count(),
                'pending'         => Permohonan::where('status','Pending')->count(),
                'disetujui'       => Permohonan::where('status','Disetujui')->count(),
                'ditolak'         => Permohonan::where('status','Ditolak')->count(),
                'latestLogs' => ActivityLog::latest()->take(5)->get(),
                'personelInventaris' => $personelInventaris,
            ]);

        })->name('dashboard');

        Route::get('/manajemen-admin', [PersonelController::class,'index'])
            ->middleware('role:super_admin')
            ->name('personel.index');

        Route::post('/manajemen-admin', [PersonelController::class,'store'])
            ->middleware('role:super_admin')
            ->name('personel.store');

        Route::delete('/manajemen-admin/{user}', [PersonelController::class,'destroy'])
            ->middleware('role:super_admin')
            ->name('personel.delete');

        Route::get('/manajemen-admin/{user}/edit', [PersonelController::class,'edit'])
            ->middleware('role:super_admin')
            ->name('personel.edit');

        Route::put('/manajemen-admin/{user}', [PersonelController::class,'update'])
            ->middleware('role:super_admin')
            ->name('personel.update');

        Route::resource('kategori', KategoriController::class)
            ->middleware('role:super_admin')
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


/*
|--------------------------------------------------------------------------
| ADMIN AREA (TETAP ADA, TIDAK DIHAPUS)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard',
            [DashboardController::class, 'index'])
            ->name('dashboard');

});


require __DIR__.'/auth.php';