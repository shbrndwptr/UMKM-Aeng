<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function adminLogin()
    {
        return beView('auth.login');
    }

    public function adminAuth(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        if (Auth::guard('web')->attempt($validated, $request->filled('remember_me'))) {
            $request->session()->regenerate();

            return redirectTo('dashboard', 'success', tr('welcome', replace: ['name' => auth('web')->user()->name]));
        }

        return back()
            ->withInput($request->only('username'))
            ->withErrors(['username' => tr('login_failed')]);
    }

    public function umkmLogin()
    {
        return beView('umkm.auth.login');
    }

    public function umkmAuth(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        if (Auth::guard('umkm')->attempt($validated, $request->filled('remember_me'))) {
            $request->session()->regenerate();

            return redirectTo('dashboard', 'success', tr('welcome', replace: ['name' => auth('web')->user()->name]));
        }

        return back()
            ->withInput($request->only('username'))
            ->with('error', tr('login_failed'));
    }

    public function logout(Request $request)
    {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirectTo('admin.login');
    }
}
