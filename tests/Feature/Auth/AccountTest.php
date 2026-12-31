<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_akun_menampilkan_petunjuk_hapus_akun_tanpa_tombol_hapus(): void
    {
        config(['reborn.contact_email' => 'kontak@reborn.test']);
        $user = User::factory()->create();

        $this->actingAs($user)->get('/akun')
            ->assertOk()
            ->assertSee('kontak@reborn.test')
            ->assertSee('Hapus akun')
            // Tidak ada formulir penghapusan akun di web.
            ->assertDontSee('name="_method" value="DELETE"', false);
    }

    public function test_ganti_username(): void
    {
        $user = User::factory()->create(['username' => 'lama_01']);

        $this->actingAs($user)->patch('/akun/username', ['username' => 'Baru_01'])
            ->assertSessionHasNoErrors();

        $this->assertSame('Baru_01', $user->fresh()->username);
    }

    public function test_username_sendiri_boleh_disimpan_ulang_dan_nama_tercadangkan_ditolak(): void
    {
        $user = User::factory()->create(['username' => 'saya_01']);
        User::factory()->create(['username' => 'orang_lain']);

        $this->actingAs($user)->patch('/akun/username', ['username' => 'SAYA_01'])->assertSessionHasNoErrors();
        $this->actingAs($user)->patch('/akun/username', ['username' => 'orang_lain'])->assertSessionHasErrors('username');
        $this->actingAs($user)->patch('/akun/username', ['username' => 'Kosong'])->assertSessionHasErrors('username');
    }

    public function test_ganti_password_butuh_password_saat_ini(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/akun/password', [
            'current_password' => 'salah',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasErrors('current_password');

        $this->actingAs($user)->put('/akun/password', [
            'current_password' => 'password',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('passwordbaru123', $user->fresh()->password));
    }

    public function test_akun_google_bisa_mengatur_password_tanpa_password_saat_ini(): void
    {
        $user = User::factory()->googleOnly()->create();

        $this->actingAs($user)->put('/akun/password', [
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasNoErrors();

        $this->assertTrue($user->fresh()->hasPassword());
    }

    public function test_halaman_akun_butuh_login(): void
    {
        $this->get('/akun')->assertRedirect('/masuk');
    }
}
