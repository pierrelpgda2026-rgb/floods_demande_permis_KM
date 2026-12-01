<?php

namespace App\Enums;

enum TypeInondation: string
{
    case PluieIntense = 'pluie_intense';
    case TuyauCasse = 'tuyau_casse';
    case CanalBouche = 'canal_bouche';
    case DebordementCours = 'debordement_cours_eau';
    case RemonteeNappe = 'remontee_nappe';
    case Autre = 'autre';

    public function libelle(): string
    {
        return match ($this) {
            self::PluieIntense => 'Pluies intenses',
            self::TuyauCasse => 'Tuyau cassé / fuite d\'eau',
            self::CanalBouche => 'Canal ou caniveau bouché',
            self::DebordementCours => 'Débordement de cours d\'eau',
            self::RemonteeNappe => 'Remontée de nappe',
            self::Autre => 'Autre',
        };
    }
}
