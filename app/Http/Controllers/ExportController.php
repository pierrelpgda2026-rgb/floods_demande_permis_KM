<?php

namespace App\Http\Controllers;

use App\Models\InondationDeclaree;
use App\Models\DemandePermis;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Gate;

class ExportController extends Controller
{
    public function rapportInondation(InondationDeclaree $inondation_declaree)
    {
        Gate::authorize('view', $inondation_declaree);

        return $this->genererDeclaration(
            $inondation_declaree,
            in_array(auth()->user()->role, ['agent_instructeur', 'administrateur'], true)
        );
    }

    public function rapportPermis(DemandePermis $demande_permis)
    {
        Gate::authorize('view', $demande_permis);

        $demande_permis->load(['demandeur', 'agentInstructeur', 'parcelle.quartier']);

        return Pdf::loadView('exports.rapport-permis', ['demande' => $demande_permis])
            ->setPaper('a4')
            ->download("demande-permis-{$demande_permis->id}.pdf");
    }

    public function genererDeclaration(InondationDeclaree $declaration, bool $complet)
    {
        $declaration->loadMissing(['user', 'quartier']);

        return Pdf::loadView('exports.rapport-inondation', [
            'inondation' => $declaration,
            'complet' => $complet,
        ])
            ->setPaper('a4')
            ->download("declaration-inondation-{$declaration->id}.pdf");
    }
}