<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Outlet;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_outlets_and_featured_menu(): void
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
            'stock' => 10,
            'is_available' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('BowlMate')
            ->assertSee('Lapar? Pesan dari mejamu')
            ->assertSee('Chicken Katsu Bowl')
            ->assertSee('BowlMate Kampus A');
    }

    public function test_catalog_can_be_searched_and_filtered(): void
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
            'stock' => 10,
            'is_available' => true,
        ]);
        Menu::create([
            'outlet_id' => $outlet->id,
            'category_id' => $category->id,
            'name' => 'Matcha Latte',
            'price' => 15000,
            'stock' => 10,
            'is_available' => true,
        ]);

        $this->get('/katalog?cari=katsu')
            ->assertOk()
            ->assertSee('Chicken Katsu Bowl')
            ->assertDontSee('Matcha Latte');
    }

    public function test_out_of_stock_menu_is_shown_as_habis_for_guests(): void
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
            'stock' => 0,
            'is_available' => true,
        ]);

        $this->get('/katalog')
            ->assertOk()
            ->assertSee('Habis')
            ->assertDontSee('Tersedia');
    }

    public function test_not_found_page_links_back_to_main_menu(): void
    {
        $this->get('/halaman-tidak-ada')
            ->assertNotFound()
            ->assertSee('Kembali ke menu utama');
    }

    public function test_guest_is_redirected_from_staff_pages(): void
    {
        $this->get('/staff/menu')->assertRedirect('/login');
    }
}
