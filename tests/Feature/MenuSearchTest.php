<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Outlet;
use App\Models\Table;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_menu_search_ignores_letter_case(): void
    {
        $outlet = Outlet::create([
            'name' => 'BowlMate Kampus A',
            'address' => 'Jl. Kampus A',
            'open_hours' => '08.00 - 20.00',
        ]);
        $category = Category::create(['name' => 'Main Menu']);
        Menu::create([
            'outlet_id' => $outlet->id,
            'category_id' => $category->id,
            'name' => 'Chicken Katsu Bowl',
            'price' => 25000,
            'stock' => 5,
            'is_available' => true,
        ]);
        Menu::create([
            'outlet_id' => $outlet->id,
            'category_id' => $category->id,
            'name' => 'Matcha Latte',
            'price' => 15000,
            'stock' => 5,
            'is_available' => true,
        ]);
        Table::create(['outlet_id' => $outlet->id, 'table_number' => '1', 'capacity' => 4]);
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->withSession(['outlet_id' => $outlet->id])
            ->get('/menu?cari=KATSU')
            ->assertOk()
            ->assertSee('Chicken Katsu Bowl')
            ->assertDontSee('Matcha Latte');
    }
}
