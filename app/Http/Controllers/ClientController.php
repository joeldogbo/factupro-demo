<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientRequest;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Afficher la liste des clients.
     */
    public function index(Request $request)
    {
        $this->autoriser('voir-clients');
        $this->validerFiltres($request, ['ville' => 'nullable|string|max:255']);
        $query = Client::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nom', 'like', "%{$s}%")
                  ->orWhere('prenom', 'like', "%{$s}%")
                  ->orWhere('code_client', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('telephone', 'like', "%{$s}%");
            });
        }
        if ($request->filled('ville')) {
            $query->where('ville', $request->ville);
        }

        $sortable = ['nom', 'code_client', 'email', 'ville', 'created_at'];
        [$clients, $sort, $dir] = $this->trierEtPaginer($query, $request, $sortable, 'nom');
        $villes  = Client::whereNotNull('ville')->where('ville', '!=', '')->distinct()->orderBy('ville')->pluck('ville');

        return view('clients.index', compact('clients', 'villes', 'sort', 'dir'));
    }

    /**
     * Formulaire de création.
     */
    public function create()
    {
        $this->autoriser('creer-clients');
        return view('clients.create');
    }

    /**
     * Enregistrer un nouveau client.
     */
    public function store(ClientRequest $request)
    {
        $validated = $request->validated();

        // Générer un code client automatique
        $dernier = Client::max('id') ?? 0;
        $validated['code_client'] = 'CLI-' . str_pad($dernier + 1, 4, '0', STR_PAD_LEFT);

        Client::create($validated);

        return redirect()->route('clients.index')
                         ->with('success', 'Client créé avec succès.');
    }

    /**
     * Afficher un client.
     */
    public function show(Client $client)
    {
        $this->autoriser('voir-clients');
        $client->load('factures');
        return view('clients.show', compact('client'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Client $client)
    {
        $this->autoriser('modifier-clients');
        return view('clients.edit', compact('client'));
    }

    /**
     * Mettre à jour un client.
     */
    public function update(ClientRequest $request, Client $client)
    {
        $validated = $request->validated();

        $client->update($validated);

        return redirect()->route('clients.index')
                         ->with('success', 'Client modifié avec succès.');
    }

    /**
     * Supprimer un client.
     */
    public function destroy(Client $client)
    {
        $this->autoriser('supprimer-clients');

        if ($client->factures()->exists()) {
            return back()->with('error', 'Ce client a des factures : il ne peut pas être supprimé.');
        }

        $client->delete();
        return redirect()->route('clients.index')
                         ->with('success', 'Client supprimé avec succès.');
    }
}
