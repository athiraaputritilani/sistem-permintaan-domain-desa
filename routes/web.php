
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DomainController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PermohonanController;
use App\Http\Controllers\Admin\DesaController;
use App\Http\Controllers\Admin\DataAdminController;
use App\Http\Controllers\Admin\SuratTindakLanjutController;
use App\Http\Controllers\ProfilController;

use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\OperatorPermohonanController;
use App\Http\Controllers\OperatorStatusController;
use App\Http\Controllers\OperatorDashboardController;


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA SIPDD
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');


/*
|--------------------------------------------------------------------------
| LOGIN SIPDD
|--------------------------------------------------------------------------
*/

Route::middleware(['guest', 'nocache'])->group(function () {

    Route::get('/login', [LoginController::class, 'show'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('login.store');

});


/*
|--------------------------------------------------------------------------
| PENGGUNA YANG SUDAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'nocache'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PROFIL ADMIN DAN OPERATOR DESA
    |--------------------------------------------------------------------------
    */

    Route::get('/profil', [ProfilController::class, 'index'])
        ->name('profil.index');

    Route::put('/profil', [ProfilController::class, 'update'])
        ->name('profil.update');

    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])
        ->name('profil.password.update');


    /*
    |--------------------------------------------------------------------------
    | LOGOUT ADMIN DAN OPERATOR
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | KHUSUS ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        // DASHBOARD ADMIN
        Route::get('/admin/dashboard', [DashboardController::class, 'index'])
            ->name('admin.dashboard');


        // DATA PERMOHONAN DOMAIN
        Route::get('/admin/permohonan', [PermohonanController::class, 'index'])
            ->name('admin.permohonan.index');

        Route::get('/admin/permohonan/{id}', [PermohonanController::class, 'show'])
            ->whereNumber('id')
            ->name('admin.permohonan.show');

        Route::post('/admin/permohonan/{id}/keputusan', [PermohonanController::class, 'keputusan'])
            ->whereNumber('id')
            ->name('admin.permohonan.keputusan');


        // LIHAT DOKUMEN PERSYARATAN
        Route::get('/admin/permohonan/{id}/dokumen/{dokumenId}', [
            PermohonanController::class,
            'lihatDokumen'
        ])
            ->whereNumber('id')
            ->whereNumber('dokumenId')
            ->name('admin.permohonan.dokumen.lihat');


        // DATA DOMAIN
        Route::get('/admin/domain', [DomainController::class, 'index'])
            ->name('admin.domain.index');

        Route::put('/admin/domain/{domain}/status', [
            DomainController::class,
            'updateStatus'
        ])->name('admin.domain.updateStatus');

        Route::post('/admin/domain/{domain}/monitoring', [
            DomainController::class,
            'monitor'
        ])->name('admin.domain.monitor');

        Route::get('/admin/domain/monitoring', [
            DomainController::class,
            'monitoring'
        ])->name('admin.domain.monitoring.index');

        Route::get('/admin/domain/monitoring/cetak', [
            DomainController::class,
            'cetakMonitoring'
        ])->name('admin.domain.monitoring.print');


        // DATA PENGGUNA
        Route::get('/admin/pengguna', [PenggunaController::class, 'index'])
            ->name('admin.pengguna.index');

        Route::post('/admin/pengguna', [PenggunaController::class, 'store'])
            ->name('admin.pengguna.store');

        Route::put('/admin/pengguna/{user}', [PenggunaController::class, 'update'])
            ->name('admin.pengguna.update');

        Route::patch('/admin/pengguna/{user}/status', [PenggunaController::class, 'status'])
            ->name('admin.pengguna.status');


        // DATA ADMIN
        Route::get('/admin/data-admin', [DataAdminController::class, 'index'])
            ->name('admin.dataadmin.index');

        Route::post('/admin/data-admin', [DataAdminController::class, 'store'])
            ->name('admin.dataadmin.store');

        Route::put('/admin/data-admin/{user}', [DataAdminController::class, 'update'])
            ->name('admin.dataadmin.update');

        Route::patch('/admin/data-admin/{user}/status', [DataAdminController::class, 'status'])
            ->name('admin.dataadmin.status');


        // DATA DESA
        Route::get('/admin/desa', [DesaController::class, 'index'])
            ->name('admin.desa.index');

        Route::post('/admin/desa', [DesaController::class, 'store'])
            ->name('admin.desa.store');

        Route::put('/admin/desa/{desa}', [DesaController::class, 'update'])
            ->name('admin.desa.update');

        Route::delete('/admin/desa/{desa}', [DesaController::class, 'destroy'])
            ->name('admin.desa.destroy');


        // LAPORAN
        Route::get('/admin/laporan', [LaporanController::class, 'index'])
            ->name('admin.laporan.index');

        Route::get('/admin/laporan/hasil', [LaporanController::class, 'hasil'])
            ->name('admin.laporan.hasil');

        Route::get('/admin/laporan/cetak', [LaporanController::class, 'cetak'])
            ->name('admin.laporan.cetak');

        Route::get('/admin/laporan/excel', [LaporanController::class, 'excel'])
            ->name('admin.laporan.excel');


        // SURAT TINDAK LANJUT
        Route::get('/admin/surat-tindak-lanjut', [
            SuratTindakLanjutController::class,
            'index'
        ])->name('admin.surat-tindak-lanjut.index');

        Route::get('/admin/surat-tindak-lanjut/{id}', [
            SuratTindakLanjutController::class,
            'show'
        ])
            ->whereNumber('id')
            ->name('admin.surat-tindak-lanjut.show');

        Route::put('/admin/surat-tindak-lanjut/{id}', [
            SuratTindakLanjutController::class,
            'update'
        ])
            ->whereNumber('id')
            ->name('admin.surat-tindak-lanjut.update');

        Route::post('/admin/surat-tindak-lanjut/{id}/terbitkan', [
            SuratTindakLanjutController::class,
            'terbitkan'
        ])
            ->whereNumber('id')
            ->name('admin.surat-tindak-lanjut.terbitkan');

    });


    /*
    |--------------------------------------------------------------------------
    | KHUSUS OPERATOR DESA
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:operator')
        ->prefix('operator')
        ->name('operator.')
        ->group(function () {

            // DASHBOARD OPERATOR DESA
            Route::get('/dashboard', [
                OperatorDashboardController::class,
                'index'
            ])->name('dashboard');


            // FORM PENGAJUAN DOMAIN
            Route::get('/permohonan/create', function () {
                return view('operator.permohonan.create');
            })->name('permohonan.create');


            // PROSES PENGAJUAN DOMAIN
            Route::post('/permohonan', [
                OperatorPermohonanController::class,
                'store'
            ])->name('permohonan.store');


            // STATUS DAN RIWAYAT PERMOHONAN
            Route::get('/status', [
                OperatorStatusController::class,
                'index'
            ])->name('status');


            // DETAIL PERMOHONAN
            Route::get('/status/{id}', [
                OperatorStatusController::class,
                'show'
            ])
                ->whereNumber('id')
                ->name('status.detail');


            // FORM PERBAIKAN PERMOHONAN
            Route::get('/permohonan/{id}/revisi', [
                OperatorPermohonanController::class,
                'editRevision'
            ])
                ->whereNumber('id')
                ->name('permohonan.revisi');


            // KIRIM ULANG PERMOHONAN SETELAH REVISI
            Route::post('/permohonan/{id}/revisi', [
                OperatorPermohonanController::class,
                'resubmitRevision'
            ])
                ->whereNumber('id')
                ->name('permohonan.revisi.submit');


            // MENANDAI NOTIFIKASI SUDAH DIBACA
            Route::post('/notifikasi/{id}/dibaca', [
                OperatorStatusController::class,
                'tandaiDibaca'
            ])
                ->whereNumber('id')
                ->name('notifikasi.dibaca');

        });


    /*
    |--------------------------------------------------------------------------
    | AKSES SURAT TINDAK LANJUT
    |--------------------------------------------------------------------------
    |
    | Admin dan Operator dapat mengakses surat melalui pemeriksaan
    | hak akses pada SuratTindakLanjutController.
    |
    */

    Route::get('/surat-tindak-lanjut/{id}/akses', [
        SuratTindakLanjutController::class,
        'akses'
    ])
        ->whereNumber('id')
        ->name('surat-tindak-lanjut.akses');

});
