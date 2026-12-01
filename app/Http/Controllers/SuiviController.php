<?php

namespace App\Http\Controllers;

use App\Models\InondationDeclaree;
use Illuminate\Http\Request;

class SuiviController extends Controller
{
    public function formulaire()
    {
        return view('suivi.declaration');
    }

    public function rechercher(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'size:8', 'alpha_num'],
            'telephone' => ['required', 'string', 'max:20'],
        ]);

        $declaration = $this->trouverDeclaration($validated['code'], $validated['telephone']);

        if (! $declaration) {
            return back()->withInput()->withErrors([
                'code' => 'Code ou numéro de téléphone incorrect.',
            ]);
        }

        return view('suivi.declaration', [
            'declaration' => $declaration,
            'code' => strtoupper($validated['code']),
            'telephone' => $validated['telephone'],
        ]);
    }

    public function rapport(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'size:8', 'alpha_num'],
            'telephone' => ['required', 'string', 'max:20'],
        ]);

        $declaration = $this->trouverDeclaration($validated['code'], $validated['telephone']);

        if (! $declaration) {
            return back()->withInput()->withErrors([
                'code' => 'Code ou numéro de téléphone incorrect.',
            ]);
        }

        return app(ExportController::class)->genererDeclaration($declaration, false);
    }

    private function trouverDeclaration(string $code, string $telephone): ?InondationDeclaree
    {
        $chiffresTelephone = preg_replace('/\D/', '', $telephone);

        if (strlen($chiffresTelephone) < 9) {
            return null;
        }

        $declaration = InondationDeclaree::with('quartier')
            ->where('code_suivi', strtoupper($code))
            ->first();

        if (! $declaration) {
            return null;
        }

        $telephoneEnregistre = preg_replace('/\D/', '', $declaration->telephone_declarant ?? '');

        return strlen($telephoneEnregistre) >= 9
            && substr($telephoneEnregistre, -9) === substr($chiffresTelephone, -9)
                ? $declaration
                : null;
    }
}
