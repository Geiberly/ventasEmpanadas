<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $q = request('q');

        $users = User::query()
            ->when($q, function ($qb) use ($q) {
                return $qb->where(function ($qq) use ($q) {
                    $qq->where('name','ilike',"%{$q}%")
                       ->orWhere('email','ilike',"%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = ['administrador','cajera'];
        return view('admin.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'active' => (bool)($data['active'] ?? true),
        ]);

        $user->syncRoles([$data['role']]);

        return redirect()->route('admin.users.index')->with('ok','Usuario creado.');
    }

    public function edit(User $user)
    {
        $roles = ['administrador','cajera'];
        return view('admin.users.edit', compact('user','roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'active' => (bool)($data['active'] ?? false),
        ];

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);
        $user->syncRoles([$data['role']]);

        return redirect()->route('admin.users.index')->with('ok','Usuario actualizado.');
    }

    // Activar / Desactivar (sin borrar)
    public function toggle(User $user)
    {
        $user->active = !$user->active;
        $user->save();

        return back()->with('ok', $user->active ? 'Usuario activado.' : 'Usuario desactivado.');
    }
}
