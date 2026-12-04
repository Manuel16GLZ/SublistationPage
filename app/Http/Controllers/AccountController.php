<?php

namespace App\Http\Controllers;

use App\Models\DesignVaultItem;
use App\Models\Order;
use App\Models\User;
use App\Support\MexicanStates;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $activeOrders = $user->orders()
            ->with('items')
            ->where('status', '!=', 'entregado')
            ->get();

        $historyOrders = $user->orders()
            ->with('items')
            ->where('status', 'entregado')
            ->get();

        $vaultItems = $user->designVaultItems()->get();

        return view('profile.account', [
            'user' => $user,
            'activeOrders' => $activeOrders,
            'historyOrders' => $historyOrders,
            'vaultItems' => $vaultItems,
            'states' => MexicanStates::all(),
        ]);
    }

    public function updateFiscal(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:8', 'max:20'],
            'state' => ['required', Rule::in(MexicanStates::all())],
            'company_name' => ['nullable', 'string', 'max:120'],
            'rfc' => ['nullable', 'string', 'max:20'],
            'razon_social' => ['nullable', 'string', 'max:160'],
            'regimen_fiscal' => ['nullable', 'string', 'max:100'],
            'uso_cfdi' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:255'],
        ]);

        $request->user()->update($data);

        return back()->with('account_status', 'Datos fiscales y domicilio actualizados correctamente.');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ], [
            'avatar.required' => 'Selecciona una imagen.',
            'avatar.image' => 'El archivo debe ser una imagen válida.',
            'avatar.mimes' => 'Solo se permiten fotos en formato .png o .jpg.',
            'avatar.max' => 'La foto no puede pesar más de 2 MB.',
        ]);

        $user = $request->user();
        if ($user->avatar_path) {
            File::delete(public_path($user->avatar_path));
        }

        $dir = public_path('uploads/avatars');
        File::ensureDirectoryExists($dir);
        $file = $request->file('avatar');
        $name = Str::uuid().'.'.$file->extension();
        $file->move($dir, $name);

        $user->update(['avatar_path' => 'uploads/avatars/'.$name]);

        return back()->with('account_status', 'Foto de perfil actualizada.');
    }

    public function storeVault(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'filename' => ['required', 'string', 'min:3', 'max:140'],
            'dimension_tag' => ['required', 'string', 'max:60'],
            'icc_profile' => ['required', 'string', 'max:100'],
            'art' => ['required', 'in:mug,tee,tumbler,stickers,hoodie,cap'],
        ]);

        DesignVaultItem::create([
            'user_id' => $request->user()->id,
            'filename' => $data['filename'],
            'dimension_tag' => $data['dimension_tag'],
            'icc_profile' => 'Perfil: '.$data['icc_profile'],
            'status' => 'Aprobado 300 DPI',
            'art' => $data['art'],
            'tone' => 'blue',
        ]);

        return back()->with('account_status', 'Diseño agregado a tu Bóveda ICC.');
    }

    public function edit(Request $request): View
    {
        return view('profile.edit-account', [
            'user' => $request->user(),
            'states' => MexicanStates::all(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'min:8', 'max:20'],
            'state' => ['required', Rule::in(MexicanStates::all())],
            'account_type' => ['required', Rule::in([User::TYPE_PERSONAL, User::TYPE_NEGOCIO])],
            'company_name' => ['nullable', 'string', 'max:120'],
            'rfc' => ['nullable', 'string', 'max:20'],
            'razon_social' => ['nullable', 'string', 'max:160'],
            'regimen_fiscal' => ['nullable', 'string', 'max:100'],
            'uso_cfdi' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:255'],
        ], [
            'email.unique' => 'Este correo ya está siendo usado por otra cuenta.',
        ]);

        $data['marketing_opt_in'] = $request->boolean('marketing_opt_in');

        $user->update($data);

        return back()->with('account_status', 'Tu perfil y datos fiscales han sido actualizados.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'password.confirmed' => 'Las nuevas contraseñas no coinciden.',
            'password.min' => 'La nueva contraseña debe tener al menos 6 caracteres.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('password_status', 'Contraseña actualizada correctamente.');
    }
}
