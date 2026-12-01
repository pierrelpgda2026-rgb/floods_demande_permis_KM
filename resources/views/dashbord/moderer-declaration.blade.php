@extends('layouts.app')

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 20px;">
    <h1>Modération — Déclaration #{{ $inondation->id }}</h1>

    <div style="background: white; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
        <h2 style="font-size: 16px; margin-top: 0;">Informations du déclarant</h2>
        @if (in_array(auth()->user()?->role, ['agent_instructeur', 'administrateur']))
            <div style="margin-bottom: 12px;">
                <span style="font-weight: bold;">Nom :</span> {{ trim(($inondation->prenom_declarant ?? '') . ' ' . ($inondation->nom_declarant ?? '')) ?: ($inondation->user?->name ?? 'Anonyme') }}
            </div>
            <div style="margin-bottom: 12px;">
                <span style="font-weight: bold;">Téléphone :</span> {{ $inondation->telephone_declarant ?? 'N/A' }}
            </div>
            @if ($inondation->user)
                <div style="margin-bottom: 12px;">
                    <span style="font-weight: bold;">Email :</span> {{ $inondation->user->email }}
                </div>
            @endif
        @else
            <div style="margin-bottom: 12px;">
                <span style="font-weight: bold;">Déclarant :</span> {{ trim(($inondation->prenom_declarant ?? '') . ' ' . ($inondation->nom_declarant ?? '')) ?: 'Anonyme' }}
            </div>
        @endif
        <div style="margin-bottom: 12px;">
            <span style="font-weight: bold;">Date de déclaration :</span> {{ $inondation->date_declaration->format('d/m/Y à H:i') }}
        </div>
        <div style="margin-bottom: 12px;">
            <span style="font-weight: bold;">Type d'inondation :</span> {{ $inondation->type_label }}
        </div>
        <div style="margin-bottom: 12px;">
            <span style="font-weight: bold;">Quartier :</span> {{ $inondation->quartier?->nom ?? 'N/A' }}
        </div>
    </div>

    <div style="background: white; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
        <h2 style="font-size: 16px; margin-top: 0;">Description de l'inondation</h2>
        <div style="background: #f5f5f5; padding: 15px; border-radius: 4px; line-height: 1.6;">
            {{ $inondation->description ?? 'Aucune description fournie' }}
        </div>

        @if ($inondation->photo_path)
            <div style="margin-top: 15px;">
                <strong>Photo :</strong><br>
                <img src="{{ asset('storage/' . $inondation->photo_path) }}" style="max-width: 100%; max-height: 300px; border-radius: 4px; margin-top: 8px;">
            </div>
        @endif
    </div>

    <div style="background: white; border-radius: 8px; padding: 20px;">
        <h2 style="font-size: 16px; margin-top: 0;">Votre modération</h2>

        <form id="formulaireModeration" style="display: flex; flex-direction: column; gap: 12px;">
            @csrf
            
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: bold;">Statut :</label>
                <div style="display: flex; gap: 20px;">
                    <label>
                        <input type="radio" name="statut" value="vérifiée" required> Vérifiée (valide)
                    </label>
                    <label>
                        <input type="radio" name="statut" value="rejetée" required> Rejetée (non valide)
                    </label>
                </div>
                <div style="font-size: 12px; color: #666; margin-top: 8px;">
                    • Vérifiée : la déclaration est crédible et confirmée<br>
                    • Rejetée : la déclaration est invalide ou en doute
                </div>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <x-button type="button" variant="success" size="lg" onclick="envoyerModeration()">
                    Envoyer la modération
                </x-button>
                <x-button variant="secondary" size="lg" href="/dashboard/agent">Annuler</x-button>
            </div>
        </form>

        <div id="messageStatus" style="margin-top: 15px; padding: 10px; border-radius: 4px; display: none;"></div>
    </div>

    <script>
        function envoyerModeration() {
            const statut = document.querySelector('input[name="statut"]:checked')?.value;

            if (!statut) {
                alert('Veuillez choisir un statut de modération');
                return;
            }

            const token = window.apiToken;

            fetch('/api/inondations-declarees/{{ $inondation->id }}/moderation', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`,
                },
                body: JSON.stringify({
                    statut: statut,
                }),
            })
            .then(r => r.json())
            .then(data => {
                const msgBox = document.getElementById('messageStatus');
                if (data.id) {
                    msgBox.style.background = '#e8f8e8';
                    msgBox.style.color = '#1a9850';
                    msgBox.innerHTML = '<strong>✓ Modération enregistrée.</strong> Redirection...';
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