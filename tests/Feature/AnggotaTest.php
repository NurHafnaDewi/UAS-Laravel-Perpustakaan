<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AnggotaTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function login_berhasil()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
                         ->get('/dashboard');

        $response->assertStatus(200);
    }

    /** @test */
    public function anggota_berhasil_disimpan()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('anggota.store'), [
                'nama' => 'Budi Santoso',
                'alamat' => 'Bandar Lampung',
                'no_hp' => '081234567890',
                'email' => 'budi@gmail.com',
            ]);

        $response->assertRedirect(route('anggota.index'));

        $this->assertDatabaseHas('anggotas', [
            'nama' => 'Budi Santoso',
        ]);
    }

    /** @test */
    public function anggota_gagal_disimpan_jika_data_tidak_valid()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('anggota.store'), [
                'nama' => 'Budi123',
                'alamat' => 'Bandar Lampung',
                'no_hp' => '12345',
                'email' => 'budigmail.com',
            ]);

        $response->assertSessionHasErrors([
            'nama',
            'no_hp',
            'email',
        ]);
    }
}