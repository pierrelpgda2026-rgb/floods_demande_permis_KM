<?php

namespace App\Http\Controllers;

use App\Models\DemandePermis;
use App\Models\Historique;
use App\Models\InondationDeclaree;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{

public function instruirePermis(DemandePermis $demande_permis)
{
    Gate::authorize('update', $demande_permis);

    return redirect()->route('details.permis', $demande_permis);
}

public function modererDeclaration(InondationDeclaree $inondation_declaree)
{
    Gate::authorize('update', $inondation_declaree);
    
    return redirect()->route('details.declaration', $inondation_declaree);
}


    public function citoyenIndex(Request $request)
    {
        $user = $request->user();
        
        $mesDemandes = $user->demandesPermis()
            ->with('parcelle.quartier')
            ->latest('date_demande')
            ->get();

        $mesDeclarations = $user->inondationsDeclarees()
            ->with('quartier')
            ->latest('date_declaration')
            ->get();

        $statsPersonnelles = [
            'total_demandes' => $mesDemandes->count(),
            'permis_acceptes' => $mesDemandes->where('statut', 'accepté')->count(),
            'permis_refuses' => $mesDemandes->where('statut', 'refusé')->count(),
            'permis_en_attente' => $mesDemandes->where('statut', 'en_attente')->count(),
            'total_declarations' => $mesDeclarations->count(),
            'declarations_verifiees' => $mesDeclarations->where('statut', 'vérifiée')->count(),
        ];

        return view('dashbord.citoyen', [
            'demandes' => $mesDemandes,
            'declarations' => $mesDeclarations,
            'stats' => $statsPersonnelles,
        ]);
    }

    public function agentIndex(Request $request)
    {
        $statsAgent = [
            'permis_en_attente' => DemandePermis::where('statut', 'en_attente')->count(),
            'declarations_a_moderer' => InondationDeclaree::where('statut', 'en_attente')->count(),
            'permis_acceptes_ce_mois' => \App\Models\DemandePermis::where('statut', 'accepté')
                ->whereMonth('date_decision', now()->month)
                ->count(),
            'permis_refuses_ce_mois' => \App\Models\DemandePermis::where('statut', 'refusé')
                ->whereMonth('date_decision', now()->month)
                ->count(),
        ];

        return view('dashbord.agent', [
            'stats' => $statsAgent,
        ]);
    }

    public function adminIndex(Request $request)
    {
        $historique = Historique::with('user')
            ->latest('created_at')
            ->take(20)
            ->get();

        $stats = [
            'total_utilisateurs' => \App\Models\User::count(),
            'citoyens' => \App\Models\User::where('role', 'citoyen')->count(),
            'agents' => \App\Models\User::where('role', 'agent_instructeur')->count(),
            'administrateurs' => \App\Models\User::where('role', 'administrateur')->count(),
            'total_demandes' => \App\Models\DemandePermis::count(),
            'total_declarations' => \App\Models\InondationDeclaree::count(),
            'demandes_en_attente' => \App\Models\DemandePermis::where('statut', 'en_attente')->count(),
            'declarations_non_verifiees' => \App\Models\InondationDeclaree::where('statut', 'en_attente')->count(),
            'actions_tracees' => Historique::count(),
        ];

        return view('dashbord.admin', compact('historique', 'stats'));
    }

    public function listUsers()
    {
        Gate::authorize('viewAny', User::class);

        $users = User::all();
    return view('dashboard.users-list', ['users' => $users]);
    }

    public function editUser(User $user)
    {
        Gate::authorize('view', $user);

        return view('dashboard.users-edit', ['user' => $user]);
    }

    public function updateUser(Request $request, User $user)
    {
        Gate::authorize('update', $user);

        $request->validate([
        'name' => ['string', 'max:255'],
        'email' => ['email', 'unique:users,email,' . $user->id],
        'role' => ['in:administrateur,agent_instructeur,citoyen'],
    ]);

    $user->update($request->only(['name', 'email', 'role']));
    return redirect()->route('dashboard.users-list')->with('success', 'Utilisateur mis à jour');
    }
}