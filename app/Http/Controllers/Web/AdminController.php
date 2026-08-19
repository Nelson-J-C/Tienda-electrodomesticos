<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    // Profile
    public function profile(): View
    {
        $user = User::findOrFail(Auth::id());
        return view('admin.partials.profile', compact('user'));
    }

    // Profile edit
    public function profileEdit(string $idEncrypted): View
    {
        $id = Crypt::decryptString($idEncrypted);
        $user = User::findOrFail($id);
        return view('admin.partials.profile-edit', compact('user'));
    }
    // Profile update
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
            ->route('admin.profile')
            ->with('success', 'Perfil actualizado correctamente.');
    }

    // Dashboard
    public function index(): View
    {
        session()->put(['viewRoute' => 'admin']);
        return view('admin.dashboard');
    }

    // Categories
    public function categories(): View
    {
        $categories = Category::all();
        return view('admin.partials.categories', compact('categories'));
    }

    // =======================================================================================
    // User Create
    public function userCreate(): View
    {
        return view('admin.partials.user-create');
    }
    // User Store
    public function userStore(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'status' => 'required|boolean',
            'role' => [
                'required',
                'string',
                Rule::in(['admin', 'seller'])
            ],
            'salary_type' => [
                'required',
                'string',
                Rule::in(['none', 'monthly', 'daily'])
            ],
            'salary_amount' => 'nullable|numeric|min:0|max:999999.99',
        ]);


        try {
            $user = User::create([
                'name' => $request->name,
                'last_name' => $request->last_name,
                'phone' => $request->phone,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'status' => (bool) $request->status,
                'role' => $request->role,
                'salary_type' => $request->salary_type,
                'salary_amount' => $request->salary_type !== 'none'
                    ? $request->salary_amount
                    : null
            ]);

            if (!$user) {
                return redirect()
                    ->back()
                    ->withInput($request->except('password', 'password_confirmation'))
                    ->with('error', 'Ocurrió un error al crear el usuario. Intenta nuevamente.');
            }
            return redirect()
                ->route('admin.users')
                ->with('success', 'Usuario creado correctamente.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Error al crear el usuario: ' . $e->getMessage());
        }
    }

    // User View
    public function userView(string $idEncrypted): View
    {
        $id = Crypt::decryptString($idEncrypted);
        $user = User::findOrFail($id);
        return view('admin.partials.user-view', compact('user'));
    }

    // List users
    private function listUsers(string $status, string $role): Collection
    {
        if ($status !== '') {
            return match ($status) {
                'active' => User::where('status', 1)->whereIn('role', ['admin', 'seller'])->get(),
                'inactive' => User::where('status', 0)->whereIn('role', ['admin', 'seller'])->get(),
                default => User::whereIn('role', ['admin', 'seller'])->get(),
            };
        } else {
            return match ($role) {
                'admin' => User::where('role', 'admin')->get(),
                'seller' => User::where('role', 'seller')->get(),
                default => User::whereIn('role', ['admin', 'seller'])->get(),
            };
        }
    }
    // Users
    public function users(): View
    {
        $filters = session('usersFilter', [
            'status' => '',
            'role'   => ''
        ]);

        $users = $this->listUsers((string) $filters['status'], (string) $filters['role']);

        return view('admin.partials.users-list', [
            'users'  => $users,
            'filter' => $filters
        ]);
    }


    // Users list filter
    public function usersFilter(Request $request): RedirectResponse
    {
        if ($request->has('filter')) {
            session()->put('usersFilter', [
                'status' => $request->filter,
                'role'   => '',
            ]);
        } elseif ($request->has('filterUserRole')) {
            session()->put('usersFilter', [
                'status' => '',
                'role'   => $request->filterUserRole,
            ]);
        }

        return redirect()->route('admin.users');
    }

    // User delete
    public function userDestroy(User $user): RedirectResponse
    {
        if ($user->id !== Auth::id()) {
            $user->status = $user->status === 1 ? 0 : 1;
            $user->save();
        }

        return redirect()->route('admin.users');
    }
}
