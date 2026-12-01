@extends('layouts.app')

@section('title', 'Gestion des inondations & permis de construire')

@section('content')
<!-- Hero Section avec Logo Commune -->
<section class="bg-gradient-to-br from-[#3388ff] to-[#1e5aa8] px-4 py-16 text-white">
    <div class="mx-auto max-w-4xl text-center">

        <!-- Logo Commune -->
        <div class="mb-8 flex justify-center">
            <img src="{{ asset('images/commune-keur-massar.webp') }}"
                 alt="Commune de Keur Massar"
                 class="h-20 w-auto">
        </div>

        <h1 class="mb-6 text-4xl font-bold md:text-5xl">
            Gérez les inondations et les permis en toute sécurité
        </h1>
        <p class="mb-4 text-lg opacity-90">
            Commune de Keur Massar
        </p>
        <p class="mb-8 text-lg opacity-90">
            Une plateforme intégrée pour signaler les inondations, demander des permis et détecter automatiquement les zones à risque.
        </p>

        <div class="flex flex-wrap justify-center gap-4">
            @auth
                <x-button variant="secondary" size="lg" href="/dashboard/{{ auth()->user()->role === 'administrateur' ? 'admin' : (auth()->user()->role === 'agent_instructeur' ? 'agent' : 'citoyen') }}">
                    Mon tableau de bord
                </x-button>
            @else
                <x-button variant="secondary" size="lg" href="/login">Se connecter</x-button>
            @endauth
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="bg-[#f9f9f9] px-4 pt-20 pb-12">
    <div class="mx-auto max-w-6xl">
        <h2 class="mb-16 text-center text-3xl font-bold text-[#333]">Fonctionnalités principales</h2>

        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            <x-card title="📍 Déclarer">
                <p class="text-sm text-[#666]">Signalez une inondation avec géolocalisation, photo et description. Détection automatique du quartier.</p>
            </x-card>

            <x-card title="🏗️ Demander">
                <p class="text-sm text-[#666]">Tracez une parcelle sur la carte et demandez un permis. Vérification automatique des zones à risque.</p>
            </x-card>

            <x-card title="⚠️ Zones à risque">
                <p class="text-sm text-[#666]">PostGIS détecte automatiquement si votre parcelle chevauche une zone inondable.</p>
            </x-card>

            <x-card title="📊 Tableau de bord">
                <p class="text-sm text-[#666]">Suivez vos demandes en temps réel. Statistiques et historique complet.</p>
            </x-card>

            <x-card title="🗺️ Carte interactive">
                <p class="text-sm text-[#666]">Quartiers, zones inondables, déclarations. Recherche et filtrage intuitifs.</p>
            </x-card>

            <x-card title="📄 Export PDF">
                <p class="text-sm text-[#666]">Téléchargez vos décisions et rapports en PDF pour archivage.</p>
            </x-card>
        </div>
    </div>
</section>

<!-- Map Preview Section -->
<section class="bg-[#f9f9f9] px-4 py-20">
    <div class="mx-auto max-w-6xl">
        <h2 class="mb-12 text-center text-3xl font-bold text-[#333]">Aperçu de la carte</h2>

        <div id="map" class="rounded-lg border border-[#ddd] shadow-lg" style="height: 400px;"></div>

        <div class="mt-8 text-center">
            <p class="text-sm text-[#666]">
                <span class="inline-block mr-6">🔵 Quartiers (bleu)</span>
                <span class="inline-block mr-6">🔴 Risque élevé (rouge)</span>
                <span class="inline-block mr-6">🟠 Risque moyen (orange)</span>
                <span class="inline-block">🟡 Risque faible (jaune)</span>
            </p>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gradient-to-r from-[#1a9850] to-[#157a3f] px-4 py-20 text-white">
    <div class="mx-auto max-w-4xl text-center">
        <h2 class="mb-6 text-3xl font-bold">Commencer maintenant</h2>
        <p class="mb-8 text-lg opacity-90">Créez un compte gratuit et commencez à déclarer ou demander.</p>

        <div class="flex flex-wrap justify-center gap-4">
            @guest
                <x-button variant="secondary" size="lg" href="/register">S'inscrire</x-button>
            @endguest
            <x-button variant="secondary" size="lg" href="/carte">Voir la carte</x-button>
        </div>
    </div>
</section>

<!-- Leaflet Scripts -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Charger la carte en aperçu
    const map = L.map('map').setView([14.79, -17.32], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Charger quartiers
    fetch('/api/quartiers')
        .then(r => r.json())
        .then(data => {
            L.geoJSON(data, {
                style: { color: '#3388ff', weight: 1, fillOpacity: 0.05 }
            }).addTo(map);
        });

    // Charger zones inondables
    fetch('/api/zones-inondables')
        .then(r => r.json())
        .then(data => {
            L.geoJSON(data, {
                style: (f) => ({
                    color: f.properties.niveau_risque === 'élevé' ? '#d73027' : f.properties.niveau_risque === 'moyen' ? '#fc8d59' : '#fee08b',
                    fillColor: f.properties.niveau_risque === 'élevé' ? '#d73027' : f.properties.niveau_risque === 'moyen' ? '#fc8d59' : '#fee08b',
                    weight: 1,
                    fillOpacity: 0.4
                })
            }).addTo(map);
        });
</script>
@endsection