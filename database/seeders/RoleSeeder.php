<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $rh    = Role::firstOrCreate(['name' => 'rh']);
        $user  = Role::firstOrCreate(['name' => 'user']);

        $admin->permissions()->sync(
            Permission::pluck('id')
        );

        $rh->permissions()->sync(
            Permission::whereIn('name', [
                'view-users',
                'approve-users',
                'view-employees',
                'edit-employees',
                'approve-vacations',
            ])->pluck('id')
        );

        $user->permissions()->sync(
            Permission::whereIn('name', [
                'view-dashboard',
                'request-vacations',
            ])->pluck('id')
        );
    }
}
