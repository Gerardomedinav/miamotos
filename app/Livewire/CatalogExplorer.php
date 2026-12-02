<?php

namespace App\Livewire;

use App\Actions\CalculatePriceAction;
use App\Models\BikeModel;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class CatalogExplorer extends Component
{
    use WithPagination;

    #[Locked]
    public string $pricingMode = 'minorista';

    #[Validate('nullable|string|max:80')]
    public string $search = '';

    #[Validate('nullable|integer|exists:categories,id')]
    public ?int $categoryId = null;

    #[Validate('nullable|integer|exists:brands,id')]
    public ?int $brandId = null;

    #[Validate('nullable|integer|exists:bike_models,id')]
    public ?int $bikeModelId = null;

    #[Validate('nullable|integer|min:50|max:2000')]
    public ?int $displacementCc = null;

    #[Validate('nullable|in:original,alternativo')]
    public string $quality = '';

    #[Validate('nullable|numeric|min:0|max:9999999')]
    public ?int $maxPrice = null;

    public bool $onlyInStock = false;

    public ?int $recentlyAddedId = null;

    public function mount(): void
    {
        $this->pricingMode = session('pricing_mode', 'minorista');
    }

    #[On('pricing-mode-updated')]
    public function syncPricingMode(string $mode): void
    {
        $this->pricingMode = in_array($mode, ['minorista', 'mayorista'], true) ? $mode : 'minorista';
    }

    #[On('quick-search-updated')]
    public function applyQuickSearch(string $term): void
    {
        $this->search = mb_substr(trim($term), 0, 80);
        $this->resetPage();
    }

    #[On('select-category')]
    public function selectCategory(int $categoryId): void
    {
        $this->categoryId = $this->categoryId === $categoryId ? null : $categoryId;
        $this->resetPage();
    }

    #[On('quick-brand')]
    public function selectQuickBrand(string $brandSlug): void
    {
        $brand = Brand::active()->where('slug', $brandSlug)->first();
        if ($brand) {
            $this->brandId = $brand->id;
            $this->bikeModelId = null;
            $this->resetPage();
        }
    }

    #[On('quick-cc')]
    public function selectQuickCc(int $cc): void
    {
        if ($cc >= 50 && $cc <= 2000) {
            $this->displacementCc = $this->displacementCc === $cc ? null : $cc;
            $this->resetPage();
        }
    }

    public function updatedBrandId(): void
    {
        $this->bikeModelId = null;
        $this->displacementCc = null;
        $this->resetPage();
    }

    public function updated($property): void
    {
        if (in_array($property, ['search', 'categoryId', 'bikeModelId', 'displacementCc', 'quality', 'maxPrice', 'onlyInStock'], true)) {
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'categoryId', 'brandId', 'bikeModelId', 'displacementCc', 'quality', 'maxPrice', 'onlyInStock']);
        $this->resetPage();
    }

    public function addToCart(int $productId): void
    {
        $key = 'add-to-cart:'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 60)) {
            return;
        }
        RateLimiter::hit($key, 60);

        $product = Product::active()->find($productId);
        if (! $product || $product->stock < 1) {
            return;
        }

        $this->recentlyAddedId = $product->id;
        $this->dispatch('add-to-cart', productId: $product->id);
    }

    public function render(CalculatePriceAction $priceAction)
    {
        $categories = Cache::remember(
            'catalog:categories',
            3600,
            fn () => Category::active()->get(['id', 'name', 'slug', 'icon', 'description'])->toArray()
        );
        $brands = Cache::remember(
            'catalog:brands',
            3600,
            fn () => Brand::active()->get(['id', 'name', 'slug'])->toArray()
        );

        $bikeModels = BikeModel::query()
            ->active()
            ->with('brand')
            ->when($this->brandId, fn ($q) => $q->where('brand_id', $this->brandId))
            ->get();

        $displacements = $bikeModels->pluck('displacement_cc')->unique()->sort()->values();

        $products = Product::query()
            ->active()
            ->with(['category', 'bikeModels.brand'])
            ->search($this->search)
            ->forBike($this->brandId, $this->bikeModelId, $this->displacementCc)
            ->when($this->categoryId, fn ($q) => $q->where('category_id', $this->categoryId))
            ->when($this->quality !== '', fn ($q) => $q->where('quality', $this->quality))
            ->when($this->onlyInStock, fn ($q) => $q->where('stock', '>', 0))
            ->when($this->maxPrice, function ($q) {
                $col = $this->pricingMode === 'mayorista' ? 'wholesale_price' : 'retail_price';
                $q->where($col, '<=', $this->maxPrice);
            })
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->paginate(9);

        return view('livewire.catalog-explorer', [
            'categories' => $categories,
            'brands' => $brands,
            'bikeModels' => $bikeModels,
            'displacements' => $displacements,
            'products' => $products,
            'priceAction' => $priceAction,
        ]);
    }
}
