<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\Promotion;
use App\Models\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromotionTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_applies_active_promotion(): void
    {
        [$outlet, $menu, $customer] = $this->setupMenu(25000, 5);
        $this->promotion($outlet, $menu, 'percent', 20);

        $this->actingAs($customer)
            ->withSession($this->cartSession($outlet, $menu, 2))
            ->post('/pesanan', ['payment_method' => 'qris'])
            ->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame(50000, $order->subtotal);
        $this->assertSame(10000, $order->discount);
        $this->assertSame(40000, $order->total);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'price' => 25000,
            'discount' => 10000,
        ]);
    }

    public function test_inactive_promotion_is_ignored(): void
    {
        [$outlet, $menu, $customer] = $this->setupMenu(25000, 5);
        $this->promotion($outlet, $menu, 'percent', 20, false);

        $this->actingAs($customer)
            ->withSession($this->cartSession($outlet, $menu, 1))
            ->post('/pesanan', ['payment_method' => 'cash'])
            ->assertRedirect();

        $this->assertSame(25000, Order::firstOrFail()->total);
    }

    public function test_public_menu_detail_shows_promo_price(): void
    {
        [$outlet, $menu] = $this->setupMenu(25000, 5);
        $this->promotion($outlet, $menu, 'fixed', 5000);

        $this->get('/katalog/'.$menu->id)
            ->assertOk()
            ->assertSee('Promo -20%')
            ->assertSee('Rp 20.000');
    }

    public function test_staff_can_create_promotion_for_own_menu(): void
    {
        [$outlet, $menu] = $this->setupMenu(25000, 5);
        $staff = User::factory()->staff()->create(['outlet_id' => $outlet->id]);

        $this->actingAs($staff)->post('/staff/promo', [
            'name' => 'Promo Jumat',
            'type' => 'percent',
            'value' => 10,
            'is_active' => 1,
            'menu_ids' => [$menu->id],
        ])->assertRedirect();

        $this->assertDatabaseHas('promotions', ['outlet_id' => $outlet->id, 'name' => 'Promo Jumat', 'value' => 10]);
        $this->assertDatabaseHas('menu_promotion', ['menu_id' => $menu->id]);
    }

    private function setupMenu(int $price, int $stock): array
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
            'price' => $price,
            'stock' => $stock,
            'is_available' => true,
        ]);
        Table::create(['outlet_id' => $outlet->id, 'table_number' => '1', 'capacity' => 4]);

        return [$outlet, $menu, User::factory()->create()];
    }

    private function promotion(Outlet $outlet, Menu $menu, string $type, int $value, bool $active = true): Promotion
    {
        $promotion = Promotion::create([
            'outlet_id' => $outlet->id,
            'name' => 'Promo Uji',
            'type' => $type,
            'value' => $value,
            'is_active' => $active,
        ]);

        $promotion->menus()->attach($menu->id);

        return $promotion;
    }

    private function cartSession(Outlet $outlet, Menu $menu, int $quantity): array
    {
        return [
            'outlet_id' => $outlet->id,
            'table_id' => $outlet->tables()->first()->id,
            'cart' => [
                $menu->id => [
                    'id' => $menu->id,
                    'name' => $menu->name,
                    'price' => $menu->price,
                    'image' => null,
                    'quantity' => $quantity,
                ],
            ],
        ];
    }
}
