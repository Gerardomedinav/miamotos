<?php

namespace App\Livewire;

use Illuminate\Support\Carbon;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;

class StoreHeader extends Component
{
    public string $pricingMode = 'minorista';

    #[Validate('nullable|string|max:80')]
    public string $quickSearch = '';

    public int $cartCount = 0;

    public function mount(): void
    {
        $this->pricingMode = session('pricing_mode', 'minorista');
        $this->cartCount = collect(session('cart', []))->sum('quantity');
    }

    public function togglePricingMode(string $mode): void
    {
        $this->pricingMode = in_array($mode, ['minorista', 'mayorista'], true) ? $mode : 'minorista';
        session(['pricing_mode' => $this->pricingMode]);

        $this->dispatch('pricing-mode-updated', mode: $this->pricingMode);
    }

    public function updatedQuickSearch(): void
    {
        $this->validateOnly('quickSearch');
        $this->dispatch('quick-search-updated', term: trim($this->quickSearch));
    }

    #[On('cart-updated')]
    public function refreshCartCount(int $count): void
    {
        $this->cartCount = max(0, $count);
    }

    public function getIsOpenNowProperty(): bool
    {
        $now = Carbon::now('America/Argentina/Buenos_Aires');
        $minutes = ($now->hour * 60) + $now->minute;

        return $minutes >= (7 * 60 + 30) && $minutes <= (21 * 60);
    }

    public function render()
    {
        return view('livewire.store-header');
    }
}
