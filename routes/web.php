
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TestDriveController;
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

    if (Product::count() > 0) {
        $cars = Product::all();
    } else {
        $cars = [
            (object)[
                'id' => 1,
                'name' => 'Geely Galaxy E8',
                'model_type' => 'Electric Sedan',
                'transmission' => 'Otomatik (EV)',
                'price' => 485000000,
                'battery_range' => 620,
                'description' => 'Sedan listrik mewah dengan aerodinamis tinggi dan teknologi AI kelas dunia.',
                'image' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=600&q=80'
            ],
            (object)[
                'id' => 2,
                'name' => 'Geely Boyue L',
                'model_type' => 'SUV Premium',
                'transmission' => 'Automatic (DCT)',
                'price' => 395000000,
                'battery_range' => 800,
                'description' => 'SUV gagah dengan desain futuristik dan fitur keselamatan canggih.',
                'image' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=600&q=80'
            ],
            (object)[
                'id' => 3,
                'name' => 'Geely Geometry C',
                'model_type' => 'Electric Crossover',
                'transmission' => 'Otomatik (EV)',
                'price' => 420000000,
                'battery_range' => 550,
                'description' => 'Crossover listrik lincah untuk mobilitas perkotaan.',
                'image' => 'https://images.unsplash.com/photo-1542282088-72c9c27ed0cd?auto=format&fit=crop&w=600&q=80'
            ],
            (object)[
                'id' => 4,
                'name' => 'Geely Monjaro',
                'model_type' => 'Flagship SUV',
                'transmission' => '8-Speed Automatic',
                'price' => 525000000,
                'battery_range' => 950,
                'description' => 'SUV Luxury kelas atas dengan sistem penggerak 4WD.',
                'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=600&q=80'
            ],
            (object)[
                'id' => 5,
                'name' => 'Geely Coolray (Binyue)',
                'model_type' => 'Compact SUV',
                'transmission' => '7-Speed DCT',
                'price' => 310000000,
                'battery_range' => 700,
                'description' => 'SUV compact bergaya sporty dengan mesin turbo.',
                'image' => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=600&q=80'
            ],
            (object)[
                'id' => 6,
                'name' => 'Geely Galaxy L7',
                'model_type' => 'Plug-in Hybrid SUV',
                'transmission' => 'DHT (PHEV)',
                'price' => 440000000,
                'battery_range' => 1370,
                'description' => 'SUV Hybrid hemat energi.',
                'image' => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?auto=format&fit=crop&w=600&q=80'
            ],
            (object)[
                'id' => 7,
                'name' => 'Geely Emgrand',
                'model_type' => 'Sedan Kompak',
                'transmission' => 'CVT / Manual',
                'price' => 260000000,
                'battery_range' => 750,
                'description' => 'Sedan elegan dengan efisiensi bahan bakar optimal.',
                'image' => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?auto=format&fit=crop&w=600&q=80'
            ],
            (object)[
                'id' => 8,
                'name' => 'Geely Geometry E',
                'model_type' => 'Compact EV',
                'transmission' => 'Otomatik (EV)',
                'price' => 280000000,
                'battery_range' => 401,
                'description' => 'City car listrik ringkas dan stylish.',
                'image' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=600&q=80'
            ],
            (object)[
                'id' => 9,
                'name' => 'Geely Okavango (Haoyue)',
                'model_type' => '7-Seater Family SUV',
                'transmission' => '7-Speed DCT',
                'price' => 415000000,
                'battery_range' => 850,
                'description' => 'SUV keluarga 7-seater dengan kabin luas.',
                'image' => 'https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?auto=format&fit=crop&w=600&q=80'
            ],
            (object)[
                'id' => 10,
                'name' => 'Geely Radar RD6',
                'model_type' => 'Electric Pickup Truck',
                'transmission' => 'Otomatik (EV)',
                'price' => 510000000,
                'battery_range' => 500,
                'description' => 'Truk pikap listrik tangguh.',
                'image' => 'https://images.unsplash.com/photo-1533106497176-45ae19e68ba2?auto=format&fit=crop&w=600&q=80'
            ]
        ];
    }

    return view('lineup', compact('cars'));

})->name('lineup');

// Contact
Route::get('/contact', function () {
    $profile = CompanyProfile::first();

    return view('contact', compact('profile'));
})->name('contact');

// Test Drive
Route::get('/test-drive/{car}', [TestDriveController::class, 'create'])->name('test-drive.create');
Route::post('/test-drive', [TestDriveController::class, 'store'])->name('test-drive.store');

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

    Route::resource('products', ProductController::class);
    Route::resource('articles', ArticleController::class);
    Route::resource('galleries', GalleryController::class);

    Route::get('/profile', [CompanyProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [CompanyProfileController::class, 'update'])->name('profile.update');

    Route::get('/products-pdf', [ProductController::class, 'exportPdf'])->name('products.pdf');

});

/*
|--------------------------------------------------------------------------
| SEMENTARA: PERBAIKI PATH GAMBAR GALERI
|--------------------------------------------------------------------------
| Hapus route ini setelah berhasil dijalankan.
*/

Route::get('/fix-gallery-images', function () {

    $files = [
        'uploads/galleries/geely1.jpg',
        'uploads/galleries/geely2.jpg',
        'uploads/galleries/geely3.jpg',
    ];

    $galleries = Gallery::orderBy('id')->get()->values();

    foreach ($galleries as $index => $gallery) {

        if (!isset($files[$index])) {
            continue;
        }

        $imagePath = public_path($files[$index]);

        if (!file_exists($imagePath)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gambar tidak ditemukan: ' . $files[$index]
            ], 404);
        }

        $gallery->update([
            'image' => $files[$index]
        ]);
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Path gambar berhasil diperbaiki',
        'data' => Gallery::select('id', 'title', 'image')->get()
    ]);

});
