<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function home(): View
    {
        $categories = Cache::remember(
            'catalog:categories',
            3600,
            fn (): array => Category::active()->get(['id', 'name', 'slug', 'icon', 'description'])->toArray()
        );

        return view('home', compact('categories'));
    }

    public function showProduct(Product $product): View
    {
        abort_unless($product->is_active, 404);
        $product->load(['category', 'bikeModels.brand']);

        return view('products.show', compact('product'));
    }

    public function sitemap(): Response
    {
        $xml = Cache::remember('seo:sitemap', 3600, function (): string {
            $products = Product::active()->orderByDesc('updated_at')->get(['slug', 'updated_at']);

            $urls = collect([
                [
                    'loc' => url('/'),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => 'daily',
                    'priority' => '1.0',
                ],
            ])->merge($products->map(fn (Product $p): array => [
                'loc' => route('products.show', $p->slug),
                'lastmod' => $p->updated_at?->toAtomString() ?? now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ]));

            return view('seo.sitemap', compact('urls'))->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
