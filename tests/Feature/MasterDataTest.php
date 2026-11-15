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

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_crud_works(): void
    {
        $staff = $this->staff();

        $this->actingAs($staff)->post('/staff/kategori', ['name' => 'Main Menu'])
            ->assertRedirect(route('staff.kategori.index'));

        $category = Category::where('name', 'Main Menu')->firstOrFail();

        $this->actingAs($staff)->put('/staff/kategori/'.$category->id, ['name' => 'Menu Utama'])
            ->assertRedirect(route('staff.kategori.index'));

        $this->assertSame('Menu Utama', $category->fresh()->name);

        $this->actingAs($staff)->delete('/staff/kategori/'.$category->id)
            ->assertRedirect(route('staff.kategori.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_with_menu_cannot_be_deleted(): void
    {
        $staff = $this->staff();
        $category = Category::create(['name' => 'Main Menu']);
        $this->menu($staff->outlet_id, $category);

        $this->actingAs($staff)->delete('/staff/kategori/'.$category->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_menu_with_order_item_cannot_be_deleted(): void
    {
        $staff = $this->staff();
        $category = Category::create(['name' => 'Main Menu']);
        $menu = $this->menu($staff->outlet_id, $category);
        $order = $this->order($staff->outlet_id, $menu);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'quantity' => 1,
            'price' => $menu->price,
        ]);

        $this->actingAs($staff)->delete('/staff/menu/'.$menu->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('menus', ['id' => $menu->id]);
    }

    public function test_table_with_order_cannot_be_deleted(): void
    {
        $staff = $this->staff();
        $category = Category::create(['name' => 'Main Menu']);
        $menu = $this->menu($staff->outlet_id, $category);
        $order = $this->order($staff->outlet_id, $menu);

        $this->actingAs($staff)->delete('/staff/meja/'.$order->table_id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('tables', ['id' => $order->table_id]);
    }

    public function test_menu_requires_a_category(): void
    {
        $staff = $this->staff();

        $this->actingAs($staff)->post('/staff/menu', [
            'category_id' => '',
            'name' => 'Menu Baru',
            'price' => 20000,
            'stock' => 10,
            'is_available' => 1,
        ])->assertSessionHasErrors('category_id');
    }

    private function staff(): User
    {
        $outlet = Outlet::create([
            'name' => 'BowlMate Kampus A',
            'address' => 'Jl. Kampus A',
            'open_hours' => '08.00 - 20.00',
        ]);

        return User::factory()->staff()->create(['outlet_id' => $outlet->id]);
    }

    private function menu(int $outletId, Category $category): Menu
    {
        return Menu::create([
            'outlet_id' => $outletId,
            'category_id' => $category->id,
            'name' => 'Chicken Katsu Bowl',
            'price' => 25000,
            'stock' => 10,
            'is_available' => true,
        ]);
    }

    private function order(int $outletId, Menu $menu): Order
    {
        $customer = User::factory()->create();
        $table = Table::create([
            'outlet_id' => $outletId,
            'table_number' => '1',
            'capacity' => 4,
        ]);

        return Order::create([
            'user_id' => $customer->id,
            'outlet_id' => $outletId,
            'table_id' => $table->id,
            'status' => 'pending',
            'total' => $menu->price,
        ]);
    }
}
