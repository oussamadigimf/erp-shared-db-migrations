<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Seeds the global RBAC role catalog (tenant_id NULL — assignable to users in
 * any tenant). Each role's permission list is curated to match the legacy
 * application's role definitions.
 *
 * Defensive: any permission name a role references is firstOrCreate'd so a
 * role never fails due to a missing catalog entry.
 */
class RolesSeeder extends Seeder
{
    public function run(): void
    {
        // Global role context — Spatie's teams scope applies to assignment
        // records (model_has_roles), not to role rows themselves.
        app(PermissionRegistrar::class)->setPermissionsTeamId(null);

        $roles = [
            ['name' => 'Managing Partner',  'module' => null,  'permissions' => $this->managingPartnerPermissions()],
            ['name' => 'Growth Executive',  'module' => null,  'permissions' => $this->growthExecutivePermissions()],
            ['name' => 'Growth Manager',    'module' => 'CRM', 'permissions' => []],
        ];

        foreach ($roles as $spec) {
            $role = Role::firstOrCreate(
                ['name' => $spec['name'], 'guard_name' => 'web', 'tenant_id' => null],
                ['module' => $spec['module']],
            );

            // Keep module in sync on re-runs (firstOrCreate's second arg is only used on insert).
            if ($role->module !== $spec['module']) {
                $role->module = $spec['module'];
                $role->save();
            }

            // Auto-create any missing permission so syncPermissions never fails.
            foreach ($spec['permissions'] as $permName) {
                Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
            }

            $role->syncPermissions($spec['permissions']);
        }
    }

    /**
     * @return array<int, string>
     */
    private function managingPartnerPermissions(): array
    {
        return [
            // CORE — RBAC
            'full-access-users', 'browse-users', 'create-users', 'edit-users', 'delete-users',
            'full-access-roles', 'browse-roles', 'create-roles', 'edit-roles', 'delete-roles',
            'full-access-permissions', 'browse-permissions', 'create-permissions', 'edit-permissions', 'delete-permissions',
            'full-access-audits', 'browse-audits', 'create-audits', 'edit-audits', 'delete-audits',
            'full-access-proposals', 'browse-proposals', 'create-proposals', 'edit-proposals', 'delete-proposals',

            // Module gates
            'access-core-module', 'access-accounts-module', 'access-ip-module', 'access-chat-module',
            'access-crm-module', 'access-human-resource-module', 'access-mail-module',
            'access-watch-module', // explicitly added per user request — fills the gap in the legacy JSON

            // IP SYSTEM
            'full-access-industries', 'browse-industries', 'create-industries', 'edit-industries', 'delete-industries',
            'menu-access',
            'full-access-nice-classifications', 'browse-nice-classifications', 'create-nice-classifications', 'edit-nice-classifications', 'delete-nice-classifications',
            'ai-access', 'ai-ip-summary-access',

            // CORE — approvals/flows/lookups
            'full-access-approvals', 'browse-approvals', 'create-approvals', 'edit-approvals', 'delete-approvals',
            'full-access-flows', 'browse-flows', 'create-flows', 'edit-flows', 'delete-flows',
            'full-access-countries', 'browse-countries', 'create-countries', 'edit-countries', 'delete-countries',
            'full-access-currencies', 'browse-currencies', 'create-currencies', 'edit-currencies', 'delete-currencies',
            'full-access-categories', 'browse-categories', 'create-categories', 'edit-categories', 'delete-categories',
            'full-access-charges', 'browse-charges', 'create-charges', 'edit-charges', 'delete-charges',
            'full-access-email-templates', 'browse-email-templates', 'create-email-templates', 'edit-email-templates', 'delete-email-templates',
            'full-access-country-groups', 'browse-country-groups', 'create-country-groups', 'edit-country-groups', 'delete-country-groups',
            'full-access-service-templates', 'browse-service-templates', 'create-service-templates', 'edit-service-templates', 'delete-service-templates',
            'browse-timezones',
            'import-charges', 'import-service-templates',
            'full-access-settings', 'browse-settings', 'create-settings', 'edit-settings', 'delete-settings',
            'full-access-charge-discounts', 'browse-charge-discounts', 'create-charge-discounts', 'edit-charge-discounts', 'delete-charge-discounts',
            'duplicate-charges', 'share-charges', 'send-charge-shares', 'view-charge-shares',
            'full-access-cities', 'browse-cities', 'create-cities', 'edit-cities', 'delete-cities',
            'access-charge-shares',
            'select-preferred-agent', 'manage-soc',
            'approve-charges', 'revoke-charge-approval',

            // CRM
            'full-access-parties', 'browse-parties', 'create-parties', 'edit-parties', 'delete-parties',
            'full-access-companies', 'browse-companies', 'create-companies', 'edit-companies', 'delete-companies',
            'full-access-customer-notes', 'browse-customer-notes', 'create-customer-notes', 'edit-customer-notes', 'delete-customer-notes',
            'full-access-customer-leads', 'browse-customer-leads', 'create-customer-leads', 'edit-customer-leads', 'delete-customer-leads',
            'full-access-customer-deals', 'browse-customer-deals', 'create-customer-deals', 'edit-customer-deals', 'delete-customer-deals',
            'full-access-folders', 'browse-folders', 'create-folders', 'edit-folders', 'delete-folders',
            'full-access-folder-attachments', 'browse-folder-attachments', 'create-folder-attachments', 'edit-folder-attachments', 'delete-folder-attachments',
            'full-access-departments', 'browse-departments', 'create-departments', 'edit-departments', 'delete-departments',
            'full-access-conversations', 'browse-conversations', 'create-conversations', 'edit-conversations', 'delete-conversations',
            'browse-proposal-settings', 'edit-proposal-settings',
            'browse-client-settings', 'edit-client-settings',
            'browse-agent-performance-reports', 'browse-customer-deals-reports', 'browse-customer-leads-reports',
            'browse-customer-insights-reports', 'browse-proposals-reports', 'browse-team-performance-reports',
            'approve-proposals', 'send-proposals',
            'convert-customer-leads',
            'download-folder-attachments',
            'associate-parties', 'associate-addresses-parties',
            'delete-party-documents',

            // HUMAN RESOURCE
            'full-access-employees', 'browse-employees', 'create-employees', 'edit-employees', 'delete-employees',
            'full-access-hr-departments', 'browse-hr-departments', 'create-hr-departments', 'edit-hr-departments', 'delete-hr-departments',
            'full-access-positions', 'browse-positions', 'create-positions', 'edit-positions', 'delete-positions',
            'browse-org-chart',

            // ACCOUNTS
            'full-access-branches', 'browse-branches', 'create-branches', 'edit-branches', 'delete-branches',
            'full-access-banks', 'browse-banks', 'create-banks', 'edit-banks', 'delete-banks',
            'full-access-bank-accounts', 'browse-bank-accounts', 'create-bank-accounts', 'edit-bank-accounts', 'delete-bank-accounts',
            'full-access-classifications', 'browse-classifications', 'create-classifications', 'edit-classifications', 'delete-classifications',
            'full-access-chart-of-accounts', 'browse-chart-of-accounts', 'create-chart-of-accounts', 'edit-chart-of-accounts', 'delete-chart-of-accounts',
            'full-access-ledgers', 'browse-ledgers', 'create-ledgers', 'edit-ledgers', 'delete-ledgers',
            'full-access-journals', 'browse-journals', 'create-journals', 'edit-journals', 'delete-journals',
            'full-access-transactions', 'browse-transactions', 'create-transactions', 'edit-transactions', 'delete-transactions',
            'full-access-account-types', 'browse-account-types', 'create-account-types', 'edit-account-types', 'delete-account-types',
            'full-access-general-ledgers', 'browse-general-ledgers', 'create-general-ledgers', 'edit-general-ledgers', 'delete-general-ledgers',
            'full-access-general-journals', 'browse-general-journals', 'create-general-journals', 'edit-general-journals', 'delete-general-journals',
            'full-access-journal-entries', 'browse-journal-entries', 'create-journal-entries', 'edit-journal-entries', 'delete-journal-entries',
            'full-access-tiers', 'browse-tiers', 'create-tiers', 'edit-tiers', 'delete-tiers',
            'full-access-accounting-profiles', 'browse-accounting-profiles', 'create-accounting-profiles', 'edit-accounting-profiles', 'delete-accounting-profiles',
        ];
    }

    /**
     * @return array<int, string>
     */
    private function growthExecutivePermissions(): array
    {
        return [
            // Users / proposals — subset
            'full-access-users', 'browse-users',
            'full-access-proposals', 'browse-proposals', 'create-proposals', 'edit-proposals',

            // Module gates (no accounts, no watch)
            'access-core-module', 'access-ip-module', 'access-chat-module',
            'access-crm-module', 'access-human-resource-module', 'access-mail-module',

            // IP SYSTEM
            'full-access-industries', 'browse-industries', 'create-industries', 'edit-industries', 'delete-industries',
            'menu-access',
            'full-access-nice-classifications', 'browse-nice-classifications', 'create-nice-classifications', 'edit-nice-classifications', 'delete-nice-classifications',

            // CORE — flows/lookups (no delete on most)
            'full-access-flows', 'browse-flows', 'create-flows',
            'full-access-countries', 'browse-countries', 'create-countries', 'edit-countries',
            'full-access-currencies', 'browse-currencies', 'create-currencies', 'edit-currencies',
            'full-access-categories', 'browse-categories', 'create-categories', 'edit-categories',
            'full-access-charges', 'browse-charges',
            'full-access-email-templates', 'browse-email-templates', 'create-email-templates', 'edit-email-templates',
            'full-access-country-groups', 'browse-country-groups', 'create-country-groups', 'edit-country-groups',
            'full-access-service-templates', 'browse-service-templates', 'create-service-templates', 'edit-service-templates',
            'browse-timezones',
            'import-service-templates',
            'full-access-settings', 'browse-settings',
            'associate-parties', 'associate-addresses-parties',

            // CRM
            'full-access-parties', 'browse-parties', 'create-parties', 'edit-parties',
            'full-access-companies', 'browse-companies', 'create-companies', 'edit-companies',
            'full-access-customer-notes', 'browse-customer-notes', 'create-customer-notes', 'edit-customer-notes',
            'full-access-customer-leads', 'browse-customer-leads', 'create-customer-leads', 'edit-customer-leads',
            'full-access-customer-deals', 'browse-customer-deals', 'create-customer-deals', 'edit-customer-deals',
            'full-access-folders', 'browse-folders', 'create-folders', 'edit-folders',
            'full-access-folder-attachments', 'browse-folder-attachments', 'create-folder-attachments', 'edit-folder-attachments',
            'full-access-departments', 'browse-departments', 'create-departments', 'edit-departments',
            'full-access-conversations', 'browse-conversations', 'create-conversations', 'edit-conversations',
            'browse-proposal-settings', 'edit-proposal-settings',
            'browse-client-settings', 'edit-client-settings',
            'browse-agent-performance-reports', 'browse-customer-deals-reports', 'browse-customer-leads-reports',
            'browse-customer-insights-reports', 'browse-proposals-reports', 'browse-team-performance-reports',
            'send-proposals',
            'convert-customer-leads',
            'download-folder-attachments',
        ];
    }
}
