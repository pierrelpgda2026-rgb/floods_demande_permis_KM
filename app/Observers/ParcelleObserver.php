<?php

namespace App\Observers;

use App\Models\Parcelle;
use App\Models\Quartier;
use Illuminate\Support\Facades\DB;

class ParcelleObserver
{
    public function created(Parcelle $parcelle): void
    {
        // Auto-attribuer le quartier si pas défini
        if (!$parcelle->quartier_id) {
            $quartier = Quartier::whereRaw(
                'ST_Intersects(geom, (SELECT geom FROM parcelles WHERE id = ?))',
                [$parcelle->id]
            )->first();

            if ($quartier) {
                $parcelle->update(['quartier_id' => $quartier->id]);
            }
        }
    }
}