<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AgentQueryLog;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductApiController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'moto' => ['nullable', 'string', 'max:120'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $q = trim((string) ($validated['q'] ?? ''));
        $moto = trim((string) ($validated['moto'] ?? ''));
        $limit = (int) ($validated['limit'] ?? 5);

        $query = Product::active()->with(['category', 'bikeModels.brand']);

        if ($moto !== '') {
            $motoTokens = array_filter(preg_split('/\s+/', Str::ascii(Str::lower($moto))));
            $query->whereHas('bikeModels', function ($bm) use ($motoTokens) {
                $bm->where(function ($inner) use ($motoTokens) {
                    foreach ($motoTokens as $token) {
                        $like = '%'.$token.'%';
                        $inner->orWhere('bike_models.name', 'like', $like)
                            ->orWhere('bike_models.displacement_cc', 'like', $like)
                            ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', $like));
                    }
                });
            });
        }

        $candidates = $query->get();

        if ($q !== '') {
            $normQ = Str::ascii(Str::lower($q));
            $tokens = array_values(array_filter(preg_split('/\s+/', $normQ)));

            $scored = $candidates->map(function (Product $product) use ($normQ, $tokens) {
                $haystack = Str::ascii(Str::lower(
                    $product->name.' '.$product->sku.' '.$product->oem_code.' '.$product->description.' '.
                    $product->bikeModels->map(fn ($m) => $m->brand->name.' '.$m->name.' '.$m->displacement_cc)->implode(' ')
                ));

                $titleHaystack = Str::ascii(Str::lower($product->name.' '.$product->sku.' '.$product->oem_code));

                $score = 0;
                if (str_contains($titleHaystack, $normQ)) {
                    $score += 150;
                } elseif (str_contains($haystack, $normQ)) {
                    $score += 100;
                }

                $words = array_values(array_unique(preg_split('/[\s\-_\/]+/', $haystack)));
                foreach ($tokens as $token) {
                    if (str_contains($haystack, $token)) {
                        $score += 30;

                        continue;
                    }
                    // Typo tolerance via Levenshtein distance <= 2
                    foreach ($words as $word) {
                        if (strlen($token) >= 3 && strlen($word) >= 3 && levenshtein($token, $word) <= 2) {
                            $score += 15;
                            break;
                        }
                    }
                }

                return ['product' => $product, 'score' => $score];
            })
                ->filter(fn (array $row) => $row['score'] > 0)
                ->sortByDesc('score')
                ->take($limit)
                ->pluck('product')
                ->values();
        } else {
            $scored = $candidates->take($limit)->values();
        }

        if ($scored->isNotEmpty()) {
            Product::whereIn('id', $scored->pluck('id'))->increment('search_hits');
        }

        $outOfStock = $scored->isEmpty() || $scored->every(fn (Product $p) => $p->stock < 1);

        AgentQueryLog::create([
            'query' => $q !== '' ? $q : ($moto !== '' ? $moto : '[all]'),
            'moto' => $moto !== '' ? $moto : null,
            'results_count' => $scored->count(),
            'out_of_stock_hit' => $outOfStock,
            'source' => 'api_search',
            'customer_phone' => $request->header('X-Customer-Phone'),
        ]);

        return response()->json([
            'query' => $q,
            'moto' => $moto,
            'count' => $scored->count(),
            'data' => $scored->map(fn (Product $p) => $this->formatProduct($p))->all(),
        ]);
    }

    public function show(string $sku): JsonResponse
    {
        $product = Product::active()
            ->with(['category', 'bikeModels.brand'])
            ->whereRaw('UPPER(sku) = ?', [strtoupper(trim($sku))])
            ->first();

        if (! $product) {
            return response()->json(['message' => 'Producto no encontrado.'], 404);
        }

        return response()->json([
            'data' => $this->formatProduct($product),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatProduct(Product $product): array
    {
        return [
            'sku' => $product->sku,
            'oem_code' => $product->oem_code,
            'name' => $product->name,
            'category' => $product->category?->name,
            'quality' => $product->quality,
            'retail_price' => (float) $product->retail_price,
            'wholesale_price' => (float) $product->wholesale_price,
            'wholesale_min_qty' => $product->wholesale_min_qty,
            'stock' => $product->stock,
            'in_stock' => $product->stock > 0,
            'url' => route('products.show', $product->slug),
            'compatibilities' => $product->bikeModels->map(fn ($m) => [
                'brand' => $m->brand->name,
                'model' => $m->name,
                'displacement_cc' => $m->displacement_cc,
            ])->all(),
        ];
    }
}
