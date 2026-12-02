<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminProductController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Product::class);

        $search = trim((string) $request->query('q', ''));
        $products = Product::with('category')
            ->search($search)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $categories = Category::active()->get();

        return view('admin.products.index', compact('products', 'categories', 'search'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);

        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'sku' => ['required', 'string', 'max:64', 'unique:products,sku'],
            'oem_code' => ['nullable', 'string', 'max:80'],
            'name' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'quality' => ['required', 'in:original,alternativo'],
            'retail_price' => ['required', 'numeric', 'min:0'],
            'wholesale_price' => ['required', 'numeric', 'min:0'],
            'wholesale_min_qty' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $stored = $request->file('image')->store('products', 'public');
            $imagePath = 'storage/'.$stored;
        }

        Product::create([
            'category_id' => $validated['category_id'],
            'sku' => strtoupper(trim($validated['sku'])),
            'oem_code' => $validated['oem_code'] ?? null,
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']).'-'.Str::lower(Str::random(4)),
            'description' => $validated['description'] ?? null,
            'quality' => $validated['quality'],
            'retail_price' => $validated['retail_price'],
            'wholesale_price' => $validated['wholesale_price'],
            'wholesale_min_qty' => $validated['wholesale_min_qty'],
            'stock' => $validated['stock'],
            'image_path' => $imagePath,
            'is_active' => true,
        ]);

        Cache::forget('seo:sitemap');

        return back()->with('status', 'Repuesto creado correctamente.');
    }

    public function quickUpdate(Request $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $validated = $request->validate([
            'retail_price' => ['required', 'numeric', 'min:0'],
            'wholesale_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $product->update([
            'retail_price' => $validated['retail_price'],
            'wholesale_price' => $validated['wholesale_price'],
            'stock' => $validated['stock'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('status', "Stock y precios actualizados para {$product->sku}.");
    }

    public function importCsv(Request $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);

        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        if (! $handle) {
            return back()->withErrors(['csv_file' => 'No se pudo leer el archivo CSV.']);
        }

        $header = fgetcsv($handle);
        if (! $header || count($header) < 6) {
            fclose($handle);

            return back()->withErrors(['csv_file' => 'Formato CSV inválido. Columnas esperadas: sku,name,category_slug,retail_price,wholesale_price,stock']);
        }

        $header = array_map(fn ($col) => strtolower(trim((string) $col)), $header);
        $categories = Category::pluck('id', 'slug');
        $fallbackCatId = $categories->first();
        $imported = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 6) {
                continue;
            }
            $data = array_combine($header, array_pad($row, count($header), null));
            $sku = strtoupper(trim((string) ($data['sku'] ?? '')));
            $name = trim((string) ($data['name'] ?? ''));

            if ($sku === '' || $name === '') {
                continue;
            }

            $catSlug = trim((string) ($data['category_slug'] ?? ''));
            $categoryId = $categories[$catSlug] ?? $fallbackCatId;
            if (! $categoryId) {
                continue;
            }

            Product::updateOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $categoryId,
                    'name' => $name,
                    'slug' => Str::slug($name).'-'.Str::lower(Str::substr(md5($sku), 0, 4)),
                    'retail_price' => max(0, (float) ($data['retail_price'] ?? 0)),
                    'wholesale_price' => max(0, (float) ($data['wholesale_price'] ?? 0)),
                    'stock' => max(0, (int) ($data['stock'] ?? 0)),
                    'quality' => in_array($data['quality'] ?? '', ['original', 'alternativo'], true) ? $data['quality'] : 'alternativo',
                    'is_active' => true,
                ]
            );
            $imported++;
        }

        fclose($handle);
        Cache::forget('seo:sitemap');

        return back()->with('status', "Importación CSV completada: {$imported} repuestos procesados.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);
        $product->delete();
        Cache::forget('seo:sitemap');

        return back()->with('status', 'Repuesto eliminado.');
    }
}
