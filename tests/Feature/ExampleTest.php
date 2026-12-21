<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test tamu yang belum login dialihkan ke form login.
     */
    public function test_unauthenticated_user_redirected_to_login(): void
    {
        $response = $this->get('/');
        $response->assertRedirect(route('login'));
    }

    /**
     * Test pengguna terautentikasi dapat mengakses halaman utama.
     */
    public function test_authenticated_user_can_access_home(): void
    {
        $user = User::create([
            'name' => 'Admin Alyora',
            'username' => 'admin_example',
            'email' => 'admin_ex@alyora.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->get('/');
        $response->assertStatus(200);
    }
}
