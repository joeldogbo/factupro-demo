<?php

namespace App\Http\Controllers;

use App\Models\HistoriqueActivite;
use App\Models\User;
use Illuminate\Http\Request;

class HistoriqueController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'action' => 'nullable|string|max:50',
            'modele' => 'nullable|string|max:50',
            'user_id' => 'nullable|integer',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
        ]);

        $query = HistoriqueActivite::with('user')->latest();

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        if ($request->filled('modele')) {
            $query->where('modele', $request->modele);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('date_debut')) {
            $query->whereDate('created_at', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('created_at', '<=', $request->date_fin);
        }

        $historiques = $query->paginate(30)->withQueryString();
        $users = User::orderBy('name')->get(['id', 'name']);

        $modeles = HistoriqueActivite::distinct()->orderBy('modele')->pluck('modele');
        $actions = ['créé', 'modifié', 'supprimé', 'statut'];

        return view('historique.index', compact('historiques', 'users', 'modeles', 'actions'));
    }
}
