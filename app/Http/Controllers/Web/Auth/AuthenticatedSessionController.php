<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    // Show login Form
    public function create(): View
    {
        return view('auth.login');
    }

    // Store the login request
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        $user = User::where('username', $credentials['username'])->first();

        if (!$user || $user->status === 0) {
            return back()->withErrors([
                'username' => 'Usuario no encontrado o inactivo',
            ])->onlyInput('username');
        }

        if (!Auth::attempt($credentials, $remember)) {
            return back()->withErrors([
                'username' => 'Las credenciales proporcionadas son incorrectas',
            ])->onlyInput('username');
        }

        // Important security step
        $request->session()->regenerate();

        $user = $request->user();

        return match ($user->role) {
            'system' => redirect()->route('system.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            'seller' => redirect()->route('seller.dashboard'),
            default => abort(403, 'Rol de usuario no reconocido'),
        };
    }

    // Logout
    public function destroy(Request $request): RedirectResponse
    {

        Auth::logout();

        // Destroy session completely
        $request->session()->invalidate();

        // Regenerate CSRF token
        $request->session()->regenerateToken();

        // Redirect to login page
        return redirect()->route('login');
    }
}
