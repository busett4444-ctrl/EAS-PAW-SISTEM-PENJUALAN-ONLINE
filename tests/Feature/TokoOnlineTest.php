<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TokoOnlineTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_pages_and_reports_load_successfully(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertStatus(200);
        $this->get('/categories')->assertStatus(200);
        $this->get('/products')->assertStatus(200);
        $this->get('/customers')->assertStatus(200);
        $this->get('/orders')->assertStatus(200);
        $this->get('/reports')->assertStatus(200)
            ->assertSee('INNER JOIN')
            ->assertSee('LEFT JOIN')
            ->assertSee('RIGHT JOIN');
    }

    public function test_product_search_and_pagination_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/products?search=Keyboard')
            ->assertStatus(200)
            ->assertSee('Keyboard Mekanikal Wireless 75%');
    }

    public function test_product_image_upload_replace_and_delete(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        $category = Category::first();

        $response = $this->post('/products', [
            'category_id' => $category->id,
            'sku' => 'TST-001',
            'name' => 'Produk Uji Gambar',
            'description' => 'Deskripsi uji',
            'price' => 150000,
            'stock' => 10,
            'image' => UploadedFile::fake()->image('produk1.jpg'),
            'is_active' => 1,
        ]);

        $response->assertRedirect('/products');
        $product = Product::where('sku', 'TST-001')->firstOrFail();
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);
        $oldImage = $product->image;

        // Replace image
        $this->put("/products/{$product->id}", [
            'category_id' => $category->id,
            'sku' => 'TST-001',
            'name' => 'Produk Uji Gambar Updated',
            'price' => 160000,
            'stock' => 12,
            'image' => UploadedFile::fake()->image('produk2.png'),
            'is_active' => 1,
        ])->assertRedirect('/products');

        $product->refresh();
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($product->image);
        $newImage = $product->image;

        // Delete image only
        $this->delete("/products/{$product->id}/image")->assertRedirect();
        $product->refresh();
        $this->assertNull($product->image);
        Storage::disk('public')->assertMissing($newImage);
    }

    public function test_form_validation_rejects_invalid_product(): void
    {
        $this->post('/products', [
            'sku' => '',
            'name' => '',
            'price' => -100,
        ])->assertSessionHasErrors(['category_id', 'sku', 'name', 'price', 'stock']);
    }

    public function test_restful_api_crud_endpoints(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Categories API
        $this->getJson('/api/categories')->assertStatus(200)->assertJsonPath('success', true);

        $catRes = $this->postJson('/api/categories', [
            'name' => 'API Test Category',
            'description' => 'Created via API test',
        ])->assertStatus(201)->assertJsonPath('success', true);

        $catId = $catRes->json('data.id');

        $this->putJson("/api/categories/{$catId}", [
            'name' => 'API Test Category Updated',
        ])->assertStatus(200);

        // Products API
        $prodRes = $this->postJson('/api/products', [
            'category_id' => $catId,
            'sku' => 'API-900',
            'name' => 'Produk API',
            'price' => 250000,
            'stock' => 5,
        ])->assertStatus(201);

        $prodId = $prodRes->json('data.id');

        $this->getJson("/api/products/{$prodId}")->assertStatus(200)->assertJsonPath('data.sku', 'API-900');

        // Orders API
        $customer = Customer::first();
        $orderRes = $this->postJson('/api/orders', [
            'customer_id' => $customer->id,
            'order_date' => '2026-12-17',
            'status' => 'pending',
            'items' => [
                ['product_id' => $prodId, 'quantity' => 2],
            ],
        ])->assertStatus(201)->assertJsonPath('data.total_amount', 500000);

        $orderId = $orderRes->json('data.id');
        $this->deleteJson("/api/orders/{$orderId}")->assertStatus(200);
        $this->deleteJson("/api/products/{$prodId}")->assertStatus(200);
        $this->deleteJson("/api/categories/{$catId}")->assertStatus(200);

        $this->assertDatabaseMissing('orders', ['id' => $orderId]);
    }
}
