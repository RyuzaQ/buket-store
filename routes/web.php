use App\Models\Order;
<?php

use App\Models\Product;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/product', [FrontendController::class, 'products']);
Route::get('/', [FrontendController::class, 'home']);

#Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


#Admin Route

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
  Route::get('/dashboard', function () {
    return view('dashboard-admin', [
        'totalProduk' => \App\Models\Product::count(),
        'totalPesanan' => \App\Models\Order::count(),
        'totalPendapatan' => \App\Models\Order::where('status', 'completed')->sum('total_price'),
        'recentOrders' => \App\Models\Order::latest()->take(5)->get(),
    ]);
});
    
    Route::get('/orders', [OrderController::class, 'index']);

    Route::get('/', function () {
        return'Halaman Admin';
    
    });
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    
    Route::get('/dashboard', function () {
        return('Dashboard Admin');
    });
    
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
    Route::resource('categories', CategoryController::class);
    
});

# Customer Route
Route::get('/checkout/{id}', [OrderController::class, 'checkout']);

Route::post('/checkout', [OrderController::class, 'store']);



    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');




    
    Route::get('/cart', [CartController::class, 'index']);
    Route::get('/add-to-cart/{id}', [CartController::class, 'add']);
    Route::get('/remove-cart/{id}', [CartController::class, 'remove']);

    Route::get('/checkout-page', function () {
    return view('checkout-cart');
    });

    require __DIR__.'/auth.php';