<?php

namespace App\Http\Controllers;

use App\Models\User;

class PermisController extends Controller
{
    public function create()
    {
        $citoyens = collect();

        if (auth()->user()->role === 'administrateur') {
            $citoyens = User::where('role', 'citoyen')
                ->orderBy('name')
                ->get(['id', 'name', 'email']);
        }

        return view('permis.create', compact('citoyens'));
    }
}
