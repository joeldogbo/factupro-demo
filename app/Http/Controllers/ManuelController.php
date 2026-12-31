<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManuelController extends Controller
{
    public function download()
    {
        $html = view('manuel.doc')->render();

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-word; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="Manuel_Utilisateur_FactuPro_Demo.doc"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    public function index()
    {
        return view('manuel.index');
    }
}
