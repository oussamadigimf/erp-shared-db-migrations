<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

/**
 * Seeds dev/QA users. Priya keeps her existing password if the row already
 * exists (firstOrCreate is non-destructive on the password column). The 5
 * new users get `Welcome@2026` on first insert.
 *
 * All users are pinned to tenant_id=1 and assigned the global "Managing
 * Partner" role within that tenant.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $tenantId = 1;

        // model_has_roles.tenant_id is NOT NULL — every assignment is team-scoped.
        app(PermissionRegistrar::class)->setPermissionsTeamId($tenantId);

        $users = [
            ['email' => 'priya@digimf.com',         'name' => 'Priya',          'password' => 'Priya@2026'],
            ['email' => 'ahmad.orabi@digimf.com',   'name' => 'Ahmad Orabi',    'password' => 'Welcome@2026'],
            ['email' => 'asha@digimf.com',          'name' => 'Asha Kothari',   'password' => 'Welcome@2026'],
            ['email' => 'gouri.suresh@abounaja.com','name' => 'Gouri Suresh',   'password' => 'Welcome@2026'],
            ['email' => 'ismail@digimf.com',        'name' => 'Ismail Khan',    'password' => 'Welcome@2026'],
            ['email' => 'shajahan.syed@digimf.com', 'name' => 'Shajahan Syed',  'password' => 'Welcome@2026'],
        ];

        foreach ($users as $u) {
            $user = User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'name'      => $u['name'],
                    'password'  => $u['password'], // hashed via the User model's 'password' cast
                    'phone'     => null,
                    'tenant_id' => $tenantId,
                ],
            );

            if ($user->email_verified_at === null) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }

            // Idempotent — no-op if already assigned.
            $user->assignRole('Managing Partner');
        }

        // Flush Spatie's cache so assignments are visible to the next request.
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
