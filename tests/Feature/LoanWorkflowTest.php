<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoanWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function createMahasiswa(string $email = 'mhs@unesa.ac.id', string $nim = '23051214121'): User
    {
        return User::create([
            'name' => 'Farrel Kevin',
            'nim' => $nim,
            'study_program' => 'S1 Sistem Informasi',
            'phone_number' => '081234567890',
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
        ]);
    }

    public function test_loan_submission_fails_when_item_is_not_available(): void
    {
        $user = $this->createMahasiswa();
        $borrowedItem = Item::create([
            'code' => 'PRJ-001',
            'name' => 'Proyektor Epson',
            'status' => 'borrowed',
            'condition' => 'good',
        ]);

        $response = $this->actingAs($user)->post(route('loans.store'), [
            'item_ids' => [$borrowedItem->id],
            'phone_number' => '081234567890',
            'lecturer_name' => 'Dr. Budi',
            'destination_building' => 'A10 Informatika',
            'destination_room' => 'Ruang 304',
            'purpose' => 'Presentasi Tugas',
            'expected_return_at' => now()->addHours(2)->format('Y-m-d\TH:i'),
        ]);

        $response->assertSessionHasErrors('item_ids');
        $this->assertDatabaseCount('loans', 0);
    }

    public function test_mahasiswa_can_view_active_and_history_loans_in_my_loans(): void
    {
        $user = $this->createMahasiswa();
        $item = Item::create([
            'code' => 'KBL-001',
            'name' => 'Kabel HDMI 5 Meter',
            'status' => 'available',
            'condition' => 'good',
        ]);

        $activeLoan = Loan::create([
            'user_id' => $user->id,
            'loan_code' => 'LN-ACTIVE-001',
            'borrower_id_number' => $user->nim,
            'borrower_name' => $user->name,
            'study_program' => $user->study_program,
            'phone_number' => $user->phone_number,
            'lecturer_name' => 'Pak Kadek',
            'destination_building' => 'A10 Informatika',
            'destination_room' => 'Auditorium',
            'purpose' => 'Kuliah',
            'requested_at' => now(),
            'approved_at' => now(),
            'expected_return_at' => now()->addHours(2),
            'status' => 'borrowed',
        ]);
        $activeLoan->items()->attach($item->id);

        $historyLoan = Loan::create([
            'user_id' => $user->id,
            'loan_code' => 'LN-HIST-001',
            'borrower_id_number' => $user->nim,
            'borrower_name' => $user->name,
            'study_program' => $user->study_program,
            'phone_number' => $user->phone_number,
            'lecturer_name' => 'Bu Berlian',
            'destination_building' => 'A10 Informatika',
            'destination_room' => 'Ruang 1',
            'purpose' => 'Seminar',
            'requested_at' => now()->subDay(),
            'approved_at' => now()->subDay(),
            'expected_return_at' => now()->subDay()->addHours(2),
            'returned_at' => now()->subDay()->addHours(2),
            'status' => 'returned',
            'return_condition' => 'good',
        ]);
        $historyLoan->items()->attach($item->id);

        $response = $this->actingAs($user)->get(route('loans.my'));

        $response->assertStatus(200);
        $response->assertSee('LN-ACTIVE-001');
        $response->assertSee('LN-HIST-001');
    }

    public function test_mahasiswa_can_submit_return_with_valid_photo(): void
    {
        $user = $this->createMahasiswa();
        $item = Item::create([
            'code' => 'PRJ-002',
            'name' => 'Proyektor BenQ',
            'status' => 'borrowed',
            'condition' => 'good',
        ]);

        $loan = Loan::create([
            'user_id' => $user->id,
            'loan_code' => 'LN-RET-001',
            'borrower_id_number' => $user->nim,
            'borrower_name' => $user->name,
            'study_program' => $user->study_program,
            'phone_number' => $user->phone_number,
            'lecturer_name' => 'Pak Kadek',
            'destination_building' => 'A10 Informatika',
            'destination_room' => 'Ruang 304',
            'purpose' => 'Presentasi',
            'requested_at' => now()->subHour(),
            'approved_at' => now()->subHour(),
            'expected_return_at' => now()->addHour(),
            'status' => 'borrowed',
        ]);
        $loan->items()->attach($item->id);

        $photo = UploadedFile::fake()->image('bukti.jpg', 640, 480);

        $response = $this->actingAs($user)->post(route('loans.return.submit', $loan->loan_code), [
            'photo' => $photo,
            'return_notes' => 'Barang lengkap dan normal',
        ]);

        $response->assertRedirect(route('loans.my'));
        $loan->refresh();
        $this->assertEquals('return_pending', $loan->status);
        $this->assertNotNull($loan->return_photo_path);

        $uploadedFilePath = public_path($loan->return_photo_path);
        if (file_exists($uploadedFilePath)) {
            @unlink($uploadedFilePath);
        }
    }

    public function test_other_mahasiswa_cannot_access_another_users_return_form(): void
    {
        $owner = $this->createMahasiswa('owner@unesa.ac.id', '23051214001');
        $other = $this->createMahasiswa('other@unesa.ac.id', '23051214002');

        $loan = Loan::create([
            'user_id' => $owner->id,
            'loan_code' => 'LN-PRIV-001',
            'borrower_id_number' => $owner->nim,
            'borrower_name' => $owner->name,
            'study_program' => $owner->study_program,
            'phone_number' => $owner->phone_number,
            'lecturer_name' => 'Pak Kadek',
            'destination_building' => 'A10 Informatika',
            'destination_room' => 'Ruang 304',
            'purpose' => 'Kuliah',
            'requested_at' => now(),
            'approved_at' => now(),
            'expected_return_at' => now()->addHours(2),
            'status' => 'borrowed',
        ]);

        $this->actingAs($other)
            ->get(route('loans.return', $loan->loan_code))
            ->assertStatus(403);
    }
}
