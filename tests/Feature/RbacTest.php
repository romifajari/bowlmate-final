<?php

namespace Tests\Feature;

use App\Models\Outlet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_open_staff_pages(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get('/staff/menu')->assertForbidden();
    }

    public function test_staff_cannot_open_customer_cart(): void
    {
        $outlet = Outlet::create([
            'name' => 'BowlMate Kampus A',
            'address' => 'Jl. Kampus A',
            'open_hours' => '08.00 - 20.00',
        ]);
        $staff = User::factory()->staff()->create(['outlet_id' => $outlet->id]);

        $this->actingAs($staff)->get('/keranjang')->assertForbidden();
    }

    public function test_staff_can_open_menu_management_for_own_outlet(): void
    {
        $outlet = Outlet::create([
            'name' => 'BowlMate Kampus A',
            'address' => 'Jl. Kampus A',
            'open_hours' => '08.00 - 20.00',
        ]);
        $staff = User::factory()->staff()->create(['outlet_id' => $outlet->id]);

        $this->actingAs($staff)->get('/staff/menu')->assertOk();
    }
}
