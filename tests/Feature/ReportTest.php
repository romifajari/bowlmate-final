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

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_shows_completed_order_revenue(): void
    {
        $outlet = Outlet::create([
            'name' => 'BowlMate Kampus A',
            'address' => 'Jl. Kampus A',
            'open_hours' => '08.00 - 20.00',
        ]);
        $staff = User::factory()->staff()->create(['outlet_id' => $outlet->id]);
        $customer = User::factory()->create();
        $table = Table::create([
            'outlet_id' => $outlet->id,
            'table_number' => '1',
            'capacity' => 4,
        ]);
        $category = Category::create(['name' => 'Main Menu']);
        $menu = Menu::create([
            'outlet_id' => $outlet->id,
            'category_id' => $category->id,
            'name' => 'Chicken Katsu Bowl',
            'price' => 25000,
            'stock' => 10,
            'is_available' => true,
        ]);
        $order = Order::create([
            'user_id' => $customer->id,
            'outlet_id' => $outlet->id,
            'table_id' => $table->id,
            'status' => 'done',
            'total' => 50000,
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'quantity' => 2,
            'price' => 25000,
        ]);

        $this->actingAs($staff)
            ->get('/staff/laporan')
            ->assertOk()
            ->assertSee('Chicken Katsu Bowl')
            ->assertSee('Rp 50.000');
    }
}
