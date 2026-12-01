<?php

namespace App\Enums;

enum PieceDossier: string
{
    case DemandeMaire = 'demande_maire';
    case TitrePropriete = 'titre_propriete';
    case ExtraitCadastral = 'extrait_cadastral';
    case FicheRenseignement = 'fiche_renseignement';
    case PlansArchitecte = 'plans_architecte';
    case PlanAssainissement = 'plan_assainissement';
    case DevisEstimatif = 'devis_estimatif';
    case ProvisionBail = 'provision_bail';
    case PreuvePaiement = 'preuve_paiement';

    public function libelle(): string
    {
        return match ($this) {
            self::DemandeMaire => 'Demande écrite adressée au maire, signée par le propriétaire ou son mandataire',
            self::TitrePropriete => 'Titre de propriété (titre foncier, bail, délibération ou permis d’occuper), copie certifiée conforme',
            self::ExtraitCadastral => 'Extrait du plan cadastral visé par le cadastre',
            self::FicheRenseignement => 'Fiche de renseignement d’urbanisme',
            self::PlansArchitecte => 'Plans architecturaux (échelle 1/100e) signés par un architecte agréé',
            self::PlanAssainissement => 'Plan d’assainissement (fosses septiques ou raccordement aux égouts)',
            self::DevisEstimatif => 'Devis descriptif et estimatif',
            self::ProvisionBail => 'Provision de bail (requise sans titre foncier définitif)',
            self::PreuvePaiement => 'Preuve de paiement : timbre fiscal et taxe d’urbanisme',
        };
    }

    public function estObligatoire(bool $titreFoncierDefinitif): bool
    {
        return match ($this) {
            self::ProvisionBail => ! $titreFoncierDefinitif,
            self::PreuvePaiement => false,
            default => true,
        };
    }
}