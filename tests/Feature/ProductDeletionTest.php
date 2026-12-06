<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductDeletionTest extends TestCase
{
    use RefreshDatabase;

    private const IMAGE = 'products/foto-uji.jpg';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    private function product(array $overrides = []): Product
    {
        $category = Category::firstOrCreate(['name' => 'Disinfektan'], ['is_active' => true]);

        return Product::create(array_merge([
            'category_id' => $category->id,
            'sku' => 'SKU-' . uniqid(),
            'name' => 'Speaker Uji',
            'purchase_price' => 1000,
            'selling_price' => 2000,
            'stock' => 10,
            'minimum_stock' => 2,
            'is_active' => true,
            'image' => self::IMAGE,
        ], $overrides));
    }

    private function sell(User $user, Product $product, int $quantity = 1): void
    {
        $this->actingAs($user)->post(route('admin.sales.store'), [
            'product_id' => [$product->id],
            'quantity' => [$quantity],
            'paid_amount' => 100000,
            'payment_method' => 'cash',
        ])->assertSessionHasNoErrors();
    }

    public function test_connection_is_sqlite_in_memory(): void
    {
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', config('database.connections.' . config('database.default') . '.database'));
    }

    public function test_product_without_transactions_is_deleted_together_with_its_image(): void
    {
        $admin = $this->admin();
        $product = $this->product();
        Storage::disk('public')->put(self::IMAGE, 'isi-gambar');

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing(self::IMAGE);
    }

    public function test_product_used_in_a_sale_is_rejected_with_friendly_message(): void
    {
        $admin = $this->admin();
        $product = $this->product();
        Storage::disk('public')->put(self::IMAGE, 'isi-gambar');
        $this->sell($admin, $product, 2);

        $response = $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product));

        $response->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('error');
        $this->assertStringContainsString('tidak dapat dihapus', session('error'));
        $this->assertStringContainsString('transaksi penjualan', session('error'));
        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }

    public function test_rejection_message_is_displayed_on_the_product_list_page(): void
    {
        $admin = $this->admin();
        $product = $this->product();
        $this->sell($admin, $product);

        $this->actingAs($admin)
            ->followingRedirects()
            ->delete(route('admin.products.destroy', $product))
            ->assertOk()
            ->assertSee('tidak dapat dihapus karena sudah tercatat di transaksi penjualan');
    }

    public function test_image_stays_when_product_is_rejected_because_of_a_sale(): void
    {
        $admin = $this->admin();
        $product = $this->product();
        Storage::disk('public')->put(self::IMAGE, 'isi-gambar');
        $this->sell($admin, $product);

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product));

        Storage::disk('public')->assertExists(self::IMAGE);
    }

    public function test_image_stays_when_the_database_delete_itself_fails(): void
    {
        $admin = $this->admin();
        $product = $this->product();
        Storage::disk('public')->put(self::IMAGE, 'isi-gambar');

        // Mensimulasikan kegagalan database yang lolos dari pemeriksaan awal.
        Product::deleting(function () {
            throw new QueryException('sqlite', 'delete from products', [], new \Exception('simulasi kegagalan'));
        });

        $response = $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product));

        $response->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('products', ['id' => $product->id]);
        Storage::disk('public')->assertExists(self::IMAGE);
    }

    public function test_sales_and_sale_items_are_unchanged_when_deletion_is_rejected(): void
    {
        $admin = $this->admin();
        $product = $this->product();
        $this->sell($admin, $product, 3);

        $sales = Sale::query()->get()->toArray();
        $items = SaleItem::query()->get()->toArray();
        $stock = $product->fresh()->stock;

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product));

        $this->assertSame($sales, Sale::query()->get()->toArray());
        $this->assertSame($items, SaleItem::query()->get()->toArray());
        $this->assertSame(1, Sale::count());
        $this->assertSame(1, SaleItem::count());
        $this->assertSame($stock, $product->fresh()->stock);
    }

    public function test_product_used_in_a_purchase_is_rejected(): void
    {
        $admin = $this->admin();
        $product = $this->product();
        $supplier = Supplier::create(['name' => 'Supplier Uji', 'is_active' => true]);

        $this->actingAs($admin)->post(route('admin.purchases.store'), [
            'supplier_id' => $supplier->id,
            'purchase_date' => now()->toDateString(),
            'product_id' => [$product->id],
            'quantity' => [5],
            'unit_price' => [1500],
        ])->assertSessionHasNoErrors();
        $this->assertSame(1, Purchase::count());

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertSessionHas('error');

        $this->assertStringContainsString('transaksi pembelian', session('error'));
        $this->assertDatabaseHas('products', ['id' => $product->id]);
        $this->assertSame(1, Purchase::count());
    }

    public function test_product_with_stock_history_is_rejected(): void
    {
        $admin = $this->admin();
        $product = $this->product();

        StockMovement::create([
            'product_id' => $product->id,
            'user_id' => $admin->id,
            'type' => 'masuk',
            'quantity' => 1,
            'stock_before' => 10,
            'stock_after' => 11,
            'notes' => 'uji',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertSessionHas('error');

        $this->assertStringContainsString('riwayat stok', session('error'));
        $this->assertDatabaseHas('products', ['id' => $product->id]);
        $this->assertSame(1, StockMovement::count());
    }
}
