<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

abstract class Controller
{
    protected function autoriser(string $permission): void
    {
        abort_unless(auth()->user()->can($permission), 403, 'Accès non autorisé.');
    }

    /**
     * Valide les paramètres communs aux listes, plus les filtres propres à l'écran.
     */
    protected function validerFiltres(Request $request, array $regles = []): void
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'sort' => 'nullable|string|max:50',
            'dir' => 'nullable|in:asc,desc',
            'per_page' => 'nullable|in:10,20,50,all',
        ] + $regles);
    }

    /**
     * Applique le tri demandé (liste blanche) et la pagination.
     *
     * @return array{0: \Illuminate\Contracts\Pagination\LengthAwarePaginator, 1: string, 2: string}
     */
    protected function trierEtPaginer(Builder $query, Request $request, array $triables, string $defaut, string $sensDefaut = 'asc'): array
    {
        $sort = in_array($request->sort, $triables, true) ? $request->sort : $defaut;
        $dir = $request->dir ?: ($sort === $defaut ? $sensDefaut : 'asc');
        $parPage = $request->per_page === 'all' ? 9999 : (int) ($request->per_page ?: 20);

        return [$query->orderBy($sort, $dir)->paginate($parPage), $sort, $dir];
    }
}
