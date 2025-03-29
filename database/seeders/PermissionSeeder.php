<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->storePermissions($this->getAdminPermissions(), 'admin');
    }

    protected function storePermissions(array $groups, string $guard_name): void
    {
        foreach ($groups as $group_name => $permissions) {
            foreach ($permissions as $permission) {
                $permission['group_name'] = $group_name;
                $permission['guard_name'] = $guard_name;
                Permission::create($permission);
            }
        }
    }

    protected function getAdminPermissions(): array
    {
        return [
            'Admin' => [
                ['name' => 'admins.view', 'display_name' => 'View'],
                ['name' => 'admins.add', 'display_name' => 'Add'],
                ['name' => 'admins.edit', 'display_name' => 'Edit'],
                ['name' => 'admins.delete', 'display_name' => 'Delete'],
            ],
            'Role' => [
                ['name' => 'roles.view', 'display_name' => 'View'],
                ['name' => 'roles.add', 'display_name' => 'Add'],
                ['name' => 'roles.edit', 'display_name' => 'Edit'],
                ['name' => 'roles.delete', 'display_name' => 'Delete'],
            ],
        ];
    }
}
