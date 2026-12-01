@extends('layouts.app')

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 20px;">
    <h1>Instruction — Demande #{{ $demande->id }}</h1>

    <div style="background: white; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
        <h2 style="font-size: 16px; margin-top: 0;">Informations du demandeur</h2>
        <div style="margin-bottom: 12px;">
            <span style="font-weight: bold;">Nom :</span> {{ $demande->demandeur->name }}
        </div>
        <div style="margin-bottom: 12px;">
            <span style="font-weight: bold;">Email :</span> {{ $demande->demandeur->email }}
        </div>
        <div style="margin-bottom: 12px;">
            <span style="font-weight: bold;">Date de demande :</span> {{ $demande->date_demande->format('d/m/Y à H:i') }}
        </div>
    </div>

    <div style="background: white; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
        <h2 style="font-size: 16px; margin-top: 0;">Détails du projet</h2>
        <div style="margin-bottom: 12px;">
            <span style="font-weight: bold;">Type de construction :</span> {{ $demande->type_construction }}
        </div>
        <div style="margin-bottom: 12px;">
            <span style="font-weight: bold;">Description :</span>
            <div style="background: #f5f5f5; padding: 10px; border-radius: 4px; margin-top: 4px;">
                {{ $demande->description_projet ?? 'Aucune description' }}
            </div>
        </div>
        <div style="margin-bottom: 12px;">
            <span style="font-weight: bold;">Quartier :</span> {{ $demande->parcelle->quartier?->nom ?? 'N/A' }}
        </div>
    </div>

    <div style="background: white; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
        <h2 style="font-size: 16px; margin-top: 0;">Pièces du dossier</h2>
        @if ($demande->piecesManquantes())
            <p style="margin-bottom: 8px; color: #b45309;">Pièces manquantes :</p>
            <ul style="margin-bottom: 16px; padding-left: 20px; list-style: disc;">
                @foreach ($demande->piecesManquantes() as $pieceManquante)
                    <li>{{ $pieceManquante }}</li>
                @endforeach
            </ul>
        @else
            <p style="margin-bottom: 16px; color: #157a3f;">Dossier complet.</p>
        @endif

        @forelse ($demande->pieces as $piece)
            <p style="margin-bottom: 8px;">
                {{ \App\Enums\PieceDossier::tryFrom($piece->type_piece)?->libelle() ?? $piece->type_piece }}
                <a href="{{ route('permis.piece.download', [$demande, $piece]) }}" class="text-[#3388ff] underline">Télécharger</a>
            </p>
        @empty
            <p class="text-sm text-[#666]">Aucune pièce jointe pour le moment.</p>
        @endforelse
    </div>

    <div style="background: white; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
        <h2 style="font-size: 16px; margin-top: 0;">Parcelle sur la carte</h2>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <div id="carte-parcelle" class="h-72 rounded-lg border border-[#e8e8e8]" aria-label="Carte de la parcelle"></div>
    </div>

    @if ($demande->en_zone_inondable)
        <div style="background: #ffe8e8; border-left: 4px solid #d73027; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <strong style="color: #d73027;">⚠️ Zone à risque d'inondation</strong><br>
            <div style="margin-top: 8px;">
                Niveau de risque : <strong>{{ ucfirst($demande->niveau_risque_detecte) }}</strong><br>
                La parcelle chevauche une zone inondable. Tenez-en compte dans votre décision.
            </div>
        </div>
    @endif

    <div style="background: white; border-radius: 8px; padding: 20px;">
        <h2 style="font-size: 16px; margin-top: 0;">Votre décision</h2>

        <form id="formulaireDecision" style="display: flex; flex-direction: column; gap: 12px;">
            @csrf
            
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: bold;">Décision :</label>
                <div style="display: flex; gap: 20px;">
                    <label>
                        <input type="radio" name="statut" value="accepté" required> Accepter
                    </label>
                    <label>
                        <input type="radio" name="statut" value="refusé" required> Refuser
                    </label>
                </div>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: bold;">Motif (recommandé) :</label>
                <textarea name="motif_decision" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-family: Arial; min-height: 100px;" placeholder="Exemple : Parcelle en zone à risque élevé d'inondation. Demandez une étude d'impact avant de poursuivre."></textarea>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <x-button type="button" variant="success" size="lg" onclick="envoyerDecision()">
                    Envoyer la décision
                </x-button>
                <x-button variant="secondary" size="lg" href="/dashboard/agent">Annuler</x-button>
            </div>
        </form>

        <div id="messageStatus" style="margin-top: 15px; padding: 10px; border-radius: 4px; display: none;"></div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const parcelleGeojson = @json($geojson);
        const carteParcelle = L.map('carte-parcelle');

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
        }).addTo(carteParcelle);

        if (parcelleGeojson) {
            const coucheParcelle = L.geoJSON({
                type: 'Feature',
                geometry: parcelleGeojson,
                properties: {},
            }, {
                style: { color: '#3388ff', weight: 2, fillOpacity: 0.3 },
            }).addTo(carteParcelle);
            carteParcelle.fitBounds(coucheParcelle.getBounds(), { padding: [20, 20] });
        } else {
            carteParcelle.setView([14.79, -17.32], 13);
        }

        function envoyerDecision() {
            const form = document.getElementById('formulaireDecision');
            const statut = document.querySelector('input[name="statut"]:checked')?.value;
            const motif = document.querySelector('textarea[name="motif_decision"]').value;

            if (!statut) {
                alert('Veuillez choisir une décision (accepter ou refuser)');
                return;
            }

            const token = window.apiToken;

            fetch('/api/demandes-permis/{{ $demande->id }}', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`,
                },
                body: JSON.stringify({
                    statut: statut,
                    motif_decision: motif || null,
                }),
            })
            .then(r => r.json())
            .then(data => {
                const msgBox = document.getElementById('messageStatus');
                if (data.id) {
                    msgBox.style.background = '#e8f8e8';
                    msgBox.style.color = '#1a9850';
                    msgBox.innerHTML = '<strong>✓ Décision enregistrée.</strong> Redirection...';
                    msgBox.style.display = 'block';
                    setTimeout(() => window.location.href = '/dashboard/agent', 1500);
                } else {
                    msgBox.style.background = '#ffe8e8';
                    msgBox.style.color = '#d73027';
                    msgBox.innerHTML = '<strong>✗ Erreur :</strong> ' + JSON.stringify(data);
                    msgBox.style.display = 'block';
                }
            })
            .catch(err => {
                const msgBox = document.getElementById('messageStatus');
                msgBox.style.background = '#ffe8e8';
                msgBox.style.color = '#d73027';
                msgBox.innerHTML = '<strong>✗ Erreur réseau :</strong> ' + err;
                msgBox.style.display = 'block';
            });
        }
    </script>
</div>
@endsection