<?php

namespace App\Http\Controllers;

use App\Models\HistoriqueActivite;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->validerFiltres($request, ['role' => 'nullable|string|max:100']);
        $query = User::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $sortable = ['name', 'email', 'role', 'created_at'];
        [$users, $sort, $dir] = $this->trierEtPaginer($query, $request, $sortable, 'name');
        $roles = Role::orderBy('name')->pluck('name');

        return view('users.index', compact('users', 'roles', 'sort', 'dir'));
    }

    public function create()
    {
        return view('users.create', ['roles' => Role::orderBy('name')->pluck('name')]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'role'     => 'required|string|exists:roles,name',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $this->verifierPortee($validated['role']);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'role'     => $validated['role'],
            'password' => bcrypt($validated['password']),
        ]);
        $user->syncRoles([$validated['role']]);

        HistoriqueActivite::enregistrer(
            'créé', 'Utilisateur', $user->id,
            "Utilisateur « {$user->name} » créé avec le rôle {$user->role}"
        );

        return redirect()->route('users.index')
                         ->with('success', "Utilisateur {$user->name} créé avec succès.");
    }

    public function edit(User $user)
    {
        $this->verifierPortee($user->role);
        $roles = Role::orderBy('name')->pluck('name');

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role'  => 'required|string|exists:roles,name',
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        abort_if(
            $user->id === auth()->id() && $validated['role'] !== $user->role,
            403,
            'Vous ne pouvez pas modifier votre propre rôle.'
        );

        $this->verifierPortee($user->role);
        $this->verifierPortee($validated['role']);

        $data = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'role'  => $validated['role'],
        ];
        if (!empty($validated['password'])) {
            $data['password'] = bcrypt($validated['password']);
        }

        $user->update($data);
        $user->syncRoles([$validated['role']]);

        HistoriqueActivite::enregistrer(
            'modifié', 'Utilisateur', $user->id,
            "Utilisateur « {$user->name} » modifié"
        );

        return redirect()->route('users.index')
                         ->with('success', "Utilisateur {$user->name} mis à jour.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $this->verifierPortee($user->role);
        if ($user->factures()->exists()) {
            return back()->with('error', 'Cet utilisateur a créé des factures : son compte ne peut pas être supprimé.');
        }

        $nom = $user->name;
        HistoriqueActivite::enregistrer(
            'supprimé', 'Utilisateur', $user->id,
            "Utilisateur « {$nom} » supprimé"
        );
        $user->delete();

        return redirect()->route('users.index')
                         ->with('success', "Utilisateur {$nom} supprimé.");
    }

    /**
     * Empêche d'attribuer, modifier ou supprimer un rôle plus puissant que le sien.
     */
    private function verifierPortee(string $role): void
    {
        $permissions = Role::where('name', $role)->first()?->permissions->pluck('name') ?? collect();
        abort_unless(auth()->user()->hasAllPermissions($permissions), 403, 'Ce rôle dépasse vos propres droits.');
    }
}
