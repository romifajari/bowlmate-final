<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Feedback;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Outlet;
use App\Models\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockFeedbackTest extends TestCase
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

    public function test_customer_can_send_feedback_and_staff_can_resolve(): void
    {
        [$outlet, $staff] = $this->staff();
        $customer = User::factory()->create();
        $order = $this->order($outlet, $customer);

        $this->actingAs($customer)->post('/masukan', [
            'order_id' => $order->id,
            'type' => 'negative',
            'content' => 'Item pesanan belum lengkap.',
        ])->assertRedirect();

        $feedback = Feedback::firstOrFail();
        $this->assertSame('negative', $feedback->type);
        $this->assertSame('open', $feedback->status);

        $this->actingAs($staff)->patch('/staff/masukan/'.$feedback->id, [
            'status' => 'resolved',
            'response' => 'Sudah kami tindak lanjuti.',
        ])->assertSessionHasNoErrors();

        $feedback->refresh();
        $this->assertSame('resolved', $feedback->status);
        $this->assertSame($staff->id, $feedback->handled_by);
        $this->assertNotNull($feedback->handled_at);
        $this->assertSame('Sudah kami tindak lanjuti.', $feedback->response);
    }

    public function test_feedback_requires_completed_order(): void
    {
        [$outlet] = $this->staff();
        $customer = User::factory()->create();
        $order = $this->order($outlet, $customer, 'pending');

        $this->actingAs($customer)->post('/masukan', [
            'order_id' => $order->id,
            'type' => 'positive',
            'content' => 'Pelayanannya cepat.',
        ])->assertSessionHasErrors('order_id');

        $this->assertDatabaseCount('feedbacks', 0);
    }

    public function test_daily_reset_zeroes_stock_after_closing_time(): void
    {
        [$outlet] = $this->staff();
        $menu = $this->menu($outlet);

        $this->travelTo(now()->copy()->setTime(20, 1));
        $this->artisan('stock:reset-daily')->assertSuccessful();

        $this->assertSame(0, $menu->fresh()->stock);
        $this->assertSame('Habis', $menu->fresh()->statusLabel());
        $this->assertNotNull($outlet->fresh()->last_stock_reset_on);
    }

    public function test_daily_reset_keeps_stock_for_active_orders(): void
    {
        [$outlet] = $this->staff();
        $menu = $this->menu($outlet);
        $customer = User::factory()->create();
        $order = $this->order($outlet, $customer, 'pending');

        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'quantity' => 2,
            'price' => $menu->price,
        ]);

        $this->travelTo(now()->copy()->setTime(20, 1));
        $this->artisan('stock:reset-daily')->assertSuccessful();

        $this->assertSame(2, $menu->fresh()->stock);
    }

    public function test_dashboard_counts_all_feedback_by_type(): void
    {
        [$outlet, $staff] = $this->staff();
        $customer = User::factory()->create();

        $first = $this->order($outlet, $customer, 'done', '1');
        $second = $this->order($outlet, $customer, 'done', '2');

        Feedback::create([
            'order_id' => $first->id,
            'user_id' => $customer->id,
            'type' => 'positive',
            'content' => 'Enak dan cepat.',
            'status' => 'resolved',
        ]);

        Feedback::create([
            'order_id' => $second->id,
            'user_id' => $customer->id,
            'type' => 'negative',
            'content' => 'Minumannya kurang dingin.',
            'status' => 'open',
        ]);

        $this->actingAs($staff)->get('/dashboard')
            ->assertOk()
            ->assertViewHas('positiveFeedback', 1)
            ->assertViewHas('negativeFeedback', 1);
    }

    public function test_daily_reset_keeps_stock_before_closing_time(): void
    {
        [$outlet] = $this->staff();
        $menu = $this->menu($outlet);

        $this->travelTo(now()->copy()->setTime(12, 0));
        $this->artisan('stock:reset-daily')->assertSuccessful();

        $this->assertSame(5, $menu->fresh()->stock);
        $this->assertNull($outlet->fresh()->last_stock_reset_on);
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

    private function order(Outlet $outlet, User $customer, string $status = 'done', string $tableNumber = '1'): Order
    {
        $table = Table::create([
            'outlet_id' => $outlet->id,
            'table_number' => $tableNumber,
            'capacity' => 4,
        ]);

        return Order::create([
            'user_id' => $customer->id,
            'outlet_id' => $outlet->id,
            'table_id' => $table->id,
            'status' => $status,
            'subtotal' => 25000,
            'total' => 25000,
        ]);
    }
}
