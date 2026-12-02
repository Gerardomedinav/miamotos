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
            ->assertSee('AutoPartsStore', false)
            ->assertSee('og:title', false)
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_seo_product_page_and_sitemap_work(): void
    {
        $product = Product::firstOrFail();

        $this->get(route('products.show', $product->slug))
            ->assertStatus(200)
            ->assertSee($product->name)
            ->assertSee('"@type":"Product"', false);

        $this->get('/sitemap.xml')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('products.show', $product->slug), false);
    }

    public function test_pricing_mode_switch_and_catalog_filtering(): void
    {
        Livewire::test(StoreHeader::class)
            ->call('togglePricingMode', 'mayorista')
            ->assertDispatched('pricing-mode-updated', mode: 'mayorista');

        Livewire::test(CatalogExplorer::class)
            ->set('search', 'Wave')
            ->assertSee('Kit Cilindro Completo Honda Wave 110S');

        Livewire::test(CatalogExplorer::class)
            ->dispatch('quick-brand', brandSlug: 'yamaha')
            ->assertSee('Cubierta Pirelli Super City 90/90-18 Tubeless');

        Livewire::test(CatalogExplorer::class)
            ->dispatch('quick-cc', cc: 200)
            ->assertSee('Kit Embrague Completo Bajaj Rouser NS200');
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
