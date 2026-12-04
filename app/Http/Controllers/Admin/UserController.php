<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->query('role', 'all');
        $q = trim((string) $request->query('q', ''));

        $query = User::query()->withCount('orders')->latest();

        if (in_array($role, [User::ROLE_CLIENTE, User::ROLE_OPERADOR, User::ROLE_ADMIN], true)) {
            $query->where('role', $role);
        }

        if ($q !== '') {
            $like = '%'.addcslashes($q, '%_\\').'%';
            $query->where(function ($w) use ($like) {
                $w->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('rfc', 'like', $like);
            });
        }

        return view('admin.users.index', [
            'users' => $query->get(),
            'role' => $role,
            'q' => $q,
            'counts' => [
                'all' => User::count(),
                'cliente' => User::where('role', User::ROLE_CLIENTE)->count(),
                'operador' => User::where('role', User::ROLE_OPERADOR)->count(),
                'admin' => User::where('role', User::ROLE_ADMIN)->count(),
            ],
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('admin_status', 'No puedes cambiar tu propio rol de administrador.');
        }

        $data = $request->validate([
            'role' => ['required', Rule::in([User::ROLE_CLIENTE, User::ROLE_OPERADOR, User::ROLE_ADMIN])],
        ]);

        $user->update(['role' => $data['role']]);

        return back()->with('admin_status', "Rol de \"{$user->name}\" actualizado a {$data['role']}.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('admin_status', 'No puedes eliminar tu propia cuenta.');
        }

        if ($user->avatar_path) {
            File::delete(public_path($user->avatar_path));
        }

        $name = $user->name;
        $user->delete();

        return back()->with('admin_status', "Usuario \"{$name}\" eliminado.");
    }
}
