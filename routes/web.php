<?php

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
