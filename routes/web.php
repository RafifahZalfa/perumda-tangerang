<?php

use App\Http\Controllers\PanganController;
use App\Http\Controllers\Public\PasarController;
use App\Http\Controllers\Public\PublicInfoPanganController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\SatuanController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;

Route::get('/', function () {
    return view('welcome');
});
// Login & Logout
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

use App\Http\Middleware\AdminMiddleware;

// jika user sudah login (dengan middleware admin)
Route::middleware([AdminMiddleware::class])->group(function () {
    Route::get('/admin/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    // Route pasar admin (hanya bisa diakses jika sudah login)
    Route::prefix('admin')->group(function () {
        Route::get('pasar', [App\Http\Controllers\Admin\PasarController::class, 'index'])->name('admin.pasar.index');
        Route::get('pasar/create', [App\Http\Controllers\Admin\PasarController::class, 'create'])->name('admin.pasar.create');
        Route::post('pasar', [App\Http\Controllers\Admin\PasarController::class, 'store'])->name('admin.pasar.store');
        Route::get('pasar/{id}/edit', [App\Http\Controllers\Admin\PasarController::class, 'edit'])->name('admin.pasar.edit');
        Route::put('pasar/{id}', [App\Http\Controllers\Admin\PasarController::class, 'update'])->name('admin.pasar.update');
        Route::post('pasar/bulk-delete', [App\Http\Controllers\Admin\PasarController::class, 'bulkDelete'])->name('admin.pasar.bulkDelete');
    });
});

// redirect otomatis ke login kalau akses /admin tanpa login
Route::get('/admin', function () {
    return redirect()->route('admin.login');
});



Route::prefix('admin')->group(function () {
    Route::get('/pesan', [App\Http\Controllers\Admin\PesanController::class, 'index'])->name('admin.pesan.index');
    Route::get('/pesan/{id}', [App\Http\Controllers\Admin\PesanController::class, 'show'])->name('admin.pesan.show');
    Route::post('/pesan', [App\Http\Controllers\Admin\PesanController::class, 'store'])->name('admin.pesan.store');
    Route::post('/admin/pesan/bulk-delete', [App\Http\Controllers\Admin\PesanController::class, 'bulkDelete'])->name('admin.pesan.bulkDelete');
  Route::get('/admin/pesan/check-new', [PesanController::class, 'checkNew'])->name('admin.pesan.checkNew');

});




use App\Http\Controllers\Admin\KategoriController;
Route::prefix('admin/kategori')->name('admin.kategori.')->group(function () {
    Route::get('/', [KategoriController::class, 'index'])->name('index');
    Route::get('/create', [KategoriController::class, 'create'])->name('create');
    Route::post('/', [KategoriController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [KategoriController::class, 'edit'])->name('edit');
    Route::put('/{id}', [KategoriController::class, 'update'])->name('update');
    Route::post('/bulk-delete', [KategoriController::class, 'bulkDelete'])->name('bulkDelete');
});


//route harga komoditas admin
Route::prefix('admin/harga_akomodasi')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\HargaAkomodasiController::class, 'index'])->name('admin.harga_akomodasi.index');
    Route::get('/create', [App\Http\Controllers\Admin\HargaAkomodasiController::class, 'create'])->name('admin.harga_akomodasi.create');
    Route::post('/admin/harga_komoditas/store', [App\Http\Controllers\Admin\HargaAkomodasiController::class, 'store'])->name('admin.harga_akomodasi.store');
    Route::post('/', [App\Http\Controllers\Admin\HargaAkomodasiController::class, 'store'])->name('admin.harga_akomodasi.store');
    Route::get('/{hargaAkomodasi}/edit', [App\Http\Controllers\Admin\HargaAkomodasiController::class, 'edit'])->name('admin.harga_akomodasi.edit');
    Route::put('/{hargaAkomodasi}', [App\Http\Controllers\Admin\HargaAkomodasiController::class, 'update'])->name('admin.harga_akomodasi.update');
    Route::post('/admin/harga-komoditas/bulk-delete', [App\Http\Controllers\Admin\HargaAkomodasiController::class, 'bulkDelete'])->name('admin.harga_akomodasi.bulkDelete');
Route::delete('/harga-akomodasi/mass-destroy', [App\Http\Controllers\Admin\HargaAkomodasiController::class, 'massDestroy'])->name('admin.harga_akomodasi.mass_destroy');
Route::delete('/harga-akomodasi/{id}', [App\Http\Controllers\Admin\HargaAkomodasiController::class, 'destroy'])->name('admin.harga_akomodasi.destroy');


});


//route event admin
Route::prefix('admin/event')->name('admin.event.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\EventController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\Admin\EventController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\Admin\EventController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [App\Http\Controllers\Admin\EventController::class, 'edit'])->name('edit');
    Route::put('/{id}', [App\Http\Controllers\Admin\EventController::class, 'update'])->name('update');
    Route::post('event/bulk-delete', [App\Http\Controllers\Admin\EventController::class, 'bulkDelete'])->name('bulkDelete');
});

//route berita admin
Route::prefix('admin/berita')->name('admin.berita.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\BeritaController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\Admin\BeritaController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\Admin\BeritaController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [App\Http\Controllers\Admin\BeritaController::class, 'edit'])->name('edit');
    Route::put('/{id}', [App\Http\Controllers\Admin\BeritaController::class, 'update'])->name('update');
    Route::post('berita/bulk-delete', [App\Http\Controllers\Admin\BeritaController::class, 'bulkDelete'])->name('bulkDelete');
});

Route::prefix('admin/satuan')->name('admin.satuan.')->group(function () {
    Route::get('/', [SatuanController::class, 'index'])->name('index');
    Route::get('/create', [SatuanController::class, 'create'])->name('create');
    Route::post('/', [SatuanController::class, 'store'])->name('store');
    Route::get('/{satuan}/edit', [SatuanController::class, 'edit'])->name('edit');
    Route::put('/{satuan}', [SatuanController::class, 'update'])->name('update');
    Route::post('/bulk-delete', [SatuanController::class, 'bulkDelete'])->name('bulkDelete');
});



use App\Http\Controllers\VisitorController;

// Route untuk melacak pengunjung
Route::get('/', [VisitorController::class, 'trackVisitor'])->name('admin.dashboard');

// Route untuk menampilkan data pengunjung di admin
Route::get('/admin/visitors', [VisitorController::class, 'showVisitors'])->name('admin.visitors.index');

use App\Http\Controllers\PublicController;

// Public dashboard (tanpa group)
Route::get('/public/dashboard', [PublicController::class, 'dashboard'])->name('public.dashboard');

// Halaman utama public
Route::get('/', [PublicController::class, 'index'])->name('public.index');

// Kategori public
Route::get('/kategori/{kategori}', [PublicController::class, 'showKategori'])->name('public.kategori');

// Info pasar
Route::get('/pasar/{id}', [ App\Http\Controllers\public\PasarController::class, 'show'])->name('public.pasar.show');

// Group route public (optional jika pakai prefix /public)
Route::prefix('public')->group(function () {
    Route::get('dashboard', [PublicController::class, 'dashboard'])->name('public.dashboard');

    // Halaman lain
    Route::get('selayang', [PublicController::class, 'selayang'])->name('public.selayang');
    Route::get('pimpinan', [PublicController::class, 'pimpinan'])->name('public.pimpinan');
    Route::get('tupoksi', [PublicController::class, 'topoksi'])->name('public.topoksi');
    Route::get('struktur', [PublicController::class, 'struktur'])->name('public.struktur');
    Route::get('visi', [PublicController::class, 'visi'])->name('public.visi');
    Route::get('peraturan', [PublicController::class, 'peraturan'])->name('public.peraturan');
    Route::get('pesan', [PublicController::class, 'pesan'])->name('public.pesan');
});


//route public
Route::get('public/berita', [\App\Http\Controllers\public\BeritaController::class, 'index']);
Route::get('public/kegiatan', [\App\Http\Controllers\public\KegiatanController::class, 'index']);
Route::get('public/kontak', [\App\Http\Controllers\public\KontakController::class, 'index']);
Route::post('public/kontak/kirim', [\App\Http\Controllers\public\KontakController::class, 'kirim'])->name('kontak.kirim');

// Route untuk halaman utama berita (index)
Route::get('/berita', [App\Http\Controllers\public\BeritaController::class, 'index'])->name('public.berita.index');
Route::get('/berita/{id}', [App\Http\Controllers\public\BeritaController::class, 'show'])->name('public.berita.show');
// Route untuk detail berita pakai slug
Route::get('/berita/{slug}', [App\Http\Controllers\public\BeritaController::class, 'show'])->name('public.berita.show');



use App\Http\Controllers\public\KegiatanController;

Route::prefix('public')->group(function () {
    Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
    Route::get('/kegiatan/{id}', [KegiatanController::class, 'detail'])->name('kegiatan.detail');
});

//route harga akomodasi public
Route::get('/public/harga_komoditas', [App\Http\Controllers\public\PublicHargaAkomodasiController::class, 'index'])->name('public.harga_akomodasi.index');
Route::get('/public/harga_komoditas/create', [App\Http\Controllers\public\PublicHargaAkomodasiController::class, 'create'])->name('public.harga_akomodasi.create');
Route::post('/public/harga_komoditas', [App\Http\Controllers\public\PublicHargaAkomodasiController::class, 'store'])->name('public.harga_akomodasi.store');
Route::get('/harga_komoditas', [App\Http\Controllers\public\PublicHargaAkomodasiController::class, 'index'])->name('harga_akomodasi');
Route::post('/harga_akomodasi/simpan', [PublicHargaAkomodasiController::class, 'store'])->name('public.harga_akomodasi.store');


Route::prefix('public')->group(function() {
    // Route untuk halaman dashboard
    Route::get('/', [PublicController::class, 'index'])->name('public.dashboard');

    // Route untuk menampilkan detail kategori berdasarkan slug
    Route::get('/pangan/{slug}', [PublicController::class, 'showPangan'])->name('public.pangan.detail');
    Route::get('pangan', [PublicInfoPanganController::class, 'index'])->name('public.pangan.index');
    Route::get('pangan/{slug}', [App\Http\Controllers\public\PublicInfoPanganController::class, 'showDetail'])->name('public.pangan.detail');

    // Route untuk menampilkan detail berita berdasarkan ID
    Route::get('/berita/{id}', [PublicController::class, 'showDetailBerita'])->name('public.berita.detail');
});

use App\Http\Controllers\Admin\SelayangPandangController;
// Route untuk admin Selayang Pandang
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('selayang_pandang', SelayangPandangController::class);
});
Route::post('admin/selayang_pandang/store', [SelayangPandangController::class, 'store'])->name('admin.selayang_pandang.store');
Route::get('/admin/selayang_pandang/{selayangPandang}/edit', [SelayangPandangController::class, 'edit'])->name('admin.selayang_pandang.edit');
Route::put('/admin/selayang_pandang/{selayangPandang}', [SelayangPandangController::class, 'update'])->name('admin.selayang_pandang.update');
use App\Http\Controllers\public\SelayangPandangPublicController;
Route::get('/public/selayang_pandang', [SelayangPandangPublicController::class, 'index'])->name('public.selayang_pandang');

use App\Http\Controllers\Admin\TupoksiController;
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('tupoksi', TupoksiController::class);
});
use App\Http\Controllers\public\TupoksiPublicController;
Route::get('/public/tupoksi', [TupoksiPublicController::class, 'index'])->name('public.tupoksi');

use App\Http\Controllers\Admin\VisiMisiController;
use App\Http\Controllers\public\VisiMisiPublicController;
// Admin Routes visi
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('visi_misi', VisiMisiController::class);
});
// Public Routes visi
Route::get('/public/visi_misi', [VisiMisiPublicController::class, 'index'])->name('public.visi_misi');


use App\Http\Controllers\Admin\PeraturanController;
Route::prefix('admin')->name('admin.')->group(function () {
    Route::prefix('peraturan')->name('peraturan.')->group(function () {
        Route::get('/', [PeraturanController::class, 'index'])->name('index');
        Route::get('/create', [PeraturanController::class, 'create'])->name('create');
        Route::post('/', [PeraturanController::class, 'store'])->name('store');
        Route::get('/{peraturan}/edit', [PeraturanController::class, 'edit'])->name('edit');
        Route::put('/{peraturan}', [PeraturanController::class, 'update'])->name('update');
        Route::delete('/{peraturan}', [PeraturanController::class, 'destroy'])->name('destroy'); // tombol hapus
    });
});
use App\Http\Controllers\public\PeraturanPublicController;
Route::get('/peraturan', [PeraturanPublicController::class, 'index'])->name('public.peraturan.index');
Route::get('/peraturan/{peraturan}', [PeraturanPublicController::class, 'show'])->name('peraturan.show');


use App\Http\Controllers\Admin\StrukturController;
use App\Http\Controllers\public\StrukturPublicController;
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('struktur', StrukturController::class);
});
Route::get('public/struktur', [StrukturPublicController::class, 'index'])->name('public.struktur.index');


// Admin
use App\Http\Controllers\Admin\PimpinanController as AdminPimpinanController;
Route::prefix('admin')->group(function () {
    Route::get('pimpinan', [AdminPimpinanController::class, 'index'])->name('admin.pimpinan.index');
    Route::get('pimpinan/create', [AdminPimpinanController::class, 'create'])->name('admin.pimpinan.create');
    Route::post('pimpinan', [AdminPimpinanController::class, 'store'])->name('admin.pimpinan.store');
    Route::get('pimpinan/{pimpinan}/edit', [AdminPimpinanController::class, 'edit'])->name('admin.pimpinan.edit');
    Route::put('pimpinan/{pimpinan}', [AdminPimpinanController::class, 'update'])->name('admin.pimpinan.update');
    Route::delete('pimpinan/{pimpinan}', [AdminPimpinanController::class, 'destroy'])->name('admin.pimpinan.destroy');
    Route::post('pimpinan/bulk-delete', [AdminPimpinanController::class, 'bulkDelete'])->name('admin.pimpinan.bulkDelete');
});

// Public
use App\Http\Controllers\public\PimpinanController as PublicPimpinanController;
Route::get('/pimpinan', [PublicPimpinanController::class, 'index'])->name('public.pimpinan');


use App\Http\Controllers\Admin\JabatanController;

Route::prefix('admin')->group(function () {
    Route::get('jabatan', [JabatanController::class, 'index'])->name('admin.jabatan.index');
    Route::get('jabatan/create', [JabatanController::class, 'create'])->name('admin.jabatan.create');
    Route::post('jabatan', [JabatanController::class, 'store'])->name('admin.jabatan.store');
    Route::get('jabatan/{jabatan}/edit', [JabatanController::class, 'edit'])->name('admin.jabatan.edit');
    Route::put('jabatan/{jabatan}', [JabatanController::class, 'update'])->name('admin.jabatan.update');
    Route::delete('jabatan/{jabatan}', [JabatanController::class, 'destroy'])->name('admin.jabatan.destroy');
    Route::post('jabatan/bulk-delete', [JabatanController::class, 'bulkDelete'])->name('admin.jabatan.bulkDelete');
});

use App\Http\Controllers\public\JabatanController as JabatanPublicController;
// Public routes
Route::get('/jabatan', [JabatanPublicController::class, 'index'])->name('public.jabatan.index');

use App\Http\Controllers\Admin\PesanDireksiController;
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('pesan_direksi', PesanDireksiController::class);
});
use App\Http\Controllers\public\PesanDireksiController as PublicPesanDireksiController;
Route::get('/direksi', [PublicPesanDireksiController::class, 'index'])->name('public.direksi');


use App\Http\Controllers\public\AgendaPublicController;
use App\Http\Controllers\Admin\AgendaController;
// Route agenda admin
Route::prefix('admin')->group(function () {
    Route::get('agenda', [App\Http\Controllers\Admin\AgendaController::class, 'index'])->name('admin.agenda.index');
    Route::get('agenda/create', [App\Http\Controllers\Admin\AgendaController::class, 'create'])->name('admin.agenda.create');
    Route::post('agenda', [App\Http\Controllers\Admin\AgendaController::class, 'store'])->name('admin.agenda.store');
    Route::get('agenda/{id}/edit', [App\Http\Controllers\Admin\AgendaController::class, 'edit'])->name('admin.agenda.edit');
    Route::put('agenda/{id}', [App\Http\Controllers\Admin\AgendaController::class, 'update'])->name('admin.agenda.update');
    Route::delete('agenda/{id}', [App\Http\Controllers\Admin\AgendaController::class, 'destroy'])->name('admin.agenda.destroy');
    Route::post('agenda/bulk-delete', [App\Http\Controllers\Admin\AgendaController::class, 'bulkDelete'])->name('admin.agenda.bulkDelete');
});

// Public route
Route::get('/agenda', [AgendaPublicController::class, 'index'])->name('public.agenda.index');
Route::get('/agenda/{id}', [AgendaPublicController::class, 'show'])->name('public.agenda.show');



use App\Http\Controllers\public\LokerPublicController;
// Admin
use App\Http\Controllers\Admin\LokerController as AdminLokerController;
Route::prefix('admin')->group(function () {
    Route::get('loker', [AdminLokerController::class, 'index'])->name('admin.loker.index');
    Route::get('loker/create', [AdminLokerController::class, 'create'])->name('admin.loker.create');
    Route::post('loker', [AdminLokerController::class, 'store'])->name('admin.loker.store');
    Route::get('loker/{id}/edit', [AdminLokerController::class, 'edit'])->name('admin.loker.edit');
    Route::put('loker/{id}', [AdminLokerController::class, 'update'])->name('admin.loker.update');
    Route::delete('loker/{id}', [AdminLokerController::class, 'destroy'])->name('admin.loker.destroy');
    Route::post('loker/bulk-delete', [AdminLokerController::class, 'bulkDelete'])->name('admin.loker.bulkDelete');
});
// Public
Route::get('/loker', [LokerPublicController::class, 'index'])->name('public.loker.index');
Route::get('/loker/{id}', [LokerPublicController::class, 'show'])->name('public.loker.show');


use App\Http\Controllers\Admin\GaleriController;
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('galeri', GaleriController::class);
    Route::delete('galeri/album/{id}', [GaleriController::class, 'destroyAlbumPhoto'])->name('galeri.album.destroy');
});
use App\Http\Controllers\public\GaleriPublicController;
// Public
Route::get('/galeri', [GaleriPublicController::class, 'index'])->name('public.galeri.index');
Route::get('/galeri/{id}', [GaleriPublicController::class, 'detail'])->name('public.galeri.detail');

use App\Http\Controllers\PublicProductController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
// PUBLIC
Route::get('/belanja', [PublicProductController::class, 'index'])->name('public.products.index');
Route::get('/produk/{id}', [PublicProductController::class, 'show'])->name('public.products.show');
// ADMIN
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');

    Route::post('/products/bulk-delete', [AdminProductController::class, 'bulkDelete'])->name('products.bulkDelete');
});

use App\Http\Controllers\CartController;

Route::middleware('auth')->group(function () {
    // Keranjang
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('public.cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('public.cart.index');
    Route::post('/cart/bulk-action', [CartController::class, 'bulkAction'])->name('public.cart.bulkAction');
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('public.cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('public.cart.remove');
    

    // Checkout dari keranjang
    Route::get('/cart/checkout', [CartController::class, 'checkout'])->name('public.cart.checkout');
    Route::post('/cart/checkout', [CartController::class, 'processCheckout'])->name('public.cart.processCheckout');

    // Halaman struk dan sukses transaksi
    Route::get('/checkout/struk/{id}', [CartController::class, 'struk'])->name('public.checkout.struk');
    Route::get('/checkout/success/{id}', [CartController::class, 'showSuccessPage'])->name('public.checkout.success');

    Route::post('/checkout/{id}/upload-bukti', [CartController::class, 'uploadBukti'])->name('public.checkout.upload_bukti');
   Route::get('/checkout/loading/{id}', [CartController::class, 'showLoading'])->name('public.checkout.loading');


});


use App\Http\Controllers\CheckoutController;

Route::middleware(['auth'])->prefix('checkout')->name('public.checkout.')->group(function () {
    Route::get('/single/{id}', [CheckoutController::class, 'single'])->name('single');
    Route::post('/process-single', [CheckoutController::class, 'processSingle'])->name('processSingle');
    Route::get('/struk/{id}', [CheckoutController::class, 'checkoutSuccess'])->name('success');
    Route::post('/{id}/upload-bukti', [CheckoutController::class, 'uploadBukti'])->name('upload_bukti');
    // ✅ Ini tetap route struk final (halaman cetak struk transaksi)
Route::get('/struk/{id}', [CheckoutController::class, 'checkoutSuccess'])->name('struk');
Route::post('/{id}/upload-bukti', [CheckoutController::class, 'uploadBukti'])->name('upload_bukti');
// ✅ Ini route untuk tampilan awal sukses, misalnya dengan loading atau info transaksi
Route::get('/success/{id}', [CheckoutController::class, 'showSuccessPage'])->name('success');

});
use App\Http\Controllers\public\ProfileController;

Route::prefix('alamat')->middleware(['auth'])->group(function () {
    Route::get('/', [ProfileController::class, 'indexAlamat'])->name('public.alamat.index'); // ✅ benar
    Route::get('/edit', [ProfileController::class, 'editAlamat'])->name('public.alamat.edit');
    Route::post('/update', [ProfileController::class, 'updateAlamat'])->name('public.alamat.update');
});

use App\Http\Controllers\Admin\TransactionController;
Route::prefix('admin')->group(function() {
    Route::get('/transaction', [TransactionController::class, 'index'])->name('admin.transaction.index');
    Route::get('/transaction/{id}', [TransactionController::class, 'show'])->name('admin.transaction.show');
    Route::get('transactions/export/pdf', [TransactionController::class, 'exportPdf'])->name('admin.transaction.exportPdf');
    Route::delete('/admin/transactions/bulk-delete', [TransactionController::class, 'bulkDelete'])->name('admin.transaction.bulkDelete');
});

use App\Http\Controllers\PublicTransactionController;
Route::post('/checkout', [PublicTransactionController::class, 'store'])->name('public.checkout.store');
Route::get('/transaksi/belum-bayar', [PublicTransactionController::class, 'belumBayar'])->name('public.transaksi.belum-bayar');

Route::middleware(['auth'])->group(function () {
    Route::get('/pengiriman', [PublicTransactionController::class, 'indexPengiriman'])->name('public.pengiriman.index');
    Route::get('/pengiriman/{id}', [PublicTransactionController::class, 'showPengiriman'])->name('public.pengiriman.show');
    Route::post('/pengiriman/{id}/cancel', [PublicTransactionController::class, 'cancelOrder'])->name('public.pengiriman.cancel');
});

use App\Http\Controllers\Admin\OngkirController;

// Route tanpa auth
Route::get('/admin/ongkir', [OngkirController::class, 'index'])->name('admin.ongkir.index');
Route::post('/admin/ongkir', [OngkirController::class, 'update'])->name('admin.ongkir.update');


use App\Http\Controllers\Admin\ShipmentController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/{transaction}/edit', [ShipmentController::class, 'edit'])->name('shipments.edit');
    Route::put('/shipments/{transaction}', [ShipmentController::class, 'update'])->name('shipments.update');
    Route::patch('/shipments/{transaction}/payment-status', [ShipmentController::class, 'updatePaymentStatus'])->name('shipments.updatePaymentStatus');
    Route::post('/shipments/bulk-delete', [ShipmentController::class, 'bulkDelete'])->name('shipments.bulkDelete');
    Route::post('/checkout/verify/{id}', [ShipmentController::class, 'verifyPayment'])->name('checkout.verify');
   Route::get('/shipments/checkNew', [ShipmentController::class, 'checkNew'])->name('shipments.checkNew');


});



use App\Http\Controllers\PublicProfileController;

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [PublicProfileController::class, 'edit'])->name('public.profile.edit');
    Route::patch('/profile', [PublicProfileController::class, 'update'])->name('public.profile.update');
    Route::delete('/profile', [PublicProfileController::class, 'destroy'])->name('public.profile.destroy');
});

use App\Http\Controllers\Auth\GoogleController;

Route::get('/auth/google/redirect', [GoogleController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');


// route GET register untuk tampilan form
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// route POST register untuk proses registrasi
Route::post('/register', [RegisterController::class, 'register']);



use App\Http\Controllers\Auth\PasswordResetControllerLink;

Route::get('/forgot-password', [PasswordResetControllerLink::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [PasswordResetControllerLink::class, 'sendResetLinkEmail'])->name('password.email');


Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
    ->middleware('guest')
    ->name('password.reset');

     Route::put('/reset-password', [NewPasswordController::class, 'store'])
     ->middleware('guest')
     ->name('password.update');  

     Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
     ->name('password.confirm');
 
 Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);
 
 Route::post('password', [PasswordController::class, 'update'])
     ->middleware('auth')
     ->name('password.update');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');

    Route::middleware('guest')->group(function () {
        Route::get('register', [RegisteredUserController::class, 'create'])
            ->name('register');
    
        Route::get('login', [AuthenticatedSessionController::class, 'create'])
            ->name('login');
    
    
        Route::post('login', [AuthenticatedSessionController::class, 'store']);
    
        Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
            ->name('password.request');
    
        Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
            ->name('password.email');
    
    });
    
    Route::middleware('auth')->group(function () {
        Route::get('verify-email', EmailVerificationPromptController::class)
            ->name('verification.notice');
    
        Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
            ->middleware(['signed', 'throttle:6,1'])
            ->name('verification.verify');
    
        Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('verification.send');
    
        Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
            ->name('password.confirm');
    
        Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);
    
        Route::put('/password', [PasswordController::class, 'update'])->middleware('auth')->name('password.update');

    });
    


require __DIR__.'/auth.php';

