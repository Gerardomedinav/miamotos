<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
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
            $motoTokens = array_filter(preg_split('/\s+/', Str::ascii(Str::lower($moto))) ?: []);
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

        $candidates = $query->orderByDesc('is_featured')->limit(250)->get();

        $scored = $q !== ''
            ? $this->rankCandidates($candidates, $q, $limit)
            : $candidates->take($limit)->values();

        if ($scored->isNotEmpty()) {
            Product::whereIn('id', $scored->pluck('id'))->increment('search_hits');
        }

        $outOfStock = $scored->isEmpty() || $scored->every(fn (Product $p): bool => $p->stock < 1);
        $rawPhone = trim((string) $request->header('X-Customer-Phone', ''));

        AgentQueryLog::create([
            'query' => mb_substr($q !== '' ? $q : ($moto !== '' ? $moto : '[all]'), 0, 160),
            'moto' => $moto !== '' ? mb_substr($moto, 0, 120) : null,
            'results_count' => $scored->count(),
            'out_of_stock_hit' => $outOfStock,
            'source' => 'api_search',
            'customer_phone' => $rawPhone !== '' ? mb_substr($rawPhone, 0, 40) : null,
        ]);

        return response()->json([
            'query' => $q,
            'moto' => $moto,
            'count' => $scored->count(),
            'data' => ProductResource::collection($scored)->resolve($request),
        ]);
    }

    public function show(Request $request, string $sku): JsonResponse
    {
        $product = Product::active()
            ->with(['category', 'bikeModels.brand'])
            ->where('sku', strtoupper(trim($sku)))
            ->first();

        if (! $product) {
            return response()->json(['message' => 'Producto no encontrado.'], 404);
        }

        return response()->json([
            'data' => (new ProductResource($product))->resolve($request),
        ]);
    }

    private function rankCandidates($candidates, string $q, int $limit)
    {
        $normQ = Str::ascii(Str::lower($q));
        $tokens = array_values(array_filter(preg_split('/\s+/', $normQ) ?: []));

        return $candidates->map(function (Product $product) use ($normQ, $tokens): array {
            $titleHaystack = Str::ascii(Str::lower($product->name.' '.$product->sku.' '.$product->oem_code));
            $haystack = Str::ascii(Str::lower(
                $titleHaystack.' '.$product->description.' '.
                $product->bikeModels->map(fn ($m): string => $m->brand->name.' '.$m->name.' '.$m->displacement_cc)->implode(' ')
            ));

            $score = 0;
            if (str_contains($titleHaystack, $normQ)) {
                $score += 150;
            } elseif (str_contains($haystack, $normQ)) {
                $score += 100;
            }

            $words = array_values(array_unique(preg_split('/[\s\-_\/]+/', $haystack) ?: []));
            foreach ($tokens as $token) {
                if (str_contains($haystack, $token)) {
                    $score += 30;

                    continue;
                }
                foreach ($words as $word) {
                    if (strlen($token) >= 3 && strlen($word) >= 3 && levenshtein($token, $word) <= 2) {
                        $score += 15;
                        break;
                    }
                }
            }

            return ['product' => $product, 'score' => $score];
        })
            ->filter(fn (array $row): bool => $row['score'] > 0)
            ->sortByDesc('score')
            ->take($limit)
            ->pluck('product')
            ->values();
    }
}
