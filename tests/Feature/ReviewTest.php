<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Outlet;
use App\Models\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_rate_completed_order_item(): void
    {
        [$outlet, $menu, $customer, $order] = $this->prepareOrder('done', 'Chicken Katsu Bowl');

        $this->actingAs($customer)->post('/pesanan/'.$order->id.'/ulasan', [
            'menu_id' => $menu->id,
            'rating' => 5,
            'comment' => 'Katsu-nya renyah.',
        ])->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'rating' => 5,
            'comment' => 'Katsu-nya renyah.',
        ]);

        $menu->refresh();
        $this->assertSame(1, $menu->rating_count);
        $this->assertSame(5.0, (float) $menu->rating_avg);
    }

    public function test_rating_cannot_be_changed_after_submission(): void
    {
        [$outlet, $menu, $customer, $order] = $this->prepareOrder('done', 'Chicken Katsu Bowl');

        $this->actingAs($customer)->post('/pesanan/'.$order->id.'/ulasan', [
            'menu_id' => $menu->id,
            'rating' => 5,
        ])->assertRedirect();

        $this->actingAs($customer)->post('/pesanan/'.$order->id.'/ulasan', [
            'menu_id' => $menu->id,
            'rating' => 1,
        ])->assertSessionHas('error');

        $this->assertDatabaseHas('reviews', [
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'rating' => 5,
        ]);
        $this->assertSame(5.0, (float) $menu->fresh()->rating_avg);
    }

    public function test_rating_page_shows_one_menu_per_page(): void
    {
        [$outlet, $menu, $customer, $order] = $this->prepareOrder('done', 'Chicken Katsu Bowl');

        $other = Menu::create([
            'outlet_id' => $outlet->id,
            'category_id' => Category::firstOrFail()->id,
            'name' => 'Beef Yakiniku Bowl',
            'price' => 28000,
            'stock' => 5,
            'is_available' => true,
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $other->id,
            'quantity' => 1,
            'price' => 28000,
        ]);

        $this->actingAs($customer)
            ->get('/pesanan/'.$order->id.'/ulasan')
            ->assertOk()
            ->assertSee('Chicken Katsu Bowl')
            ->assertDontSee('Beef Yakiniku Bowl')
            ->assertSee('Item 1 dari 2');

        $this->actingAs($customer)
            ->get('/pesanan/'.$order->id.'/ulasan?page=2')
            ->assertOk()
            ->assertSee('Beef Yakiniku Bowl')
            ->assertDontSee('Chicken Katsu Bowl');
    }

    public function test_rating_page_only_shows_items_of_the_requested_order(): void
    {
        [$outlet, $menu, $customer, $order] = $this->prepareOrder('done', 'Chicken Katsu Bowl');

        $table = Table::firstOrFail();
        $otherMenu = Menu::create([
            'outlet_id' => $outlet->id,
            'category_id' => Category::firstOrFail()->id,
            'name' => 'Beef Yakiniku Bowl',
            'price' => 28000,
            'stock' => 5,
            'is_available' => true,
        ]);
        $otherOrder = Order::create([
            'user_id' => $customer->id,
            'outlet_id' => $outlet->id,
            'table_id' => $table->id,
            'status' => 'done',
            'subtotal' => 28000,
            'total' => 28000,
        ]);
        OrderItem::create([
            'order_id' => $otherOrder->id,
            'menu_id' => $otherMenu->id,
            'quantity' => 1,
            'price' => 28000,
        ]);

        $this->actingAs($customer)
            ->get('/pesanan/'.$order->id.'/ulasan')
            ->assertOk()
            ->assertSee('Chicken Katsu Bowl')
            ->assertDontSee('Beef Yakiniku Bowl');
    }

    public function test_customer_cannot_rate_pending_order(): void
    {
        [$outlet, $menu, $customer, $order] = $this->prepareOrder('pending', 'Chicken Katsu Bowl');

        $this->actingAs($customer)->post('/pesanan/'.$order->id.'/ulasan', [
            'menu_id' => $menu->id,
            'rating' => 4,
        ])->assertForbidden();

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_catalog_sorts_menu_by_highest_rating(): void
    {
        [$outlet, $menu, $customer, $order] = $this->prepareOrder('done', 'Chicken Katsu Bowl');

        $category = Category::firstOrFail();
        $other = Menu::create([
            'outlet_id' => $outlet->id,
            'category_id' => $category->id,
            'name' => 'Beef Yakiniku Bowl',
            'price' => 28000,
            'stock' => 5,
            'is_available' => true,
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $other->id,
            'quantity' => 1,
            'price' => 28000,
        ]);

        $this->actingAs($customer)->post('/pesanan/'.$order->id.'/ulasan', [
            'menu_id' => $menu->id,
            'rating' => 5,
        ])->assertRedirect();

        $this->actingAs($customer)->post('/pesanan/'.$order->id.'/ulasan', [
            'menu_id' => $other->id,
            'rating' => 2,
        ])->assertRedirect();

        $this->get('/katalog?sort=rating_desc')
            ->assertOk()
            ->assertSeeInOrder(['Chicken Katsu Bowl', 'Beef Yakiniku Bowl']);

        $this->get('/katalog?sort=rating_asc')
            ->assertOk()
            ->assertSeeInOrder(['Beef Yakiniku Bowl', 'Chicken Katsu Bowl']);
    }

    private function prepareOrder(string $status, string $menuName): array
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
            'name' => $menuName,
            'price' => 25000,
            'stock' => 5,
            'is_available' => true,
        ]);
        $table = Table::create(['outlet_id' => $outlet->id, 'table_number' => '1', 'capacity' => 4]);
        $customer = User::factory()->create();

        $order = Order::create([
            'user_id' => $customer->id,
            'outlet_id' => $outlet->id,
            'table_id' => $table->id,
            'status' => $status,
            'subtotal' => 25000,
            'total' => 25000,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'quantity' => 1,
            'price' => 25000,
        ]);

        return [$outlet, $menu, $customer, $order];
    }
}
