<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $empleado = Role::firstOrCreate(['name' => 'empleado']);

        $admin->permissions()->sync(Permission::all()->pluck('id'));
        $empleado->permissions()->sync(
            Permission::whereIn('name', ['view-dashboard', 'edit-profile'])->pluck('id')
        );
    }
}
