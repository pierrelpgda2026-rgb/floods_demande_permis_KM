@extends('layouts.app')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <h1>Tableau de bord — Instruction</h1>

    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
        <div style="background: #fff8e8; padding: 20px; border-radius: 8px;">
            <div style="font-size: 28px; font-weight: bold;">{{ $stats['permis_en_attente'] }}</div>
            <div style="font-size: 13px; color: #666;">Permis en attente</div>
        </div>
        <div style="background: #fff8e8; padding: 20px; border-radius: 8px;">
            <div style="font-size: 28px; font-weight: bold;">{{ $stats['declarations_a_moderer'] }}</div>
            <div style="font-size: 13px; color: #666;">Déclarations à modérer</div>
        </div>
        <div style="background: #e8f8e8; padding: 20px; border-radius: 8px;">
            <div style="font-size: 28px; font-weight: bold;">{{ $stats['permis_acceptes_ce_mois'] }}</div>
            <div style="font-size: 13px; color: #666;">Acceptés ce mois</div>
        </div>
        <div style="background: #f8e8e8; padding: 20px; border-radius: 8px;">
            <div style="font-size: 28px; font-weight: bold;">{{ $stats['permis_refuses_ce_mois'] }}</div>
            <div style="font-size: 13px; color: #666;">Refusés ce mois</div>
        </div>
    </div>

</div>
@endsection