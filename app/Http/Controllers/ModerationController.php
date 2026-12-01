<?php

namespace App\Http\Controllers;

use App\Models\InondationDeclaree;

class ModerationController extends Controller
{
    public function index()
    {
        $declarations = InondationDeclaree::with('enregistrePar')
            ->where('statut', 'en_attente')
            ->oldest('date_declaration')
            ->get();

        return view('declarations.index', compact('declarations'));
    }
}