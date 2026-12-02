<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Suppliers\SupplierResource;
use App\Models\Business;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class BusinessResourceScopeTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_resource_queries_only_return_records_from_the_users_business(): void
    {
        $business = Business::factory()->create();
        $otherBusiness = Business::factory()->create();

        $user = User::factory()->create([
            'business_id' => $business->getKey(),
        ]);

        $product = Product::query()->create([
            'business_id' => $business->getKey(),
            'name' => 'Owned product',
            'sku' => 'OWNED-001',
            'unit' => 'piece',
        ]);
        $otherProduct = Product::query()->create([
            'business_id' => $otherBusiness->getKey(),
            'name' => 'Other product',
            'sku' => 'OTHER-001',
            'unit' => 'piece',
        ]);

        $supplier = Supplier::query()->create([
            'business_id' => $business->getKey(),
            'name' => 'Owned supplier',
            'email' => 'owned@example.com',
            'phone' => '123456789',
        ]);
        $otherSupplier = Supplier::query()->create([
            'business_id' => $otherBusiness->getKey(),
            'name' => 'Other supplier',
            'email' => 'other@example.com',
            'phone' => '987654321',
        ]);
        $category = Category::query()->create([
            'business_id' => $business->getKey(),
            'name' => 'Owned category',
        ]);
        $otherCategory = Category::query()->create([
            'business_id' => $otherBusiness->getKey(),
            'name' => 'Other category',
        ]);

        $this->actingAs($user);

        $this->assertTrue(ProductResource::getEloquentQuery()->whereKey($product->getKey())->exists());
        $this->assertFalse(ProductResource::getEloquentQuery()->whereKey($otherProduct->getKey())->exists());
        $this->assertTrue(SupplierResource::getEloquentQuery()->whereKey($supplier->getKey())->exists());
        $this->assertFalse(SupplierResource::getEloquentQuery()->whereKey($otherSupplier->getKey())->exists());
        $this->assertTrue(CategoryResource::getEloquentQuery()->whereKey($category->getKey())->exists());
        $this->assertFalse(CategoryResource::getEloquentQuery()->whereKey($otherCategory->getKey())->exists());
    }

    public function test_category_products_relation_counts_products_by_category_id(): void
    {
        $business = Business::factory()->create();
        $category = Category::query()->create([
            'business_id' => $business->getKey(),
            'name' => 'Test category',
        ]);
        Product::query()->create([
            'business_id' => $business->getKey(),
            'category_id' => $category->getKey(),
            'name' => 'Categorized product',
            'sku' => 'CATEGORY-001',
            'unit' => 'piece',
        ]);

        $categoryWithProductCount = Category::query()
            ->withCount('products')
            ->findOrFail($category->getKey());

        $this->assertSame(1, $categoryWithProductCount->products_count);
    }

    public function test_business_owner_cannot_authorize_records_from_another_business(): void
    {
        $business = Business::factory()->create();
        $otherBusiness = Business::factory()->create();

        Permission::create([
            'name' => 'View:Product',
            'guard_name' => 'web',
        ]);
        Permission::create([
            'name' => 'View:Supplier',
            'guard_name' => 'web',
        ]);

        $user = User::factory()->create([
            'business_id' => $business->getKey(),
        ]);
        $user->assignBusinessOwnerRole();

        $product = new Product(['business_id' => $business->getKey()]);
        $otherProduct = new Product(['business_id' => $otherBusiness->getKey()]);
        $supplier = new Supplier(['business_id' => $business->getKey()]);
        $otherSupplier = new Supplier(['business_id' => $otherBusiness->getKey()]);

        setPermissionsTeamId($business->getKey());

        $this->assertTrue($user->can('view', $product));
        $this->assertFalse($user->can('view', $otherProduct));
        $this->assertTrue($user->can('view', $supplier));
        $this->assertFalse($user->can('view', $otherSupplier));

        setPermissionsTeamId(null);
    }
}
