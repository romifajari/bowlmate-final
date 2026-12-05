<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Outlet;
use App\Models\Payment;
use App\Models\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RevenueTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_revenue_page_lists_paid_transactions(): void
    {
        [$outlet, $staff, $order] = $this->setupPaidOrder(20000);

        $this->actingAs($staff)
            ->get('/staff/pendapatan')
            ->assertOk()
            ->assertSee('Rincian pendapatan')
            ->assertSee('20.000')
            ->assertSee('#'.$order->id);
    }

    public function test_dashboard_revenue_card_links_to_revenue_page(): void
    {
        [$outlet, $staff] = $this->setupPaidOrder(15000);

        $this->actingAs($staff)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee(route('staff.pendapatan'), false);
    }

    private function setupPaidOrder(int $total): array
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
            'price' => $total,
            'stock' => 5,
            'is_available' => true,
        ]);
        $table = Table::create(['outlet_id' => $outlet->id, 'table_number' => '1', 'capacity' => 4]);
        $staff = User::factory()->staff()->create(['outlet_id' => $outlet->id]);
        $customer = User::factory()->create();

        $order = Order::create([
            'user_id' => $customer->id,
            'outlet_id' => $outlet->id,
            'table_id' => $table->id,
            'status' => 'done',
            'subtotal' => $total,
            'total' => $total,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'quantity' => 1,
            'price' => $total,
        ]);

        Payment::create([
            'order_id' => $order->id,
            'method' => 'qris',
            'status' => 'paid',
            'paid_at' => now(),
            'confirmed_by' => $staff->id,
        ]);

        return [$outlet, $staff, $order];
    }
}
