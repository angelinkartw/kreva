<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_review_products_and_profiles_and_soft_delete_products(): void
    {
        $admin = User::forceCreate([
            'nama_user' => 'admin-test',
            'email' => 'admin@example.test',
            'password' => 'Password#12345',
            'role' => 'admin',
            'account_type' => 'seller',
        ]);
        $seller = User::forceCreate([
            'nama_user' => 'seller-test',
            'email' => 'seller@example.test',
            'password' => 'Password#12345',
            'role' => 'owner',
            'account_type' => 'seller',
        ]);
        $buyer = User::forceCreate([
            'nama_user' => 'buyer-test',
            'email' => 'buyer@example.test',
            'password' => 'Password#12345',
            'role' => 'owner',
            'account_type' => 'buyer',
        ]);
        $store = Store::create([
            'user_id' => $seller->id_user,
            'name' => 'Toko Seller',
            'slug' => 'toko-seller',
            'city' => 'Bandung',
            'verification_status' => 'verified',
        ]);
        $category = Category::create(['name' => 'Kerajinan', 'slug' => 'kerajinan']);
        $product = Product::create([
            'store_id' => $store->id,
            'category_id' => $category->id,
            'name' => 'Produk Moderasi',
            'slug' => 'produk-moderasi',
            'description' => 'Deskripsi untuk ditinjau admin.',
            'status' => 'active',
            'weight_gram' => 250,
            'price_min' => 45000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Produk Moderasi')
            ->assertSee('Sebaran UMKM berdasarkan tipe bisnis')
            ->assertSee('seller@example.test')
            ->assertSee('buyer@example.test')
            ->assertDontSee('admin@example.test');

        $this->get(route('admin.users.show', ['userId' => $seller->id_user]))
            ->assertOk()
            ->assertSee('Toko Seller')
            ->assertSee('Bandung');

        $this->get(route('admin.products.show', ['productId' => $product->id]))
            ->assertOk()
            ->assertSee('Deskripsi untuk ditinjau admin.');

        $this->get(route('admin.users.show', ['userId' => $buyer->id_user]))
            ->assertOk()
            ->assertSee('Profil Pembeli');

        $this->get(route('admin.users.show', ['userId' => $admin->id_user]))->assertNotFound();

        $this->delete(route('admin.products.destroy', ['productId' => $product->id]))
            ->assertRedirect(route('admin.dashboard'));

        $this->assertSoftDeleted('products', ['id' => $product->id]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id_user,
            'action' => 'admin.product_deleted',
            'subject_id' => $product->id,
        ]);
    }

    public function test_non_admin_cannot_access_admin_pages_or_actions(): void
    {
        $buyer = User::forceCreate([
            'nama_user' => 'buyer-test',
            'email' => 'buyer@example.test',
            'password' => 'Password#12345',
            'role' => 'owner',
            'account_type' => 'buyer',
        ]);

        $this->actingAs($buyer)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($buyer)->get(route('admin.users.show', ['userId' => $buyer->id_user]))->assertForbidden();
        $this->actingAs($buyer)->get(route('admin.products.show', ['productId' => 999]))->assertForbidden();
        $this->actingAs($buyer)->delete(route('admin.products.destroy', ['productId' => 999]))->assertForbidden();
    }

    public function test_admin_can_sign_in_and_is_redirected_to_the_admin_dashboard(): void
    {
        User::forceCreate([
            'nama_user' => 'admin-test',
            'email' => 'admin@example.test',
            'password' => 'Password#12345',
            'role' => 'admin',
            'account_type' => 'seller',
        ]);

        $this->post(route('login.store'), [
            'username' => 'admin-test',
            'account_type' => 'admin',
            'password' => 'Password#12345',
        ])->assertRedirect(route('admin.dashboard'));
    }
}
