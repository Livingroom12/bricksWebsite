<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(string $role)
    {
        return view('auth.login', compact('role'));
    }

    private function attempt(Request $request, string $role)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);

        // role pan check thay che: driver admin ma, admin driver ma login nai kari sake
        if (Auth::attempt($data + ['role' => $role], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route($role . '.dashboard');
        }
        return back()->withErrors(['email' => 'Email athva password khotu che.'])->onlyInput('email');
    }

    public function adminLogin(Request $request)  { return $this->attempt($request, 'admin'); }
    public function driverLogin(Request $request) { return $this->attempt($request, 'driver'); }

    public function logout(Request $request)
    {
        $role = Auth::user()?->role ?? 'admin';
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route($role . '.login');
    }
}
