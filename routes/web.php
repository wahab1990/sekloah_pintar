<?php

use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;

// Controller: SISWA
use App\Http\Controllers\Siswa\{
    SiswaAuthController,
    SiswaTagihanController,
    SiswaPembayaranController,
    SiswaTransaksiController,
    SiswaProfilController
};

// Controller: GURU
use App\Http\Controllers\Guru\RaporController;

// Controller: PPDB & HOME
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\HomeController;

// Controller: ADMIN
use App\Http\Controllers\Admin\LaporanNilaiMapelController;

// Export/Import
use App\Exports\SiswaExport;
use App\Imports\SiswaImport;
use App\Http\Controllers\TripayCallbackController;
use App\Http\Controllers\CetakIdCardController;
use App\Http\Controllers\SlipGajiController;
use App\Models\Frontpage;
use App\Models\FrontpageProgram;
use App\Models\FrontpageUnit;
use App\Models\FrontpageGallery;
use App\Models\FrontpageTestimoni;
use App\Models\Yayasan; // untuk info profil
use App\Models\Announcement;
use App\Http\Controllers\FrontBeritaController;
use App\Http\Controllers\FrontpageController;
use App\Http\Controllers\FrontPengumumanController;



Route::get('/', [FrontpageController::class, 'index'])->name('frontpage');

Route::get('/berita', [FrontpageController::class, 'beritaIndex'])->name('berita.index');
Route::get('/berita/{slug}', [FrontpageController::class, 'beritaDetail'])->name('berita.show');

Route::get('/pengumuman', [FrontpageController::class, 'pengumumanIndex'])->name('pengumuman.index');
Route::get('/pengumuman/{id}', [FrontpageController::class, 'pengumumanDetail'])->name('pengumuman.show');


Route::post('/tripay/callback', [TripayCallbackController::class, 'handle'])
    ->name('tripay.callback');

Route::get('/absen/kiosk', [\App\Http\Controllers\AbsensiController::class, 'kiosk'])->name('absen.kiosk');
Route::post('/absen/kiosk/store', [\App\Http\Controllers\AbsensiController::class, 'kioskStore'])->name('absen.kiosk.store');

Route::get('/siswa/{siswa}/id-card', [CetakIdCardController::class, 'cetak'])
    ->name('siswa.idcard');
Route::get('/siswa/idcard/massal/{kelas_id}', [\App\Http\Controllers\CetakIdCardController::class, 'massalKelas'])
    ->name('siswa.idcard.massal.kelas');
Route::get('ppdb/kartu/{id}', [\App\Http\Controllers\PPDB\CetakKartuController::class, 'kartu'])
    ->name('ppdb.kartu.cetak');
    
Route::get('/gaji/{id}/slip', [\App\Http\Controllers\SlipGajiController::class, 'cetak'])
    ->name('gaji.slip');
// Verifikasi Slip Gaji
Route::get('/verifikasi-slip/{id}', [\App\Http\Controllers\GajiVerifikasiController::class, 'verifikasiSlip'])
    ->name('gaji.slip.verifikasi');

// Verifikasi TTD Lembaga (tanda tangan digital)
Route::get('/verifikasi-ttd/{id}', [\App\Http\Controllers\GajiVerifikasiController::class, 'verifikasiTtd'])
    ->name('gaji.ttd.verifikasi');

// ============================================================
// 👨‍🎓 SISWA
// ============================================================
Route::prefix('siswa')->name('siswa.')->group(function () {

    // 🔑 AUTH
    Route::get('/login', [SiswaAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [SiswaAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [SiswaAuthController::class, 'logout'])->middleware('auth:siswa')->name('logout');

    // 🔒 HALAMAN SISWA (HARUS LOGIN)
    Route::middleware('auth:siswa')->group(function () {

        // Dashboard
        Route::get('/dashboard', fn() => view('siswa.dashboard'))->name('dashboard');

        // Tagihan
        Route::get('/tagihan', [SiswaTagihanController::class, 'index'])->name('tagihan');

        // Pembayaran Tagihan
        Route::prefix('pembayaran')->group(function () {
            Route::get('/{id}', [SiswaPembayaranController::class, 'show'])->name('pembayaran.show');
            Route::post('/{id}', [SiswaPembayaranController::class, 'store'])->name('pembayaran.store');

            // DUITKU CHANNELS (All Payment)
            Route::get('/{id}/channels', [SiswaPembayaranController::class, 'getDuitkuChannels'])->name('duitku.channels');
            Route::get('/{id}/duitku', [SiswaPembayaranController::class, 'showDuitku'])->name('duitku.show');

            // QRIS
            Route::get('/{id}/qris', [SiswaPembayaranController::class, 'showQris'])->name('qris.show');
            Route::get('/{id}/qris/download', [SiswaPembayaranController::class, 'downloadQris'])->name('qris.download');
            Route::get('/{id}/status', [SiswaPembayaranController::class, 'cekStatusQris'])->name('qris.status');
        });

        // Riwayat Transaksi
        Route::get('/transaksi', [SiswaTransaksiController::class, 'index'])->name('transaksi');
        Route::get('/transaksi/{id}', [SiswaTransaksiController::class, 'show'])->name('transaksi.show');

        // Profil
        Route::get('/profil', fn() => view('siswa.profil'))->name('profil');
        Route::post('/profil/update', [SiswaProfilController::class, 'update'])->name('profil.update');
        Route::post('/password/update', [SiswaProfilController::class, 'updatePassword'])->name('password.update');

        // Info Sekolah
        Route::get('/info-sekolah', fn() => view('siswa.info-sekolah'))->name('info-sekolah');
    });
});


// ============================================================
// 📥 IMPORT & EXPORT SISWA
// ============================================================
Route::get('/siswa/export', fn() => Excel::download(new SiswaExport, 'data-siswa.xlsx'))->name('siswa.export');
Route::post('/siswa/import', fn() => Excel::import(new SiswaImport, request()->file('file')))->name('siswa.import');



// ============================================================
// 📝 PPDB ONLINE
// ============================================================
// Route::get('/ppdb',               [PpdbController::class, 'create'])->name('ppdb.create');
// Route::post('/ppdb',              [PpdbController::class, 'store'])->name('ppdb.store');
// Route::get('/ppdb/cek',           [PpdbController::class, 'cek'])->name('ppdb.cek');
// Route::get('/ppdb/status',        [PpdbController::class, 'statusForm'])->name('ppdb.status.form');
// Route::post('/ppdb/status',       [PpdbController::class, 'statusCheck'])->name('ppdb.status.check');
// Route::get('/ppdb/sukses/{nomor}', [PpdbController::class, 'sukses'])->name('ppdb.sukses');
// Route::get('/ppdb/cetak/{nomor}', [PpdbController::class, 'cetak'])->name('ppdb.cetak');
// Route::get('/ppdb/track/{nomor}', [PpdbController::class, 'track'])->name('ppdb.track');

Route::prefix('absensi')->group(function () {
    Route::get('/', [App\Http\Controllers\AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/', [App\Http\Controllers\AbsensiController::class, 'store'])->name('absensi.store');
});

// ============================================================
// 🎫 KARTU SANTRI PDF
// ============================================================
Route::get('/kartu-santri/{santri}', function (\App\Models\Siswa $santri) {
    return \PDF::loadView('pdf.kartu-santri', compact('santri'))
        ->setPaper('a6', 'landscape')
        ->stream('kartu-santri-' . $santri->nis . '.pdf');
})->name('kartu.santri');


// ============================================================
// 👨‍🏫 GURU (HARUS LOGIN GURU)
// ============================================================
Route::prefix('guru')->name('guru.')->middleware('auth:guru')->group(function () {
    Route::get('/rapor/cetak/sd/{siswa}',   [RaporController::class, 'cetakSd'])->name('rapor.cetak.sd');
    Route::get('/rapor/cetak/smp/{siswa}',  [RaporController::class, 'cetakSmp'])->name('rapor.cetak.smp');
    Route::get('/rapor/cetak/madin/{siswa}', [RaporController::class, 'cetakMadin'])->name('rapor.cetak.madin');
    Route::get('/rapor/cetak/{siswa}',      [RaporController::class, 'cetak'])->name('rapor.cetak');
});


// ============================================================
// 🧑‍💼 ADMIN - LAPORAN NILAI
// ============================================================
Route::prefix('admin/laporan')->name('admin.laporan.')->group(function () {
    Route::get("/nilai-mapel",        [LaporanNilaiMapelController::class, 'index'])->name('nilai');
    Route::post("/nilai-mapel/tampil", [LaporanNilaiMapelController::class, 'tampil'])->name('nilai.tampil');
    Route::post("/nilai-mapel/pdf",    [LaporanNilaiMapelController::class, 'cetakPdf'])->name('nilai.pdf');
    Route::post("/nilai-mapel/excel",  [LaporanNilaiMapelController::class, 'exportExcel'])->name('nilai.excel');
});

// 🔹 Route untuk siswa
Route::prefix('siswa')->as('siswa.')->group(base_path('routes/siswa.php'));

// 🔹 Route untuk kantin (kasir/admin kantin)
Route::prefix('kantin')->as('kantin.')->group(base_path('routes/kantin.php'));

// 🔹 Route untuk orang tua siswa
Route::prefix('ortu')->as('ortu.')->group(base_path('routes/ortu.php'));
