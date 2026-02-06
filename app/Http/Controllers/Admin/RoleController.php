<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        return view('admin.roles.index', compact('roles'));
    }

    public function edit(Role $role)
    {
        $permissions = Permission::all()->groupBy('module');
        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        $permissions = Permission::whereIn('id',$request->permissions ?? [])->pluck('id')->toArray();

        if ($role->name === 'admin') {
            $protected = Permission::where('is_protected', true)
                ->pluck('id')
                ->toArray();

            // Forzar que siempre estén
            $permissions = array_unique(
                array_merge($permissions, $protected)
            );
        }
        $role->permissions()->sync($permissions);

    return redirect()
        ->route('admin.roles.index')
        ->with('success', 'Permisos actualizados');
    }
}
