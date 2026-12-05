<?php

namespace Tests\Unit;

use App\Models\User;
use Filament\Panel;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    public function test_admin_can_access_filament_panel(): void
    {
        $admin = new User(['role' => 'admin']);
        $panel = $this->createMock(Panel::class);

        $this->assertTrue($admin->canAccessPanel($panel));
    }

    public function test_mahasiswa_cannot_access_filament_panel(): void
    {
        $mahasiswa = new User(['role' => 'mahasiswa']);
        $panel = $this->createMock(Panel::class);

        $this->assertFalse($mahasiswa->canAccessPanel($panel));
    }
}
