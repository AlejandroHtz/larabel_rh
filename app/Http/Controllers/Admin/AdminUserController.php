<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Employee;
use App\Mail\UserApprovedMail;
use Illuminate\Support\Facades\Mail;

class AdminUserController extends Controller
{
    //
    public function index()
    {
        // dd('ENTRÉ AL CONTROLADOR', User::all());
        $users = User::where('status', 'pending')->get();
        return view('admin.users.index', compact('users'));
    }

        public function approveForm(User $user)
    {
         $supervisors = User::where('status', 'approved')
        ->whereHas('employee')
        ->get();

        return view('admin.users.approve', compact('user', 'supervisors'));
    }

    public function approve(Request $request, User $user)
    {
         
        $data = $request->validate([
            'employee_number' => 'required|unique:employees,employee_number',
            'area'            => 'required|string',
            'position'        => 'required|string',
            'phone'           => 'nullable|string',
            'hire_date'       => 'required|date',
            'birth_date'      => 'required|date',
            'sex'             => 'required|in:M,F',
            'supervisor_id'   => 'nullable|exists:users,id',
        ]);
      

        Employee::create([
            'user_id'         => $user->id,
            'employee_number' => $data['employee_number'],
            'area'            => $data['area'],
            'position'        => $data['position'],
            'phone'           => $data['phone'] ?? null,
            'hire_date'       => $data['hire_date'],
            'birth_date'       => $data['birth_date'],
            'sex'             => $data['sex'],
            'supervisor_id'   => $data['supervisor_id'] ?? null,
            'approved_by'     => auth()->id(),
        ]);

        

        $user->update([
        'status' => 'approved',
        ]);

        $user->roles()->sync([2]);

        Mail::to($user->email)->send(new UserApprovedMail($user));

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Usuario aprobado correctamente');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'roles' => ['array'],
        ]);

        $user->roles()->sync($request->roles ?? []);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Roles actualizados');
    }
    
}
