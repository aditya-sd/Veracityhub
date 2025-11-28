<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\{Permission, Role};
use Spatie\Permission\PermissionRegistrar;

class RolesTableSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Helper to fetch many permissions by name
        $can = fn(array $names) => Permission::whereIn('name', $names)->get();

        // ----- Master Admin (Super Admin)
        $master = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $master->syncPermissions(Permission::all()); // full access per matrix

        // ----- Admin (Org Admin)
        $admin = Role::firstOrCreate(['name' => 'Org Admin', 'guard_name' => 'web']);
        $admin->syncPermissions($can([
            'view.dashboard','usage.view','analytics.view','projects.view',
            'users.invite','users.remove',
            'roles.edit',                     // can edit roles (except Master Admin removal handled in app logic)
            'apikey.create','apikey.revoke','apikey.view',
            'product.rules.edit','rules.view',
            'ftp.manage',
            'api.logs.view',
            'billing.edit','billing.view','billing.invoices.view',
            'reports.download',
            'webhooks.configure',
            'auditlogs.access',
            'branding.customize',
            'security.2fa.manage',
        ]));

        // ----- Developer
        $dev = Role::firstOrCreate(['name' => 'Developer', 'guard_name' => 'web']);
        $dev->syncPermissions($can([
            'view.dashboard','usage.view','analytics.view','projects.view',
            'apikey.create','apikey.revoke','apikey.view',
            'product.rules.edit','rules.view',
            'ftp.manage',
            'api.logs.view',
            'reports.download',
            'webhooks.configure',
            // No user management or billing per matrix
        ]));

        // ----- Analyst (read & export analytics/audit, no edits)
        $analyst = Role::firstOrCreate(['name' => 'Analyst', 'guard_name' => 'web']);
        $analyst->syncPermissions($can([
            'view.dashboard','usage.view','analytics.view','projects.view',
            'api.logs.view','reports.download','auditlogs.access','billing.invoices.view',
            'apikey.view','rules.view',
        ]));

        // ----- Read-Only (widest read, zero write)
        $readonly = Role::firstOrCreate(['name' => 'Read-Only', 'guard_name' => 'web']);
        $readonly->syncPermissions($can([
            'view.dashboard','usage.view','analytics.view','projects.view',
            'api.logs.view','billing.invoices.view','apikey.view','rules.view',
        ]));
    }
}
