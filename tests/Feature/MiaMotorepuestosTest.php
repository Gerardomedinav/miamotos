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

    public function test_idempotent_checkout_prevents_duplicate_orders_and_double_stock_deduction(): void
    {
        $product = Product::where('stock', '>=', 5)->firstOrFail();
        $initialStock = $product->stock;

        $component = Livewire::test(CartDrawer::class)
            ->call('addItem', $product->id)
            ->call('checkoutWhatsApp');

        $firstUrl = $component->get('whatsappUrl');
        $this->assertNotNull($firstUrl);
        $this->assertSame(1, \App\Models\Order::count());
        $this->assertSame($initialStock - 1, $product->fresh()->stock);

        // Second click with same idempotencyKey must NOT create another order or deduct stock again
        $component->call('checkoutWhatsApp');
        $this->assertSame($firstUrl, $component->get('whatsappUrl'));
        $this->assertSame(1, \App\Models\Order::count());
        $this->assertSame($initialStock - 1, $product->fresh()->stock);

        $order = \App\Models\Order::firstOrFail();
        $this->assertGreaterThan(0, (float) $order->tax_amount);
        $this->assertEqualsWithDelta((float) $order->subtotal + (float) $order->tax_amount, (float) $order->total, 0.01);
    }

    public function test_checkout_blocks_insufficient_stock(): void
    {
        $product = Product::firstOrFail();
        $product->update(['stock' => 1]);

        $component = Livewire::test(CartDrawer::class)
            ->call('addItem', $product->id);

        // Simulate concurrent stock depletion before checkout
        $product->update(['stock' => 0]);

        $component->call('checkoutWhatsApp')
            ->assertSet('whatsappUrl', null)
            ->assertSet('stockError', fn (?string $err) => is_string($err) && str_contains($err, 'Stock insuficiente'));

        $this->assertSame(0, \App\Models\Order::count());
        $this->assertSame(0, $product->fresh()->stock);
    }

    public function test_product_detail_shows_stock_badge_compatibility_table_and_double_cta(): void
    {
        $product = Product::with('bikeModels.brand')->firstOrFail();

        $this->get(route('products.show', $product->slug))
            ->assertStatus(200)
            ->assertSee('Tabla de Compatibilidades')
            ->assertSee('Agregar al carrito')
            ->assertSee('Pedir por WhatsApp ('.$product->sku.')');
    }
}
