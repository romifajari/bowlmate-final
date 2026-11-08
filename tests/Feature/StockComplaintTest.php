<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockComplaintTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_in_increments_stock_and_records_total(): void
    {
        [$outlet, $staff] = $this->staff();
        $menu = $this->menu($outlet);

        $response = $this->actingAs($staff)->post('/staff/stock-in', [
            'received_date' => now()->toDateString(),
            'note' => 'Kiriman supplier',
            'items' => [
                ['menu_id' => $menu->id, 'quantity' => 10],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('stock_ins', [
            'outlet_id' => $outlet->id,
            'user_id' => $staff->id,
            'total_quantity' => 10,
        ]);
        $this->assertDatabaseHas('stock_in_items', [
            'menu_id' => $menu->id,
            'quantity' => 10,
        ]);
        $this->assertSame(15, $menu->fresh()->stock);
    }

    public function test_customer_can_complain_and_staff_can_resolve(): void
    {
        [$outlet, $staff] = $this->staff();
        $customer = User::factory()->create();
        $order = $this->order($outlet, $customer);

        $this->actingAs($customer)->post('/komplain', [
            'order_id' => $order->id,
            'subject' => 'Pesanan kurang lengkap',
            'description' => 'Item pesanan belum lengkap.',
        ])->assertRedirect();

        $complaint = Complaint::firstOrFail();
        $this->assertSame('open', $complaint->status);

        $this->actingAs($staff)->patch('/staff/komplain/'.$complaint->id, [
            'status' => 'resolved',
            'response' => 'Sudah kami tindak lanjuti.',
        ])->assertSessionHasNoErrors();

        $complaint->refresh();
        $this->assertSame('resolved', $complaint->status);
        $this->assertSame($staff->id, $complaint->handled_by);
        $this->assertNotNull($complaint->handled_at);
        $this->assertSame('Sudah kami tindak lanjuti.', $complaint->response);
    }

    private function staff(): array
    {
        $outlet = Outlet::create([
            'name' => 'BowlMate Kampus A',
            'address' => 'Jl. Kampus A',
            'open_hours' => '08.00 - 20.00',
        ]);

        return [$outlet, User::factory()->staff()->create(['outlet_id' => $outlet->id])];
    }

    private function menu(Outlet $outlet): Menu
    {
        $category = Category::firstOrCreate(['name' => 'Main Menu']);

        return Menu::create([
            'outlet_id' => $outlet->id,
            'category_id' => $category->id,
            'name' => 'Chicken Katsu Bowl',
            'price' => 25000,
            'stock' => 5,
            'is_available' => true,
        ]);
    }

    private function order(Outlet $outlet, User $customer): Order
    {
        $table = Table::create([
            'outlet_id' => $outlet->id,
            'table_number' => '1',
            'capacity' => 4,
        ]);

        return Order::create([
            'user_id' => $customer->id,
            'outlet_id' => $outlet->id,
            'table_id' => $table->id,
            'status' => 'done',
            'total' => 25000,
        ]);
    }
}
