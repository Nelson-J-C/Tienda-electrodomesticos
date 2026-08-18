<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SellerController extends Controller
{
    // Profile
    public function profile(): View
    {
        $user = User::findOrFail(Auth::id());
        return view('seller.partials.profile', compact('user'));
    }
    // Profile Edit
    public function profileEdit(string $idEncrypted): View
    {
        $id = Crypt::decryptString($idEncrypted);
        $user = User::findOrFail($id);
        return view('seller.partials.profile-edit', compact('user'));
    }
    // Profile Update
    public function profileUpdate(Request $request, string $idEncrypted): RedirectResponse
    {
        $id = Crypt::decryptString($idEncrypted);
        $user = User::findOrFail($id);

        $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'username'  => ['required', 'string', 'max:50', 'unique:users,username,' . $user->id],
            'phone'     => ['nullable', 'string', 'max:20'],
            'email'     => ['required', 'email', 'max:191', 'unique:users,email,' . $user->id],
            'password'  => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name      = $request->name;
        $user->last_name = $request->last_name;
        $user->username  = $request->username;
        $user->phone     = $request->phone;
        $user->email     = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()
            ->route('seller.profile')
            ->with('success', 'Perfil actualizado correctamente.');
    }

    // Dashboard
    public function index(): View
    {
        return view('seller.dashboard');
    }

    // Categories
    public function categories(): View
    {
        $categories = Category::all();
        return view('seller.partials.categories', compact('categories'));
    }
}
