<?php

namespace Tests\Unit;

use App\Models\Loan;
use Tests\TestCase;

class LoanModelTest extends TestCase
{
    public function test_is_overdue_returns_true_when_borrowed_and_past_expected_return(): void
    {
        $loan = new Loan([
            'status' => 'borrowed',
            'expected_return_at' => now()->subMinute(),
        ]);

        $this->assertTrue($loan->isOverdue());
    }

    public function test_is_overdue_returns_false_when_not_past_expected_return(): void
    {
        $loan = new Loan([
            'status' => 'borrowed',
            'expected_return_at' => now()->addHour(),
        ]);

        $this->assertFalse($loan->isOverdue());
    }

    public function test_is_overdue_returns_false_when_status_is_returned_or_pending(): void
    {
        $returnedLoan = new Loan([
            'status' => 'returned',
            'expected_return_at' => now()->subHour(),
        ]);

        $pendingLoan = new Loan([
            'status' => 'pending',
            'expected_return_at' => now()->subHour(),
        ]);

        $this->assertFalse($returnedLoan->isOverdue());
        $this->assertFalse($pendingLoan->isOverdue());
    }

    public function test_whatsapp_url_normalizes_local_phone_number_to_62(): void
    {
        $loan = new Loan([
            'phone_number' => '0812-3456-7890',
            'borrower_name' => 'Farrel Kevin',
            'loan_code' => 'LN-20261204-TEST',
            'destination_room' => 'Ruang 304',
            'expected_return_at' => now(),
        ]);
        $loan->setRelation('items', collect([(object) ['name' => 'Proyektor Epson']]));

        $url = $loan->whatsapp_url;

        $this->assertNotNull($url);
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', $url);
    }

    public function test_whatsapp_url_returns_null_when_phone_is_empty(): void
    {
        $loan = new Loan([
            'phone_number' => '',
        ]);

        $this->assertNull($loan->whatsapp_url);
    }
}
