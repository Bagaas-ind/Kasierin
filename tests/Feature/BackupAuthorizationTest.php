<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BackupAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_cannot_open_backup_management(): void
    {
        $cashier = User::create([
            'name' => 'Kasir Backup Test',
            'email' => 'cashier-backup@example.com',
            'password' => bcrypt('password'),
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $this->actingAs($cashier)->get(route('backups.index'))->assertForbidden();
        $this->actingAs($cashier)->post(route('backups.create'))->assertForbidden();
    }

    public function test_owner_can_open_backup_management_page(): void
    {
        $owner = User::create([
            'name' => 'Owner Backup Test',
            'email' => 'owner-backup@example.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->actingAs($owner)->get(route('backups.index'))->assertOk();
    }

    public function test_restore_rejects_file_without_kasierin_backup_signature(): void
    {
        $owner = User::create([
            'name' => 'Owner Restore Test',
            'email' => 'owner-restore@example.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
            'is_active' => true,
        ]);

        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('invalid.sql', 'DROP TABLE users;');

        $this->actingAs($owner)->post(route('backups.restore'), [
            'backup_file' => $file,
            'confirmation' => 'RESTORE',
        ])->assertSessionHasErrors('backup_file');
    }
}
