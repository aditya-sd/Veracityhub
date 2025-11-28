<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionsTableSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            // From the matrix
            'view.dashboard',
            'users.invite',            // Invite/Remove Users
            'users.remove',
            'roles.edit',              // Edit Roles & Permissions
            'apikey.create',           // Create / Revoke API Keys
            'apikey.revoke',
            'product.rules.edit',      // Edit Product Settings / Rules
            'ftp.manage',              // Manage FTP / Upload Settings
            'api.logs.view',           // View API Logs
            'billing.edit',            // Edit Billing / Payment Info
            'reports.download',        // Download Reports
            'webhooks.configure',      // Configure Webhooks & Callbacks
            'auditlogs.access',        // Access Compliance / Audit Logs
            'billing.invoices.view',   // View Invoices & Payment History
            'branding.customize',      // Customize Branding (white-label)
            'security.2fa.manage',     // 2FA & Security Settings (Org-level)

            // Helpful granular “view.*” (used for Analyst/Read-Only scopes)
            'usage.view',
            'analytics.view',
            'rules.view',
            'billing.view',
            'projects.view',
            'apikey.view',
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }
    }
}
