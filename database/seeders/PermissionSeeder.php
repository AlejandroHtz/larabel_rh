<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Permission::insert([
            ['name' => 'view-dashboard'],
            ['name' => 'approve-users'],
            ['name' => 'manage-roles'],
            ['name' => 'edit-profile'],
        ]);
    }
}
