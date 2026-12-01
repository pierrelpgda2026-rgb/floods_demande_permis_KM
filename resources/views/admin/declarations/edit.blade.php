@extends('layouts.app')

@section('title', 'Modifier la déclaration n° ' . $declaration->id)

@section('content')
<div class="mx-auto max-w-2xl px-4 py-10">
    <h1 class="mb-6 text-2xl font-bold text-[#333]">Modifier la déclaration n° {{ $declaration->id }}</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-[#ffe8e8] p-4 text-sm text-[#b8220a]">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <form method="POST" action="{{ route('admin.declarations.update', $declaration) }}" class="space-y-4 rounded-lg border border-[#e8e8e8] bg-white p-6">
        @csrf
        @method('PUT')

        <div>
            <label class="mb-1 block text-sm font-medium">Localisation</label>
            <p class="mb-2 text-xs text-[#666]">Cliquez sur la carte ou faites glisser le marqueur pour corriger la position.</p>
            <div id="carte-edition" class="h-80 rounded border border-[#ddd]" aria-label="Carte pour modifier la position de la déclaration"></div>
            <div class="mt-2 grid grid-cols-2 gap-3">
                <div>
                    <label for="latitude" class="sr-only">Latitude</label>
                    <input type="text" id="latitude" name="latitude" readonly required
                           value="{{ number_format((float) old('latitude', $declaration->geom?->latitude ?? 14.79), 6, '.', '') }}"
                           class="w-full rounded border border-[#ddd] bg-[#f9f9f9] px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="longitude" class="sr-only">Longitude</label>
                    <input type="text" id="longitude" name="longitude" readonly required
                           value="{{ number_format((float) old('longitude', $declaration->geom?->longitude ?? -17.32), 6, '.', '') }}"
                           class="w-full rounded border border-[#ddd] bg-[#f9f9f9] px-3 py-2 text-sm">
                </div>
            </div>
            <p class="mt-1 text-xs text-[#888]">Quartier actuel : {{ $declaration->quartier?->nom ?? 'Non détecté' }}. Il sera recalculé après l'enregistrement.</p>
        </div>

        <div>
            <label for="type_inondation" class="mb-1 block text-sm font-medium">Type</label>
            <select id="type_inondation" name="type_inondation" required class="w-full rounded border border-[#ddd] px-3 py-2">
                @foreach (\App\Enums\TypeInondation::cases() as $type)
                    <option value="{{ $type->value }}" @selected(old('type_inondation', $declaration->type_inondation) === $type->value)>
                        {{ $type->libelle() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="type_autre" class="mb-1 block text-sm font-medium">Précision du type « autre »</label>
            <input id="type_autre" name="type_autre" maxlength="100" value="{{ old('type_autre', $declaration->type_autre) }}"
                   class="w-full rounded border border-[#ddd] px-3 py-2">
        </div>
        <div>
            <label for="description" class="mb-1 block text-sm font-medium">Description</label>
            <textarea id="description" name="description" rows="4" maxlength="1000" class="w-full rounded border border-[#ddd] px-3 py-2">{{ old('description', $declaration->description) }}</textarea>
        </div>
        <div>
            <label for="statut" class="mb-1 block text-sm font-medium">Statut</label>
            <select id="statut" name="statut" required class="w-full rounded border border-[#ddd] px-3 py-2">
                <option value="en_attente" @selected(old('statut', $declaration->statut) === 'en_attente')>En attente</option>
                <option value="vérifiée" @selected(old('statut', $declaration->statut) === 'vérifiée')>Vérifiée</option>
                <option value="rejetée" @selected(old('statut', $declaration->statut) === 'rejetée')>Rejetée</option>
            </select>
        </div>
        <div>
            <label for="motif_rejet" class="mb-1 block text-sm font-medium">Motif (obligatoire si rejetée)</label>
            <textarea id="motif_rejet" name="motif_rejet" rows="3" maxlength="1000"
                      class="w-full rounded border border-[#ddd] px-3 py-2">{{ old('motif_rejet', $declaration->motif_rejet) }}</textarea>
            @error('motif_rejet')
                <p class="mt-1 text-xs text-[#d73027]">{{ $message }}</p>
            @enderror
        </div>
        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="nom_declarant" class="mb-1 block text-sm font-medium">Nom</label>
                <input id="nom_declarant" name="nom_declarant" maxlength="100" value="{{ old('nom_declarant', $declaration->nom_declarant) }}" class="w-full rounded border border-[#ddd] px-3 py-2">
            </div>
            <div>
                <label for="prenom_declarant" class="mb-1 block text-sm font-medium">Prénom</label>
                <input id="prenom_declarant" name="prenom_declarant" maxlength="100" value="{{ old('prenom_declarant', $declaration->prenom_declarant) }}" class="w-full rounded border border-[#ddd] px-3 py-2">
            </div>
            <div>
                <label for="telephone_declarant" class="mb-1 block text-sm font-medium">Téléphone</label>
                <input id="telephone_declarant" name="telephone_declarant" maxlength="20" value="{{ old('telephone_declarant', $declaration->telephone_declarant) }}" class="w-full rounded border border-[#ddd] px-3 py-2">
            </div>
        </div>
        <div class="flex flex-wrap gap-3">
            <button type="submit" class="rounded-lg bg-[#3388ff] px-4 py-2 text-white hover:bg-[#1e5aa8]">Enregistrer</button>
            <a href="{{ route('details.declaration', $declaration) }}" class="rounded-lg border border-[#ddd] px-4 py-2 text-[#333]">Annuler</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');
    const positionInitiale = [Number(latInput.value), Number(lngInput.value)];
    const carteEdition = L.map('carte-edition').setView(positionInitiale, 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(carteEdition);

    const marqueur = L.marker(positionInitiale, { draggable: true }).addTo(carteEdition);

    function majCoordonnees(latlng) {
        latInput.value = latlng.lat.toFixed(6);
        lngInput.value = latlng.lng.toFixed(6);
    }

    marqueur.on('dragend', () => majCoordonnees(marqueur.getLatLng()));
    carteEdition.on('click', (e) => {
        marqueur.setLatLng(e.latlng);
        majCoordonnees(e.latlng);
    });
</script>
@endpush
