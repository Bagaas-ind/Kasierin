<?php

namespace Tests\\Feature;

use App\\Models\\User;
use Illuminate\\Foundation\\Testing\\RefreshDatabase;
use Tests\\TestCase;

class BackupAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_backup_routes_remain_disabled_until_tenant_safe_backup_is_available(): void
    {
        $owner = User::create([
            'name' => 'Owner Backup Test',
            'email' => 'owner-backup@example.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
            'is_active' => true,
        ]);

        $this->actingAs($owner)->get('/backups')->assertNotFound();
        $this->actingAs($owner)->post('/backups')->assertNotFound();
        $this->actingAs($owner)->post('/backups/restore')->assertNotFound();
    }
}
