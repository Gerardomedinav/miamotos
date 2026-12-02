<?php

use App\Http\Controllers\Admin\AdminAgentAuditController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Cache::remember(
        'catalog:categories',
        3600,
        fn () => Category::active()->get(['id', 'name', 'slug', 'icon', 'description'])->toArray()
    );

    return view('home', compact('categories'));
})->name('home');

Route::get('/repuestos/{product:slug}', function (Product $product) {
    abort_unless($product->is_active, 404);
    $product->load(['category', 'bikeModels.brand']);

    return view('products.show', compact('product'));
})->name('products.show');

Route::get('/sitemap.xml', function () {
    $xml = Cache::remember('seo:sitemap', 3600, function () {
        $products = Product::active()->orderByDesc('updated_at')->get(['slug', 'updated_at']);

        $urls = collect([
            [
                'loc' => url('/'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
        ])->merge($products->map(fn (Product $p) => [
            'loc' => route('products.show', $p->slug),
            'lastmod' => $p->updated_at?->toAtomString() ?? now()->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.8',
        ]));

        return view('seo.sitemap', compact('urls'))->render();
    });

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::patch('/products/{product}/quick', [AdminProductController::class, 'quickUpdate'])->name('products.quick');
        Route::post('/products/import', [AdminProductController::class, 'importCsv'])->name('products.import');
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{order}', [AdminOrderController::class, 'update'])->name('orders.update');
        Route::get('/orders/{order}/receipt', [AdminOrderController::class, 'receipt'])->name('orders.receipt');

        Route::get('/agent-audit', [AdminAgentAuditController::class, 'index'])->name('agent-audit');
    });
});
