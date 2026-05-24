<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\AntrianController;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['verified'])->name('dashboard');

    Route::get('/kategori', function () {
        $data = Kategori::all();
        return view('kategori.index', compact('data'));
    })->name('kategori');

    Route::get('/kategori/create', function () {
        return view('kategori.create');
    })->name('kategori.create');

    Route::post('/kategori', function (\Illuminate\Http\Request $request) {

        \App\Models\Kategori::create([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('kategori');
    })->name('kategori.store');

    Route::get('/kategori/{id}/edit', function ($id) {
        $kategori = Kategori::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    })->name('kategori.edit');

    Route::put('/kategori/{id}', function (\Illuminate\Http\Request $request, $id) {
        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori
        ]);

        return redirect()->route('kategori');
    })->name('kategori.update');

    Route::delete('/kategori/{id}', function ($id) {
        Kategori::destroy($id);
        return redirect()->route('kategori');
    })->name('kategori.destroy');

    Route::get('/buku', function () {
        $data = Buku::with('kategori')->get();
        return view('buku.index', compact('data'));
    })->name('buku');

    Route::get('/buku/create', function () {
        $kategori = \App\Models\Kategori::all();
        return view('buku.create', compact('kategori'));
    })->name('buku.create');

    Route::post('/buku', function (\Illuminate\Http\Request $request) {

        \App\Models\Buku::create([
            'kode' => $request->kode,
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'kategori_id' => $request->kategori_id
        ]);

        return redirect()->route('buku');
    })->name('buku.store');

    Route::get('/buku/{id}/edit', function ($id) {
        $buku = Buku::findOrFail($id);
        $kategori = Kategori::all();
        return view('buku.edit', compact('buku', 'kategori'));
    })->name('buku.edit');

    Route::put('/buku/{id}', function (\Illuminate\Http\Request $request, $id) {

        $buku = Buku::findOrFail($id);

        $buku->update([
            'kode' => $request->kode,
            'judul' => $request->judul,
            'pengarang' => $request->pengarang,
            'kategori_id' => $request->kategori_id
        ]);

        return redirect()->route('buku');
    })->name('buku.update');

    Route::delete('/buku/{id}', function ($id) {
        Buku::destroy($id);
        return redirect()->route('buku');
    })->name('buku.destroy');

    Route::get('/generate-sertifikat', [PdfController::class, 'sertifikat'])->name('pdf.sertifikat');
    Route::get('/generate-undangan', [PdfController::class, 'undangan'])->name('pdf.undangan');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/data', [BarangController::class, 'data'])->name('barang.data');
    Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang/store', [BarangController::class, 'store'])->name('barang.store');

    Route::get('/barang/edit/{id}', [BarangController::class, 'edit'])->name('barang.edit');
    Route::post('/barang/update/{id}', [BarangController::class, 'update'])->name('barang.update');

    Route::delete('/barang/delete/{id}', [BarangController::class, 'destroy'])->name('barang.delete');
    Route::post('/barang/cetak', [BarangController::class, 'cetak'])->name('barang.cetak');

    Route::get('/table/index', function () {
        return view('table.index');
    })->name('table.index');

    Route::get('/datatables/index', function () {
        return view('datatables.index');
    })->name('datatables.index');

    Route::get('/select-kota', function () {
        return view('select-kota');
    })->name('select-kota');

    Route::get('/wilayah-ajax', [WilayahController::class, 'ajaxPage'])->name('wilayah-ajax');

    Route::get('/wilayah-axios', [WilayahController::class, 'axiosPage'])->name('wilayah-axios');

    Route::get('/get-kota/{province_id}', [WilayahController::class, 'getKota']);
    Route::get('/get-kecamatan/{city_id}', [WilayahController::class, 'getKecamatan']);
    Route::get('/get-kelurahan/{district_id}', [WilayahController::class, 'getKelurahan']);

    Route::get(
        '/transaksi/ajax',
        [TransaksiController::class, 'ajaxPage']
    )->name('transaksi-ajax');

    Route::get(
        '/transaksi/axios',
        [TransaksiController::class, 'axiosPage']
    )->name('transaksi-axios');

    Route::get(
        '/get-barang/{kode}',
        [TransaksiController::class, 'getBarang']
    );

    Route::post(
        '/simpan-transaksi',
        [TransaksiController::class, 'simpan']
    );

    Route::get('/', [CustomerController::class, 'vendors']);
    Route::get('/vendors/{id}/menus', [CustomerController::class, 'menus']);

    Route::resource('vendors', VendorController::class);

    Route::get('/vendors/{vendor}/menus', [MenuController::class, 'index'])->name('menus.index');
    Route::get('/vendors/{vendor}/menus/create', [MenuController::class, 'create'])->name('menus.create');
    Route::post('/vendors/{vendor}/menus', [MenuController::class, 'store'])->name('menus.store');
    Route::get('/vendors/{vendor}/menus/{menu}/edit', [MenuController::class, 'edit'])->name('menus.edit');
    Route::put('/vendors/{vendor}/menus/{menu}', [MenuController::class, 'update'])->name('menus.update');
    Route::delete('/vendors/{vendor}/menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/vendor', [OrderController::class, 'selectVendor'])->name('orders.selectVendor');
    Route::get('/orders/create/{vendor}', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}/pay', [OrderController::class, 'pay'])->name('orders.pay');
    Route::get('/orders/success/{id}', [OrderController::class, 'success'])
        ->name('orders.success');

    Route::get('/scan-menu', function () {
        return view('orders.scan_menu');
    })->name('orders.scanMenu');

    Route::get('/scan-barcode', function () {
        return view('barcode.scan');
    })->name('barcode.scan');

    Route::get('/barang/get/{id}', function ($id) {

        $barang = DB::table('barang')
            ->where('id_barang', $id)
            ->first();

        if (!$barang) {
            return response()->json(null);
        }

        return response()->json($barang);
    });

    Route::get('/order/qrcode/{id}', function ($id) {

        $order = DB::table('orders')->where('id', $id)->first();

        return view('orders.qrcode', compact('order'));
    })->name('orders.qrcode');

    Route::get('/scan-order', function () {
        return view('orders.scan');
    })->name('scan.order');

    Route::get('/orders/get/{id}', function ($id) {

        $order = \App\Models\Order::find($id);

        return response()->json($order);
    });

    Route::get('/kunjungan-toko', [TokoController::class, 'kunjungan'])->name('kunjungan-toko');

    Route::get('/get-toko/{barcode}', [TokoController::class, 'getToko'])->name('get-toko');

    Route::get('/toko', [TokoController::class, 'index'])->name('toko.index');

    Route::get('/toko/create', [TokoController::class, 'create'])->name('toko.create');

    Route::post('/toko/store', [TokoController::class, 'store'])->name('toko.store');
});

require __DIR__ . '/auth.php';

Route::get('/scanner', function () {
    return view('nfc-scanner');
});

Route::get('/', fn() => redirect()->route('antrian.guest'));

Route::get('/guest',         [AntrianController::class, 'guest'])->name('antrian.guest');
Route::get('/tiket/{antrian}', [AntrianController::class, 'tiket'])->name('antrian.tiket');
Route::get('/admin',         [AntrianController::class, 'admin'])->name('antrian.admin');
Route::get('/papan',         [AntrianController::class, 'papan'])->name('antrian.papan');

Route::get('/sse/antrian',   [AntrianController::class, 'stream'])->name('antrian.stream');

Route::post('/antrian/daftar',                      [AntrianController::class, 'daftar'])->name('antrian.daftar');
Route::post('/antrian/panggil',                     [AntrianController::class, 'panggil'])->name('antrian.panggil');
Route::post('/antrian/{antrian}/panggil-terlambat', [AntrianController::class, 'panggilTerlambat'])->name('antrian.panggilTerlambat');
Route::post('/antrian/{antrian}/terlambat',         [AntrianController::class, 'tandaiTerlambat'])->name('antrian.terlambat');
Route::post('/antrian/{antrian}/selesai',           [AntrianController::class, 'selesai'])->name('antrian.selesai');
Route::post('/antrian/reset',                       [AntrianController::class, 'reset'])->name('antrian.reset');


Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
})->name('google.login');

Route::get('/auth/google/callback', function () {
    $googleUser = Socialite::driver('google')->user();

    // cek apakah user sudah ada
    $user = User::where('id_google', $googleUser->id)->first();

    if (!$user) {
        // jika user belum ada, buat user baru
        $user = User::create([
            'name' => $googleUser->name,
            'email' => $googleUser->email,
            'id_google' => $googleUser->id,
            'password' => bcrypt(Str::random(16)), // random password karena login pakai Google
        ]);
    }

    // Generate OTP 6 digit
    $otp = rand(100000, 999999);
    $user->otp = $otp;
    $user->save();

    // Kirim OTP ke email
    Mail::raw("Kode OTP anda: $otp", function ($message) use ($user) {
        $message->to($user->email)
            ->subject("Kode OTP Login");
    });

    // simpan user id di session sementara
    session(['otp_user_id' => $user->id]);

    return redirect('/verify-otp');
});

Route::get('/verify-otp', function () {
    return view('auth.verify-otp');
});

Route::post('/verify-otp', function (Illuminate\Http\Request $request) {
    // dd($request->all());
    $request->validate([
        'otp' => 'required|digits:6',
    ]);

    $user = User::find(session('otp_user_id'));

    if ($user && $user->otp === $request->otp) {
        // OTP valid, login user
        Auth::login($user);
        $user->otp = null; // hapus OTP setelah berhasil
        $user->save();
        session()->forget('otp_user_id');

        return redirect('/dashboard');
    }

    return back()->withErrors(['otp' => 'Kode OTP salah']);
});
