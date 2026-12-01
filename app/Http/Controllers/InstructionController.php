<?php

namespace App\Http\Controllers;

use App\Models\DemandePermis;

class InstructionController extends Controller
{
    public function index()
    {
        $demandes = DemandePermis::with(['parcelle', 'pieces'])
            ->where('statut', 'en_attente')
            ->oldest('date_demande')
            ->get();

        return view('demandes.index', compact('demandes'));
    }
}