<?php

namespace Tests\Feature;

use App\Livewire\CartDrawer;
use App\Livewire\CatalogExplorer;
use App\Livewire\StoreHeader;
use App\Models\Product;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MiaMotorepuestosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
    }

    public function test_homepage_renders_with_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Mia')
            ->assertSee('Motorepuestos')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_pricing_mode_switch_and_catalog_filtering(): void
    {
        Livewire::test(StoreHeader::class)
            ->call('togglePricingMode', 'mayorista')
            ->assertDispatched('pricing-mode-updated', mode: 'mayorista');

        Livewire::test(CatalogExplorer::class)
            ->set('search', 'Wave')
            ->assertSee('Kit Cilindro Completo Honda Wave 110S');
    }

    public function test_cart_drawer_generates_whatsapp_order(): void
    {
        $product = Product::firstOrFail();

        Livewire::test(CartDrawer::class)
            ->call('addItem', $product->id)
            ->set('selectedLine', 'line2')
            ->call('checkoutWhatsApp')
            ->assertSet('whatsappUrl', fn (?string $url) => is_string($url) && str_contains($url, 'https://wa.me/5493705454022?text='));

        $this->assertDatabaseHas('orders', [
            'whatsapp_line' => '5493705454022',
            'status' => 'pending_whatsapp',
        ]);
    }
}
