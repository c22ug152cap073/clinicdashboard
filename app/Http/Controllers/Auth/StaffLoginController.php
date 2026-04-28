<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StaffLoginController extends Controller
{
    public function showAdminLogin(): View
    {
        return view('auth.login-admin');
    }

    public function showDoctorLogin(): View
    {
        return view('auth.login-doctor');
    }

    public function showReceptionistLogin(): View
    {
        return view('auth.login-receptionist');
    }

    public function loginAdmin(Request $request): RedirectResponse
    {
        return $this->attemptLogin($request, 'admin');
    }

    public function loginDoctor(Request $request): RedirectResponse
    {
        return $this->attemptLogin($request, 'doctor');
    }

    public function loginReceptionist(Request $request): RedirectResponse
    {
        return $this->attemptLogin($request, 'receptionist');
    }

    protected function attemptLogin(Request $request, string $expectedRole): RedirectResponse
    {
        $credentials = $request->validate([
            'login_id' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()
            ->where('login_id', $credentials['login_id'])
            ->where('role', $expectedRole)
            ->first();

        try {
            if (! $user || ! Hash::check($credentials['password'], $user->password)) {
                return back()
                    ->withErrors(['login_id' => 'Invalid login ID or password.'])
                    ->onlyInput('login_id');
            }
        } catch (\RuntimeException $e) {
            // Handle cases where the DB password is not a valid Bcrypt hash
            return back()
                ->withErrors(['login_id' => 'System Error: This user account has an invalid password format. Please contact Admin.'])
                ->onlyInput('login_id');
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        return redirect()->intended(match ($expectedRole) {
            'admin' => route('admin.dashboard'),
            'doctor' => route('doctor.dashboard'),
            default => route('receptionist.dashboard'),
        });
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
