<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')->with('permissions')->get();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::orderBy('group')->orderBy('name')->get()->groupBy('group');
        return view('roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:100|unique:roles,name',
            'permissions'   => 'nullable|array',
            'permissions.*' => 'nullable|string|exists:permissions,name',
        ]);

        $this->verifierPortee($request->permissions ?? []);

        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);
        if ($request->permissions) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('roles.index')
                         ->with('success', "Rôle « {$role->name} » créé avec succès.");
    }

    public function edit(Role $role)
    {
        $permissions = Permission::orderBy('group')->orderBy('name')->get()->groupBy('group');
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        abort_if(
            in_array($role->name, ['admin', 'gestionnaire', 'lecteur']) && $request->name !== $role->name,
            403,
            'Les rôles système ne peuvent pas être renommés.'
        );

        $request->validate([
            'name'          => 'required|string|max:100|unique:roles,name,'.$role->id,
            'permissions'   => 'nullable|array',
            'permissions.*' => 'nullable|string|exists:permissions,name',
        ]);

        // Le rôle admin garde toujours toutes les permissions.
        $permissions = $role->name === 'admin'
            ? Permission::pluck('name')->all()
            : ($request->permissions ?? []);
        $this->verifierPortee([...$permissions, ...$role->permissions->pluck('name')]);

        DB::transaction(function () use ($request, $role, $permissions) {
            User::where('role', $role->name)->update(['role' => $request->name]);
            $role->update(['name' => $request->name]);
            $role->syncPermissions($permissions);
        });

        return redirect()->route('roles.index')
                         ->with('success', "Rôle « {$role->name} » mis à jour.");
    }

    public function destroy(Role $role)
    {
        abort_if(
            in_array($role->name, ['admin', 'gestionnaire', 'lecteur']),
            403,
            'Les rôles système ne peuvent pas être supprimés.'
        );

        if ($role->users()->count() > 0) {
            return back()->with('error', "Ce rôle est attribué à {$role->users()->count()} utilisateur(s). Retirez-le d'abord.");
        }

        $name = $role->name;
        $role->delete();
        return redirect()->route('roles.index')
                         ->with('success', "Rôle « {$name} » supprimé.");
    }

    /**
     * On ne peut accorder ou modifier que des permissions que l'on possède.
     */
    private function verifierPortee(array $permissions): void
    {
        abort_unless(auth()->user()->hasAllPermissions($permissions), 403, 'Ces permissions dépassent vos propres droits.');
    }
}
