<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_can_register_and_login(): void
    {
        $registerResponse = $this->post('/register', [
            'name' => 'Budi Santoso',
            'nim' => '23051214999',
            'study_program' => 'S1 Sistem Informasi',
            'phone_number' => '081234567899',
            'email' => 'budi@mhs.unesa.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $registerResponse->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'email' => 'budi@mhs.unesa.ac.id',
            'role' => 'mahasiswa',
        ]);

        $loginResponse = $this->post('/login', [
            'email' => 'budi@mhs.unesa.ac.id',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect(route('loans.create'));
        $this->assertAuthenticated();
    }

    public function test_admin_cannot_login_via_mahasiswa_login_form(): void
    {
        User::create([
            'name' => 'Petugas TU',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@admin.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_visiting_loan_create_is_redirected_to_admin_panel(): void
    {
        $admin = User::create([
            'name' => 'Petugas TU',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get(route('loans.create'));

        $response->assertRedirect('/admin');
    }

    public function test_mahasiswa_can_update_profile(): void
    {
        $user = User::create([
            'name' => 'Farrel Lama',
            'nim' => '23051214121',
            'study_program' => 'S1 Sistem Informasi',
            'phone_number' => '081200000000',
            'email' => 'farrel@mhs.unesa.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Farrel Baru',
            'nim' => '23051214121',
            'study_program' => 'S1 Sistem Informasi',
            'phone_number' => '081299999999',
            'email' => 'farrel@mhs.unesa.ac.id',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Farrel Baru',
            'phone_number' => '081299999999',
        ]);
    }

    public function test_guest_is_redirected_to_login_when_accessing_protected_loan_routes(): void
    {
        $this->get(route('loans.create'))->assertRedirect(route('login'));
        $this->get(route('loans.my'))->assertRedirect(route('login'));
    }
}
