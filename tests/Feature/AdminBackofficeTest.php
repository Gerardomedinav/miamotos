<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBackofficeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/products')->assertRedirect('/admin/login');
        $this->get('/admin/orders')->assertRedirect('/admin/login');
    }

    public function test_customer_cannot_access_admin_panel(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)->get('/admin')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/products')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/orders')->assertStatus(403);
    }

    public function test_admin_login_rate_limiting_blocks_brute_force(): void
    {
        User::factory()->create([
            'email' => 'admin@miamotos.test',
            'role' => 'admin',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', [
                'email' => 'admin@miamotos.test',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/admin/login', [
            'email' => 'admin@miamotos.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email', fn () => true);

        $errors = session('errors')->get('email');
        $this->assertStringContainsString('Demasiados intentos fallidos', $errors[0]);
    }

    public function test_admin_can_create_product_with_image_quick_update_and_import_csv(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::firstOrFail();

        $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $category->id,
            'sku' => 'MIA-TEST-900',
            'name' => 'Bujía Iridium Racing',
            'quality' => 'original',
            'retail_price' => 12500,
            'wholesale_price' => 9800,
            'wholesale_min_qty' => 4,
            'stock' => 30,
            'image' => UploadedFile::fake()->image('bujia.jpg', 400, 400),
        ])->assertRedirect();

        $product = Product::where('sku', 'MIA-TEST-900')->firstOrFail();
        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $product->image_path));

        $this->actingAs($admin)->patch("/admin/products/{$product->id}/quick", [
            'retail_price' => 13900,
            'wholesale_price' => 10500,
            'stock' => 18,
        ])->assertRedirect();

        $this->assertSame(18, $product->fresh()->stock);

        $csvContent = "sku,name,category_slug,retail_price,wholesale_price,stock,quality\nMIA-CSV-001,Filtro Aire Wave 110,motor,8500,6200,50,alternativo\n";
        $csvFile = UploadedFile::fake()->createWithContent('catalogo.csv', $csvContent);

        $this->actingAs($admin)->post('/admin/products/import', [
            'csv_file' => $csvFile,
        ])->assertRedirect();

        $this->assertDatabaseHas('products', ['sku' => 'MIA-CSV-001', 'stock' => 50]);
    }

    public function test_admin_can_manage_orders_and_receipt_hides_internal_notes(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = Order::create([
            'order_number' => 'MIA-261202-ABCD',
            'idempotency_key' => 'key-test-1',
            'customer_name' => 'Carlos Taller',
            'pricing_mode' => 'mayorista',
            'whatsapp_line' => '5493704825728',
            'subtotal' => 50000,
            'tax_rate' => 0.21,
            'tax_amount' => 10500,
            'total' => 60500,
            'status' => 'Nuevo',
        ]);

        $this->actingAs($admin)->patch("/admin/orders/{$order->id}", [
            'status' => 'En preparación',
            'internal_notes' => 'NOTA SECRETA SOLO ADMIN: descuento especial acordado',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'En preparación',
        ]);

        $this->actingAs($admin)->get("/admin/orders/{$order->id}/receipt")
            ->assertStatus(200)
            ->assertSee('MIA-261202-ABCD')
            ->assertSee('Carlos Taller')
            ->assertDontSee('NOTA SECRETA SOLO ADMIN');
    }
}
