@extends('layouts.app')

@section('title', 'Documentation')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-12">
    <h1 class="mb-8 text-3xl font-bold text-[#333]">Documentation</h1>

    <h2 class="mb-4 text-2xl font-semibold text-[#3388ff]">Rôles et droits</h2>

    <h3 class="mt-6 mb-2 text-lg font-semibold">Citoyen</h3>
    <ul class="list-disc pl-6 text-[#666]">
        <li>Déclarer une inondation (sans compte, ou depuis son compte)</li>
        <li>Demander un permis de construire</li>
        <li>Suivre ses demandes</li>
        <li>Télécharger les décisions en PDF</li>
        <li>Consulter la carte</li>
    </ul>

    <h3 class="mt-6 mb-2 text-lg font-semibold">Agent instructeur</h3>
    <ul class="list-disc pl-6 text-[#666]">
        <li>Instruire les demandes de permis</li>
        <li>Modérer les déclarations d'inondation</li>
        <li>Accéder à son tableau de bord personnel</li>
        <li>Consulter l'historique des actions</li>
        <li>Voir les zones à risque</li>
    </ul>

    <h3 class="mt-6 mb-2 text-lg font-semibold">Administrateur</h3>
    <ul class="list-disc pl-6 text-[#666]">
        <li>Déclarer et demander des permis</li>
        <li>Instruire et modérer</li>
        <li>Consulter les statistiques globales</li>
        <li>Gérer les utilisateurs</li>
        <li>Accès complet aux fonctionnalités</li>
        <li>Gérer tous les utilisateurs</li>
        <li>Assigner les rôles</li>
        <li>Consulter l'historique complet</li>
        <li>Accéder aux statistiques avancées</li>
        <li>Gérer la configuration système</li>
    </ul>
</div>
@endsection
