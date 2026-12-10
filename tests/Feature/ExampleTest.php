<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_guest_to_login(): void
    {
        $this->get('/')
            ->assertRedirect(route('reservasi.index'));

        $this->get(route('reservasi.index'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_access_dashboard_and_jadwal(): void
    {
        $user = Pengguna::create([
            'nama'     => 'Tester User',
            'email'    => 'tester@smsport.test',
            'no_hp'    => '081234567890',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($user)
            ->get(route('reservasi.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('jadwal.index'))
            ->assertOk();
    }
}