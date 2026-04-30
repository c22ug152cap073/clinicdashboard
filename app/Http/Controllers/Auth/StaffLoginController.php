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

    public function showStaffLogin(): View
    {
        return view('auth.login-staff');
    }

    public function loginAdmin(Request $request): RedirectResponse
    {
        return $this->attemptLogin($request, ['admin'], 'admin.dashboard');
    }

    public function loginStaff(Request $request): RedirectResponse
    {
        // Allow staff roles AND admin for unified staff login
        return $this->attemptLogin($request, ['doctor', 'receptionist', 'admin'], null);
    }

    /**
     * @param array<string> $allowedRoles
     */
    protected function attemptLogin(Request $request, array $allowedRoles, ?string $defaultRoute): RedirectResponse
    {
        $credentials = $request->validate([
            'login_id' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()
            ->where('login_id', $credentials['login_id'])
            ->whereIn('role', $allowedRoles)
            ->first();

        try {
            if (! $user || ! Hash::check($credentials['password'], $user->password)) {
                return back()
                    ->withErrors(['login_id' => 'Invalid login ID or password.'])
                    ->onlyInput('login_id');
            }
        } catch (\RuntimeException $e) {
            return back()
                ->withErrors(['login_id' => 'System Error: This user account has an invalid password format. Please contact Admin.'])
                ->onlyInput('login_id');
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        if ($defaultRoute) {
            return redirect()->intended(route($defaultRoute));
        }

        // Dynamic redirection for unified staff login
        $targetRoute = match ($user->role) {
            'doctor' => 'doctor.dashboard',
            'receptionist' => 'receptionist.dashboard',
            'admin' => 'admin.dashboard', // Should not happen here due to whereIn
            default => 'home',
        };

        return redirect()->intended(route($targetRoute));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
