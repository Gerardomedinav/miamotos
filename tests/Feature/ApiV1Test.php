<?php

namespace Tests\Feature;

use App\Models\AgentQueryLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiV1Test extends TestCase
{
    use RefreshDatabase;

    private string $apiKey = 'test-mia-secret-key-2026';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
        config(['services.mia_api.key' => $this->apiKey]);
        config(['services.ycloud.webhook_secret' => 'ycloud-secret-123']);
    }

    private function authHeaders(): array
    {
        return ['Authorization' => 'Bearer '.$this->apiKey];
    }

    public function test_api_requires_valid_bearer_token(): void
    {
        $this->getJson('/api/v1/products/search?q=Wave')->assertStatus(401);
        $this->withHeaders(['Authorization' => 'Bearer wrong'])
            ->getJson('/api/v1/products/search?q=Wave')
            ->assertStatus(401);
    }

    public function test_api_search_returns_matching_products_and_increments_hits(): void
    {
        $this->withHeaders($this->authHeaders())
            ->getJson('/api/v1/products/search?q=Wave')
            ->assertStatus(200)
            ->assertJsonPath('data.0.sku', 'MIA-MOT-001')
            ->assertJsonPath('data.0.in_stock', true);

        $this->assertGreaterThan(0, Product::where('sku', 'MIA-MOT-001')->value('search_hits'));
    }

    public function test_api_search_is_tolerant_to_typos(): void
    {
        $this->withHeaders($this->authHeaders())
            ->getJson('/api/v1/products/search?q=cilndro')
            ->assertStatus(200)
            ->assertJsonPath('data.0.sku', 'MIA-MOT-001');
    }

    public function test_api_search_filters_by_moto(): void
    {
        $this->withHeaders($this->authHeaders())
            ->getJson('/api/v1/products/search?moto=Bajaj+Rouser')
            ->assertStatus(200)
            ->assertJsonFragment(['sku' => 'MIA-MOT-008']);
    }

    public function test_api_search_logs_out_of_stock_queries_for_audit(): void
    {
        $this->withHeaders($this->authHeaders())
            ->getJson('/api/v1/products/search?q=InexistenteXYZ999&moto=Ducati')
            ->assertStatus(200)
            ->assertJsonPath('count', 0);

        $this->assertDatabaseHas('agent_query_logs', [
            'query' => 'InexistenteXYZ999',
            'moto' => 'Ducati',
            'results_count' => 0,
            'out_of_stock_hit' => true,
        ]);
    }

    public function test_api_show_product_by_sku_returns_compatibilities(): void
    {
        $this->withHeaders($this->authHeaders())
            ->getJson('/api/v1/products/MIA-TRA-002')
            ->assertStatus(200)
            ->assertJsonPath('data.sku', 'MIA-TRA-002')
            ->assertJsonStructure(['data' => ['sku', 'retail_price', 'wholesale_price', 'stock', 'compatibilities']]);
    }

    public function test_api_show_product_by_unknown_sku_returns_404(): void
    {
        $this->withHeaders($this->authHeaders())
            ->getJson('/api/v1/products/NO-EXISTE-999')
            ->assertStatus(404);
    }

    public function test_api_create_order_creates_unique_folio_and_decrements_stock(): void
    {
        $product = Product::where('sku', 'MIA-MOT-001')->firstOrFail();
        $initialStock = $product->stock;

        $response = $this->withHeaders($this->authHeaders())
            ->postJson('/api/v1/orders', [
                'idempotency_key' => 'wa-order-001',
                'pricing_mode' => 'minorista',
                'customer_name' => 'Cliente WhatsApp',
                'customer_phone' => '+5493704112233',
                'items' => [
                    ['sku' => 'MIA-MOT-001', 'quantity' => 2],
                ],
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('idempotent_replay', false);

        $this->assertSame($initialStock - 2, $product->fresh()->stock);
        $this->assertDatabaseHas('orders', ['idempotency_key' => 'wa-order-001']);
    }

    public function test_api_create_order_is_idempotent_on_duplicate_key(): void
    {
        $product = Product::where('sku', 'MIA-MOT-001')->firstOrFail();
        $initialStock = $product->stock;

        $payload = [
            'idempotency_key' => 'wa-order-idem-99',
            'pricing_mode' => 'mayorista',
            'items' => [['sku' => 'MIA-MOT-001', 'quantity' => 1]],
        ];

        $this->withHeaders($this->authHeaders())->postJson('/api/v1/orders', $payload)->assertStatus(201);
        $this->withHeaders($this->authHeaders())->postJson('/api/v1/orders', $payload)
            ->assertStatus(200)
            ->assertJsonPath('idempotent_replay', true);

        $this->assertSame(1, Order::where('idempotency_key', 'wa-order-idem-99')->count());
        $this->assertSame($initialStock - 1, $product->fresh()->stock);
    }

    public function test_api_create_order_rejects_insufficient_stock(): void
    {
        $product = Product::where('sku', 'MIA-MOT-001')->firstOrFail();

        $this->withHeaders($this->authHeaders())
            ->postJson('/api/v1/orders', [
                'idempotency_key' => 'wa-order-nostock',
                'pricing_mode' => 'minorista',
                'items' => [['sku' => 'MIA-MOT-001', 'quantity' => $product->stock + 100]],
            ])
            ->assertStatus(422);

        $this->assertSame(0, Order::where('idempotency_key', 'wa-order-nostock')->count());
    }

    public function test_api_quotes_returns_wholesale_pricing_and_iva(): void
    {
        $this->withHeaders($this->authHeaders())
            ->postJson('/api/v1/quotes', [
                'pricing_mode' => 'mayorista',
                'customer_name' => 'Taller Norte',
                'items' => [['sku' => 'MIA-MOT-001', 'quantity' => 3]],
            ])
            ->assertStatus(200)
            ->assertJsonPath('pricing_mode', 'mayorista')
            ->assertJsonStructure(['quote_number', 'subtotal', 'tax_amount', 'total', 'valid_until', 'items']);
    }

    public function test_ycloud_webhook_validates_secret_and_logs_inbound_message(): void
    {
        $payload = [
            'type' => 'whatsapp.inbound_message.received',
            'whatsappInboundMessage' => [
                'from' => '+5493704998877',
                'text' => ['body' => 'Tienen cadena para Wave 110?'],
            ],
        ];

        $this->postJson('/api/v1/webhooks/ycloud', $payload)->assertStatus(401);

        $this->withHeaders(['X-Webhook-Token' => 'ycloud-secret-123'])
            ->postJson('/api/v1/webhooks/ycloud', $payload)
            ->assertStatus(200)
            ->assertJsonPath('status', 'accepted');

        $this->assertDatabaseHas('agent_query_logs', [
            'source' => 'ycloud_webhook',
            'customer_phone' => '+5493704998877',
        ]);
    }

    public function test_admin_can_view_agent_audit_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        AgentQueryLog::create([
            'query' => 'Cacha trasera Wave',
            'moto' => 'Honda Wave',
            'results_count' => 0,
            'out_of_stock_hit' => true,
            'source' => 'api_search',
        ]);

        $this->actingAs($admin)
            ->get('/admin/agent-audit')
            ->assertStatus(200)
            ->assertSee('Cacha trasera Wave');
    }
}
