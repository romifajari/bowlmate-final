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

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private Outlet $outlet;

    private Table $table;

    private Menu $menu;

    private User $customer;

    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        $this->outlet = Outlet::create([
            'name' => 'BowlMate Kampus A',
            'address' => 'Jl. Kampus A',
            'open_hours' => '08.00 - 20.00',
        ]);
        $this->table = Table::create([
            'outlet_id' => $this->outlet->id,
            'table_number' => '1',
            'capacity' => 4,
        ]);
        $category = Category::create(['name' => 'Main Menu']);
        $this->menu = Menu::create([
            'outlet_id' => $this->outlet->id,
            'category_id' => $category->id,
            'name' => 'Chicken Katsu Bowl',
            'price' => 25000,
            'stock' => 5,
            'is_available' => true,
        ]);
        $this->customer = User::factory()->create();
        $this->staff = User::factory()->staff()->create(['outlet_id' => $this->outlet->id]);
    }

    public function test_checkout_creates_order_without_changing_stock(): void
    {
        $response = $this->actingAs($this->customer)
            ->withSession($this->cartSession(2))
            ->post('/pesanan', ['payment_method' => 'qris']);

        $order = Order::firstOrFail();

        $response->assertRedirect(route('customer.pesanan', $order));
        $this->assertSame(50000, $order->total);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'menu_id' => $this->menu->id,
            'quantity' => 2,
        ]);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'method' => 'qris',
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('order_status_logs', [
            'order_id' => $order->id,
            'to_status' => 'pending',
        ]);
        $this->assertSame(5, $this->menu->fresh()->stock);
    }

    public function test_checkout_rejects_insufficient_stock(): void
    {
        $cart = $this->cartSession(99)['cart'];

        $response = $this->actingAs($this->customer)
            ->withSession([
                'outlet_id' => $this->outlet->id,
                'table_id' => $this->table->id,
                'cart' => $cart,
            ])
            ->post('/pesanan', ['payment_method' => 'qris']);

        $response->assertSessionHasErrors('cart');
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(5, $this->menu->fresh()->stock);
    }

    public function test_staff_confirmation_advances_status_reduces_stock_and_writes_log(): void
    {
        $order = $this->order('pending');
        $this->orderItem($order, 2);

        $this->actingAs($this->staff)
            ->patch('/staff/pesanan/'.$order->id.'/status', ['status' => 'confirmed'])
            ->assertSessionHasNoErrors();

        $this->assertSame('confirmed', $order->fresh()->status);
        $this->assertSame(3, $this->menu->fresh()->stock);
        $this->assertDatabaseHas('order_status_logs', [
            'order_id' => $order->id,
            'user_id' => $this->staff->id,
            'from_status' => 'pending',
            'to_status' => 'confirmed',
        ]);
    }

    public function test_staff_cannot_confirm_when_stock_is_insufficient(): void
    {
        $order = $this->order('pending');
        $this->orderItem($order, 6);

        $this->actingAs($this->staff)
            ->patch('/staff/pesanan/'.$order->id.'/status', ['status' => 'confirmed'])
            ->assertSessionHasErrors('status');

        $this->assertSame('pending', $order->fresh()->status);
        $this->assertSame(5, $this->menu->fresh()->stock);
    }

    public function test_staff_cannot_skip_status_step(): void
    {
        $order = $this->order('pending');

        $this->actingAs($this->staff)
            ->patch('/staff/pesanan/'.$order->id.'/status', ['status' => 'ready'])
            ->assertSessionHas('error');

        $this->assertSame('pending', $order->fresh()->status);
    }

    public function test_payment_confirmation_records_staff_and_time(): void
    {
        $order = $this->order('pending');
        $payment = Payment::create([
            'order_id' => $order->id,
            'method' => 'qris',
            'status' => 'pending',
        ]);

        $this->actingAs($this->staff)
            ->patch('/staff/transaksi/'.$payment->id.'/konfirmasi')
            ->assertSessionHasNoErrors();

        $payment->refresh();
        $this->assertSame('paid', $payment->status);
        $this->assertNotNull($payment->paid_at);
        $this->assertSame($this->staff->id, $payment->confirmed_by);
    }

    public function test_table_with_active_order_from_another_customer_cannot_be_booked(): void
    {
        $this->order('pending');
        $other = User::factory()->create();

        $this->actingAs($other)
            ->withSession($this->cartSession(1))
            ->post('/pesanan', ['payment_method' => 'qris'])
            ->assertRedirect(route('customer.meja', $this->outlet->id))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('orders', 1);
    }

    public function test_meja_page_marks_table_with_active_order_from_another_customer_as_busy(): void
    {
        $this->order('pending');
        $other = User::factory()->create();

        $this->actingAs($other)
            ->get('/outlets/'.$this->outlet->id.'/meja?no=1')
            ->assertOk()
            ->assertSee('is-occupied', false)
            ->assertSessionMissing('table_id');

        // The customer that owns the active order can still use the table.
        $this->actingAs($this->customer)
            ->get('/outlets/'.$this->outlet->id.'/meja?no=1')
            ->assertOk()
            ->assertSessionHas('table_id', $this->table->id);
    }

    public function test_checkout_counts_stock_reserved_by_active_orders(): void
    {
        $this->menu->update(['stock' => 1]);

        $secondTable = Table::create([
            'outlet_id' => $this->outlet->id,
            'table_number' => '2',
            'capacity' => 4,
        ]);
        $other = User::factory()->create();

        $this->actingAs($this->customer)
            ->withSession($this->cartSession(1))
            ->post('/pesanan', ['payment_method' => 'qris'])
            ->assertRedirect();

        $cart = $this->cartSession(1)['cart'];

        $this->actingAs($other)
            ->withSession([
                'outlet_id' => $this->outlet->id,
                'table_id' => $secondTable->id,
                'cart' => $cart,
            ])
            ->post('/pesanan', ['payment_method' => 'qris'])
            ->assertSessionHasErrors('cart');

        $this->assertSame(1, Order::count());
    }

    public function test_staff_cannot_finish_order_before_payment_is_paid(): void
    {
        $order = $this->order('ready');
        $this->orderItem($order, 1);

        $this->actingAs($this->staff)
            ->patch('/staff/pesanan/'.$order->id.'/status', ['status' => 'done'])
            ->assertSessionHasErrors('status');

        $this->assertSame('ready', $order->fresh()->status);
    }

    public function test_staff_can_finish_order_after_payment_is_paid(): void
    {
        $order = $this->order('ready');
        $this->orderItem($order, 1);
        Payment::create([
            'order_id' => $order->id,
            'method' => 'qris',
            'status' => 'paid',
            'paid_at' => now(),
            'confirmed_by' => $this->staff->id,
        ]);

        $this->actingAs($this->staff)
            ->patch('/staff/pesanan/'.$order->id.'/status', ['status' => 'done'])
            ->assertSessionHasNoErrors();

        $this->assertSame('done', $order->fresh()->status);
    }

    public function test_staff_order_page_has_completed_orders_card(): void
    {
        $this->actingAs($this->staff)
            ->get('/staff/pesanan')
            ->assertOk()
            ->assertSee('Pesanan selesai')
            ->assertSee(route('staff.pesanan.selesai'), false);
    }

    private function cartSession(int $quantity): array
    {
        return [
            'outlet_id' => $this->outlet->id,
            'table_id' => $this->table->id,
            'cart' => [
                $this->menu->id => [
                    'id' => $this->menu->id,
                    'name' => $this->menu->name,
                    'price' => $this->menu->price,
                    'image' => null,
                    'quantity' => $quantity,
                ],
            ],
        ];
    }

    private function order(string $status): Order
    {
        return Order::create([
            'user_id' => $this->customer->id,
            'outlet_id' => $this->outlet->id,
            'table_id' => $this->table->id,
            'status' => $status,
            'total' => 25000,
        ]);
    }

    private function orderItem(Order $order, int $quantity): void
    {
        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $this->menu->id,
            'quantity' => $quantity,
            'price' => $this->menu->price,
        ]);
    }
}
