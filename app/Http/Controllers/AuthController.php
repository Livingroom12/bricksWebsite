<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class AuthController extends Controller
{
    public function showLogin(string $role)
    {
        return view('auth.login', compact('role'));
    }

    private function attempt(Request $request, string $role)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);
        $remember = $request->boolean('remember');

        if ($role === 'driver') {
            $user = User::where('email', $data['email'])->where('role', 'driver')->first();

            // Crypt thi store che, etle decrypt kari ne compare karo
            if ($user && $this->driverPasswordMatches($user, $data['password'])) {
                Auth::login($user, $remember);
                $request->session()->regenerate();
                return redirect()->route('driver.dashboard');
            }
        } else {
            // admin: Hash vadu password, normal attempt
            if (Auth::attempt($data + ['role' => 'admin'], $remember)) {
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
    }

    private function driverPasswordMatches(User $user, string $input): bool
    {
        try {
            $plain = Crypt::decryptString($user->password);
        } catch (\Throwable $e) {
            return false; // junu bcrypt/invalid password
        }

        return hash_equals($plain, $input);
    }

    public function adminLogin(Request $request)
    {
        return $this->attempt($request, 'admin');
    }
    public function driverLogin(Request $request)
    {
        return $this->attempt($request, 'driver');
    }

    public function logout(Request $request)
    {
        $role = Auth::user()?->role ?? 'admin';
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route($role . '.login');
    }
}
