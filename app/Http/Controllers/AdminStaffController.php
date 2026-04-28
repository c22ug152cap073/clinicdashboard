<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminStaffController extends Controller
{
    public function index()
    {
        $staff = User::whereIn('role', ['doctor', 'receptionist'])->get();
        return view('dashboard.admin-staff', compact('staff'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'login_id' => 'required|string|unique:users,login_id',
            'password' => 'required|string|min:6',
            'role' => 'required|in:doctor,receptionist',
            'specialization' => 'required_if:role,doctor|nullable|string|max:255',
        ]);

        User::create([
            'name' => $request->name,
            'login_id' => $request->login_id,
            'email' => $request->login_id . '@clinic.com', // Placeholder email
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'specialization' => $request->specialization,
            'is_available' => $request->role === 'doctor' ? true : false,
        ]);

        return redirect()->back()->with('status', 'New staff member added: ' . $request->name . ' (' . ucfirst($request->role) . ')');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $rules = [
            'name' => 'required|string|max:255',
            'login_id' => 'required|string|unique:users,login_id,' . $id,
            'role' => 'required|in:doctor,receptionist',
            'specialization' => 'required_if:role,doctor|nullable|string|max:255',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'string|min:6';
        }

        $request->validate($rules);

        $data = [
            'name' => $request->name,
            'login_id' => $request->login_id,
            'role' => $request->role,
            'specialization' => $request->role === 'doctor' ? $request->specialization : null,
            'is_available' => $request->role === 'doctor' ? ($user->is_available ?? true) : false,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->back()->with('status', 'Staff credentials updated for ' . $user->name);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Cannot delete admin account.');
        }
        $user->delete();
        return redirect()->back()->with('status', 'Staff member removed successfully.');
    }
}
