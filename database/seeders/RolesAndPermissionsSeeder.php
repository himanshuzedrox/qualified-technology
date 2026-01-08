<?php

namespace Database\Seeders;

use App\Enums\Permission;
use App\Enums\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Permission as SpatiePermission;
use Spatie\Permission\Models\Role as SpatieRole;

class RolesAndPermissionsSeeder extends Seeder
{
    use WithoutModelEvents;

    protected Collection $roles;

    protected Collection $superAdminPermissions;

    protected Collection $itemsPermissions;

    public function run()
    {
        $this->createRoles();
        $this->createPermissions();
        $this->assignPermissionsToRoles();
    }

    protected function createRoles()
    {
        $this->roles = \collect([
            Role::SUPER_ADMIN->value => SpatieRole::create(['name' => Role::SUPER_ADMIN]),
            Role::ADMIN->value => SpatieRole::create(['name' => Role::ADMIN]),
            Role::USER->value => SpatieRole::create(['name' => Role::USER]),
        ]);
    }

    protected function createPermissions()
    {
        $this->superAdminPermissions = \collect([
            SpatiePermission::create(['name' => Permission::ACCESS_ADMIN]),
        ]);

        $this->itemsPermissions = \collect([
            SpatiePermission::create(['name' => Permission::CREATE_ITEMS]),
            SpatiePermission::create(['name' => Permission::VIEW_ITEMS]),
            SpatiePermission::create(['name' => Permission::EDIT_ITEMS]),
            SpatiePermission::create(['name' => Permission::UPDATE_ITEMS]),
            SpatiePermission::create(['name' => Permission::DELETE_ITEMS]),
        ]);
    }

    protected function assignPermissionsToRoles()
    {
        $this->roles->get(Role::SUPER_ADMIN->value)->givePermissionTo($this->superAdminPermissions);
        $this->roles->get(Role::SUPER_ADMIN->value)->givePermissionTo($this->itemsPermissions);

        $this->roles->get(Role::ADMIN->value)->givePermissionTo($this->itemsPermissions);

        $this->roles->get(Role::USER->value)->givePermissionTo($this->itemsPermissions);
    }
}
