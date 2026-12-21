<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test halaman login dapat diakses.
     */
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertSee('Masuk Sistem');
        $response->assertSee('admin');
        $response->assertSee('staff');
    }

    /**
     * Test autentikasi berhasil untuk role Admin.
     */
    public function test_admin_can_authenticate_and_redirected(): void
    {
        $admin = User::create([
            'name' => 'Admin Alyora',
            'username' => 'admin',
            'email' => 'admin@alyoraboutique.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->post(route('login'), [
            'username' => 'admin',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('dashboard'));
    }

    /**
     * Test autentikasi berhasil untuk role Staff.
     */
    public function test_staff_can_authenticate_and_redirected(): void
    {
        $staff = User::create([
            'name' => 'Staff Toko Alyora',
            'username' => 'staff',
            'email' => 'staff@alyoraboutique.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        $response = $this->post(route('login'), [
            'username' => 'staff',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($staff);
        $response->assertRedirect(route('dashboard'));
    }

    /**
     * Test login gagal dengan password salah.
     */
    public function test_user_cannot_authenticate_with_invalid_password(): void
    {
        User::create([
            'name' => 'Admin Alyora',
            'username' => 'admin',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->post(route('login'), [
            'username' => 'admin',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('username');
    }

    /**
     * Test batasan hak akses: Staff tidak dapat membuka form tambah produk (khusus Admin).
     */
    public function test_staff_cannot_access_product_create_page(): void
    {
        $staff = User::create([
            'name' => 'Staff Toko',
            'username' => 'staff',
            'password' => bcrypt('password'),
            'role' => 'staff',
        ]);

        $response = $this->actingAs($staff)->get(route('products.create'));
        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('error');
    }

    /**
     * Test logout pengguna.
     */
    public function test_authenticated_user_can_logout(): void
    {
        $admin = User::create([
            'name' => 'Admin Alyora',
            'username' => 'admin',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->post(route('logout'));
        $this->assertGuest();
        $response->assertRedirect(route('login'));
    }
}
