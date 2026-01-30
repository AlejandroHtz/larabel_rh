<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Models\User;
use App\Models\Role;
use App\Models\Employee;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => redirect()->route('login'));

/*
|--------------------------------------------------------------------------
| Pending approval
|--------------------------------------------------------------------------
*/

Route::view('/pending', 'auth.pending')
    ->middleware(['auth', 'not_approved'])
    ->name('pending');

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'approved', 'permission:view-dashboard'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'approved', 'permission:edit-profile'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Admin - Users
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'permission:approve-users'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/{user}/approve', [AdminUserController::class, 'approveForm'])
            ->name('users.approve.form');    
        
        Route::post('/users/{user}/approve', [AdminUserController::class, 'approve'])
            ->name('users.approve');

        
    });

/*
|--------------------------------------------------------------------------
| Admin - Roles
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'permission:manage-roles'])
    ->prefix('admin')
    ->group(function () {

        Route::put('/roles/{role}', function (Role $role) {
            $role->permissions()->sync(request('permissions', []));
            return back();
        })->name('admin.roles.update');
    });

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
