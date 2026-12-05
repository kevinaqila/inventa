<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MultiItemLoanTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_can_borrow_multiple_items_successfully(): void
    {
        $user = User::create([
            'name' => 'Budi Santoso',
            'nim' => '2201010041',
            'study_program' => 'S1 Sistem Informasi',
            'phone_number' => '081234567890',
            'email' => 'budi@mhs.unesa.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
        ]);

        $item1 = Item::create([
            'code' => 'PRJ-101',
            'name' => 'Proyektor Epson EB-X500',
            'status' => 'available',
            'condition' => 'good',
        ]);

        $item2 = Item::create([
            'code' => 'KBL-102',
            'name' => 'Kabel HDMI 5 Meter',
            'status' => 'available',
            'condition' => 'good',
        ]);

        $postData = [
            'item_ids' => [$item1->id, $item2->id],
            'phone_number' => '081234567890',
            'lecturer_name' => 'Dr. Andi Wijaya',
            'destination_building' => 'Gedung Kuliah Bersama',
            'destination_room' => 'Ruang 304',
            'purpose' => 'Presentasi Tugas Akhir & Seminar',
            'expected_return_at' => now()->addHours(3)->format('Y-m-d\TH:i'),
        ];

        $response = $this->actingAs($user)->post(route('loans.store'), $postData);

        $loan = Loan::latest()->first();
        $this->assertNotNull($loan);
        $this->assertEquals('Budi Santoso', $loan->borrower_name);
        $this->assertEquals(2, $loan->items()->count());

        $response->assertRedirect(route('loans.success', ['code' => $loan->loan_code]));

        $successResponse = $this->actingAs($user)->get(route('loans.success', ['code' => $loan->loan_code]));
        $successResponse->assertStatus(200);
        $successResponse->assertSee($item1->name);
        $successResponse->assertSee($item2->name);
    }
}
