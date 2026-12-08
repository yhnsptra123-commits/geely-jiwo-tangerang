<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Models\Product;
use App\Models\Article;
use App\Models\Gallery;
use App\Models\CompanyProfile;

/*
|--------------------------------------------------------------------------
| Frontend Public Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', function () {
    $profile = CompanyProfile::first();
    $articles = Article::latest()->take(3)->get();
    $galleries = Gallery::latest()->take(6)->get();

    return view('home', compact('profile', 'articles', 'galleries'));
})->name('home');

// About
Route::get('/about', function () {
    $profile = CompanyProfile::first();

    return view('about', compact('profile'));
})->name('about');

// Lineup
Route::get('/lineup', function () {
    $cars = Product::all();

    // Data contoh, dipakai hanya kalau tabel products masih kosong
    if ($cars->isEmpty()) {
        $img = fn ($id) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w=600&q=80";

        $cars = collect([
            ['Geely Galaxy E8', 'Electric Sedan', 'Otomatik (EV)', 485000000, 620, 'Sedan listrik mewah dengan aerodinamis tinggi dan teknologi AI kelas dunia.', '1552519507-da3b142c6e3d'],
            ['Geely Boyue L', 'SUV Premium', 'Automatic (DCT)', 395000000, 800, 'SUV gagah dengan desain futuristik dan fitur keselamatan canggih.', '1533473359331-0135ef1b58bf'],
            ['Geely Geometry C', 'Electric Crossover', 'Otomatik (EV)', 420000000, 550, 'Crossover listrik lincah untuk mobilitas perkotaan.', '1542282088-72c9c27ed0cd'],
            ['Geely Monjaro', 'Flagship SUV', '8-Speed Automatic', 525000000, 950, 'SUV Luxury kelas atas dengan sistem penggerak 4WD.', '1503376780353-7e6692767b70'],
            ['Geely Coolray (Binyue)', 'Compact SUV', '7-Speed DCT', 310000000, 700, 'SUV compact bergaya sporty dengan mesin turbo.', '1617814076367-b759c7d7e738'],
            ['Geely Galaxy L7', 'Plug-in Hybrid SUV', 'DHT (PHEV)', 440000000, 1370, 'SUV Hybrid hemat energi.', '1580273916550-e323be2ae537'],
            ['Geely Emgrand', 'Sedan Kompak', 'CVT / Manual', 260000000, 750, 'Sedan elegan dengan efisiensi bahan bakar optimal.', '1618843479313-40f8afb4b4d8'],
            ['Geely Geometry E', 'Compact EV', 'Otomatik (EV)', 280000000, 401, 'City car listrik ringkas dan stylish.', '1549399542-7e3f8b79c341'],
            ['Geely Okavango (Haoyue)', '7-Seater Family SUV', '7-Speed DCT', 415000000, 850, 'SUV keluarga 7-seater dengan kabin luas.', '1519641471654-76ce0107ad1b'],
            ['Geely Radar RD6', 'Electric Pickup Truck', 'Otomatik (EV)', 510000000, 500, 'Truk pikap listrik tangguh.', '1533106497176-45ae19e68ba2'],
        ])->map(fn ($c, $i) => (object) [
            'id' => $i + 1,
            'name' => $c[0],
            'model_type' => $c[1],
            'transmission' => $c[2],
            'price' => $c[3],
            'battery_range' => $c[4],
            'description' => $c[5],
            'image' => $img($c[6]),
        ])->all();
    }

    return view('lineup', compact('cars'));
})->name('lineup');

// Contact
Route::get('/contact', function () {
    $profile = CompanyProfile::first();

    return view('contact', compact('profile'));
})->name('contact');

// Test Drive (sementara, sampai TestDriveController dibuat)
Route::get('/test-drive/{car}', function () {
    return redirect()->route('contact');
})->name('test-drive.create');

Route::post('/test-drive', function () {
    abort(503, 'Form test drive belum tersedia. Silakan hubungi kami lewat halaman kontak.');
})->name('test-drive.store');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Backend Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Export PDF ditaruh sebelum resource supaya tidak bentrok dengan products/{product}
    Route::get('/products-pdf', [ProductController::class, 'exportPdf'])->name('products.pdf');

    Route::resource('products', ProductController::class);   // Lineup mobil
    Route::resource('articles', ArticleController::class);   // Artikel/berita
    Route::resource('galleries', GalleryController::class);  // Galeri

    Route::get('/profile', [CompanyProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [CompanyProfileController::class, 'update'])->name('profile.update');
});
