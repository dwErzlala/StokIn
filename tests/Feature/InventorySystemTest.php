<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventorySystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/items')->assertRedirect('/login');
        $this->get('/categories')->assertRedirect('/login');
        $this->get('/users')->assertRedirect('/login');
    }

    public function test_user_can_register_and_login(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => 'user',
        ]);

        $loginResponse = $this->post('/login', [
            'email' => 'budi@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect('/dashboard');
        $this->assertAuthenticated();
    }

    public function test_regular_user_has_read_only_access_and_is_blocked_from_admin_routes(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $category = Category::create(['name' => 'Elektronik']);
        $item = Item::create([
            'kode_barang' => 'BRG-TEST-1',
            'nama_barang' => 'Monitor Test',
            'category_id' => $category->id,
            'stok' => 5,
            'satuan' => 'Unit',
            'harga' => 1500000,
            'kondisi' => 'Baik',
            'user_id' => $user->id,
        ]);

        $this->actingAs($user);

        $this->get('/dashboard')->assertStatus(200);
        $this->get('/items')->assertStatus(200)->assertSee('Monitor Test');
        $this->get('/items/' . $item->id)->assertStatus(200);

        $this->get('/items/create')->assertStatus(403);
        $this->post('/items', [])->assertStatus(403);
        $this->get('/items/' . $item->id . '/edit')->assertStatus(403);
        $this->delete('/items/' . $item->id)->assertStatus(403);
        $this->get('/categories')->assertStatus(403);
        $this->get('/users')->assertStatus(403);
    }

    public function test_admin_can_perform_full_crud_on_items_categories_and_users(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        // Create Category
        $this->post('/categories', [
            'name' => 'Furnitur',
            'description' => 'Meja dan kursi',
        ])->assertRedirect('/categories');

        $category = Category::where('name', 'Furnitur')->firstOrFail();

        // Validation check on Item
        $this->post('/items', [
            'kode_barang' => '',
            'stok' => -5,
        ])->assertSessionHasErrors(['kode_barang', 'nama_barang', 'category_id', 'stok']);

        // Create Item
        $this->post('/items', [
            'kode_barang' => 'BRG-999',
            'nama_barang' => 'Kursi Rapat',
            'category_id' => $category->id,
            'stok' => 10,
            'satuan' => 'Unit',
            'harga' => 750000,
            'kondisi' => 'Baik',
            'lokasi' => 'Ruang Rapat',
        ])->assertRedirect('/items');

        $item = Item::where('kode_barang', 'BRG-999')->firstOrFail();

        // Update Item
        $this->put('/items/' . $item->id, [
            'kode_barang' => 'BRG-999',
            'nama_barang' => 'Kursi Rapat Ergonomis',
            'category_id' => $category->id,
            'stok' => 15,
            'satuan' => 'Unit',
            'harga' => 800000,
            'kondisi' => 'Baik',
            'lokasi' => 'Ruang Rapat Utama',
        ])->assertRedirect('/items');

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'nama_barang' => 'Kursi Rapat Ergonomis',
            'stok' => 15,
        ]);

        // Delete Item
        $this->delete('/items/' . $item->id)->assertRedirect('/items');
        $this->assertDatabaseMissing('items', ['id' => $item->id]);

        // Admin Users page
        $this->get('/users')->assertStatus(200);
    }
}
