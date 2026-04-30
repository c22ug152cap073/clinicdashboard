<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Exports\StaffExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminStaffController extends Controller
{
    public function index()
    {
        $staff = User::whereIn('role', ['doctor', 'receptionist'])->get();
        return view('dashboard.admin-staff', compact('staff'));
    }

    public function store(Request $request)
    {
        $messages = [
            'login_id.unique' => 'This Login ID is already assigned to another staff member.',
            'email.unique' => 'This Email address is already in use.',
        ];

        $request->validate([
            'name' => 'required|string|max:255',
            'login_id' => 'required|string|unique:users,login_id',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:doctor,receptionist',
            'specialization' => 'required_if:role,doctor|nullable|string|max:255',
        ], $messages);

        User::create([
            'name' => $request->name,
            'login_id' => $request->login_id,
            'email' => $request->email,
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
        
        // Prevent accidental role change for admin if somehow accessed
        if ($user->role === 'admin' && $request->role !== 'admin') {
            return redirect()->back()->with('error', 'Cannot change Administrator role from this panel.');
        }

        $messages = [
            'login_id.unique' => 'This Login ID is already assigned to another user.',
            'email.unique' => 'This Email address is already in use.',
        ];

        $rules = [
            'name' => 'required|string|max:255',
            'login_id' => 'required|string|unique:users,login_id,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:doctor,receptionist,admin',
            'specialization' => 'required_if:role,doctor|nullable|string|max:255',
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'string|min:6';
        }

        $request->validate($rules, $messages);

        $data = [
            'name' => $request->name,
            'login_id' => $request->login_id,
            'email' => $request->email,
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

    /**
     * Export staff to Excel.
     */
    public function exportExcel()
    {
        return Excel::download(new StaffExport(), 'staff_directory_' . now()->format('Y-m-d') . '.xlsx');
    }

    /**
     * Export staff to PDF.
     */
    public function exportPdf()
    {
        $staff = User::whereIn('role', ['doctor', 'receptionist'])->orderBy('role', 'asc')->orderBy('name', 'asc')->get();
        $pdf = Pdf::loadView('dashboard.staff_pdf', compact('staff'));
        
        return $pdf->download('staff_directory_' . now()->format('Y-m-d') . '.pdf');
    }
}
