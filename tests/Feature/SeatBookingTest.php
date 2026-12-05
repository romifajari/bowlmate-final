<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeatBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_choose_seats_and_order_saves_them(): void
    {
        [$outlet, $menu, $table, $customer] = $this->prepareBooking();

        $this->actingAs($customer)
            ->post('/outlets/'.$outlet->id.'/meja/kursi', ['seats' => 4, 'no' => $table->table_number])
            ->assertRedirect();

        $this->assertSame(4, session('seats'));

        $this->actingAs($customer)
            ->withSession([
                'seats' => 4,
                'outlet_id' => $outlet->id,
                'table_id' => $table->id,
                'cart' => [
                    $menu->id => ['id' => $menu->id, 'name' => $menu->name, 'price' => $menu->price, 'image' => null, 'quantity' => 1],
                ],
            ])
            ->post('/pesanan', ['payment_method' => 'qris'])
            ->assertRedirect();

        $this->assertSame(4, Order::firstOrFail()->seats);
    }

    public function test_seats_more_than_six_are_rejected(): void
    {
        [$outlet, , $table, $customer] = $this->prepareBooking();

        $this->actingAs($customer)
            ->post('/outlets/'.$outlet->id.'/meja/kursi', ['seats' => 7, 'no' => $table->table_number])
            ->assertSessionHasErrors('seats');

        $this->assertNull(session('seats'));
    }

    public function test_seats_less_than_one_are_rejected(): void
    {
        [$outlet, , $table, $customer] = $this->prepareBooking();

        $this->actingAs($customer)
            ->post('/outlets/'.$outlet->id.'/meja/kursi', ['seats' => 0, 'no' => $table->table_number])
            ->assertSessionHasErrors('seats');

        $this->assertNull(session('seats'));
    }

    private function prepareBooking(): array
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
        $table = Table::create(['outlet_id' => $outlet->id, 'table_number' => '1', 'capacity' => 4]);
        $customer = User::factory()->create();

        return [$outlet, $menu, $table, $customer];
    }
}
