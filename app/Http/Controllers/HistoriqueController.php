<?php

namespace App\Http\Controllers;

use App\Models\Historique;
use App\Models\User;
use Illuminate\Http\Request;

class HistoriqueController extends Controller
{
    public function index(Request $request)
    {
        $query = Historique::with('user')->latest('created_at');

        if ($request->filled('action')) {
            $query->where('action', $request->input('action'));
        }

        if ($request->filled('entite_type')) {
            $query->where('entite_type', $request->input('entite_type'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        $historique = $query->paginate(50)->withQueryString();
        $actions = Historique::query()->select('action')->distinct()->orderBy('action')->pluck('action');
        $typesEntite = Historique::query()->select('entite_type')->distinct()->orderBy('entite_type')->pluck('entite_type');
        $users = User::query()->orderBy('name')->get(['id', 'name']);

        return view('historique.index', compact('historique', 'actions', 'typesEntite', 'users'));
    }
}
