<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

/**
 * Entry point — seeds the RBAC catalog + global roles + dev users.
 * Idempotent: re-runs are safe.
 *
 * To start fresh, manually truncate via tinker BEFORE running db:seed.
 * (Intentionally NOT automated here so prod data can never be wiped by
 * accidentally running `php artisan db:seed`.)
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RolesSeeder::class,
            UserSeeder::class,
        ]);

        // Spatie caches the registry (default 24h) — flush after seeding so
        // running services pick up the new data on their next request.
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
