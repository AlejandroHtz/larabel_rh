<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'Usuarios' => [
                'view-users',
                'approve-users',
            ],
            'Roles y permisos' => [
                'manage-roles',
            ],
            'Empleados' => [
                'view-employees',
                'create-employees',
                'edit-employees',
            ],
        ];

        foreach ($permissions as $module => $items) {
            foreach ($items as $permission) {
                Permission::updateOrCreate(
                    ['name' => $permission],
                    ['module' => $module]
                );
            }
        }
        /*
         $permissions = [
            'view-dashboard',

            'view-users',
            'approve-users',
            'manage-users',

            'view-employees',
            'create-employees',
            'edit-employees',

            'view-vacations',
            'request-vacations',
            'approve-vacations',

            'manage-roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission
            ]);
        } */

    }
}
