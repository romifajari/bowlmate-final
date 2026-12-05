<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Outlet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_allows_more_than_twenty_items_without_reload(): void
    {
        $outlet = Outlet::create([
            'name' => 'BowlMate Kampus A',
            'address' => 'Jl. Kampus A',
            'open_hours' => '08.00 - 20.00',
        ]);
        $category = Category::create(['name' => 'Main Menu']);
        $menu = Menu::create([
            'outlet_id' => $outlet->id,
            'category_id' => $category->id,
            'name' => 'Chicken Katsu Bowl',
            'price' => 25000,
            'stock' => 50,
            'is_available' => true,
        ]);
        $customer = User::factory()->create();

        $response = $this->actingAs($customer)
            ->withSession(['outlet_id' => $outlet->id])
            ->postJson('/keranjang', [
                'menu_id' => $menu->id,
                'quantity' => 25,
            ]);

        $response->assertOk()
            ->assertJson(['cart_count' => 25])
            ->assertJsonStructure(['message', 'content', 'cart_bar']);

        $this->assertSame(25, session('cart')[$menu->id]['quantity']);

        $this->actingAs($customer)
            ->withSession(['outlet_id' => $outlet->id])
            ->patchJson('/keranjang/'.$menu->id, ['quantity' => 30])
            ->assertOk()
            ->assertJson(['cart_count' => 30]);
    }

    public function test_cart_rejects_out_of_stock_menu_without_reload(): void
    {
        $outlet = Outlet::create([
            'name' => 'BowlMate Kampus A',
            'address' => 'Jl. Kampus A',
            'open_hours' => '08.00 - 20.00',
        ]);
        $category = Category::create(['name' => 'Main Menu']);
        $menu = Menu::create([
            'outlet_id' => $outlet->id,
            'category_id' => $category->id,
            'name' => 'Chicken Katsu Bowl',
            'price' => 25000,
            'stock' => 0,
            'is_available' => true,
        ]);
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->withSession(['outlet_id' => $outlet->id])
            ->postJson('/keranjang', ['menu_id' => $menu->id, 'quantity' => 1])
            ->assertStatus(422)
            ->assertJson(['type' => 'error']);

        $this->assertNull(session('cart'));
    }

    public function test_cart_rejects_quantity_above_stock_without_reload(): void
    {
        $outlet = Outlet::create([
            'name' => 'BowlMate Kampus A',
            'address' => 'Jl. Kampus A',
            'open_hours' => '08.00 - 20.00',
        ]);
        $category = Category::create(['name' => 'Main Menu']);
        $menu = Menu::create([
            'outlet_id' => $outlet->id,
            'category_id' => $category->id,
            'name' => 'Chicken Katsu Bowl',
            'price' => 25000,
            'stock' => 5,
            'is_available' => true,
        ]);
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->withSession(['outlet_id' => $outlet->id])
            ->postJson('/keranjang', ['menu_id' => $menu->id, 'quantity' => 6])
            ->assertStatus(422)
            ->assertJson(['type' => 'error']);

        $this->assertNull(session('cart'));
    }
}
