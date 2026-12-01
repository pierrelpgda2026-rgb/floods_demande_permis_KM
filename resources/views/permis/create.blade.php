@extends('layouts.app')

@section('title', 'Demande de permis de construire')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>

<div class="mx-auto max-w-7xl px-4 py-10">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-[#333]">Demande de permis de construire</h1>
        <p class="mt-1 text-sm text-[#666]">
            Délimitez votre parcelle sur la carte, renseignez votre projet, puis soumettez votre demande.
        </p>
    </div>

    <ol class="mb-8 grid grid-cols-1 gap-4 md:grid-cols-4">
        <li class="rounded-lg border border-[#e8e8e8] bg-white p-4">
            <span class="text-xs font-semibold text-[#3388ff]">ÉTAPE 1</span>
            <p class="font-semibold text-[#333]">Délimiter la parcelle</p>
        </li>
        <li class="rounded-lg border border-[#e8e8e8] bg-white p-4">
            <span class="text-xs font-semibold text-[#3388ff]">ÉTAPE 2</span>
            <p class="font-semibold text-[#333]">Décrire le projet</p>
        </li>
        <li class="rounded-lg border border-[#e8e8e8] bg-white p-4">
            <span class="text-xs font-semibold text-[#3388ff]">ÉTAPE 3</span>
            <p class="font-semibold text-[#333]">Contrôle du risque</p>
        </li>
        <li class="rounded-lg border border-[#e8e8e8] bg-white p-4">
            <span class="text-xs font-semibold text-[#3388ff]">ÉTAPE 4</span>
            <p class="font-semibold text-[#333]">Soumission</p>
        </li>
    </ol>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="overflow-hidden rounded-lg border border-[#e8e8e8] bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-[#e8e8e8] px-4 py-3">
                    <span class="text-sm font-semibold text-[#333]">Plan de situation</span>
                    <span id="etatParcelle" class="text-xs text-[#888]">Aucune parcelle tracée</span>
                </div>
                <div class="border-b border-[#e8e8e8] px-4 py-3">
                    <input type="text" id="rechercheQuartier" list="listeQuartiers"
                        placeholder="Rechercher un quartier..."
                        class="w-full rounded border border-[#ddd] px-3 py-2 text-sm">
                    <datalist id="listeQuartiers"></datalist>
                </div>
                <div id="map" class="h-[420px] sm:h-[520px]"></div>
            </div>
            <p class="mt-2 text-xs text-[#888]">
                Utilisez l'outil polygone pour tracer le contour de votre parcelle.
            </p>
        </div>

        <div class="space-y-6">
            <div class="rounded-lg border border-[#e8e8e8] bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-base font-semibold text-[#333]">Informations sur le projet</h2>

                <form id="formPermis" class="space-y-4" novalidate>
                    @if (isset($citoyens) && $citoyens->isNotEmpty())
                        <div class="rounded-lg border border-[#3388ff] bg-[#e8f4ff] p-4">
                            <label for="demandeur_id" class="mb-1 block text-sm font-medium text-[#1e5aa8]">
                                Demandeur (citoyen) <span class="text-[#d73027]">*</span>
                            </label>
                            <select id="demandeur_id" name="demandeur_id" required
                                class="w-full rounded border border-[#ddd] bg-white px-3 py-2 text-sm">
                                <option value="">-- Choisir le citoyen --</option>
                                @foreach ($citoyens as $citoyen)
                                    <option value="{{ $citoyen->id }}">{{ $citoyen->name }} ({{ $citoyen->email }})</option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-[#1e5aa8]">Saisie effectuée par l'administrateur pour le compte de ce citoyen.</p>
                        </div>
                    @endif

                    <div>
                        <label for="type_construction" class="mb-1 block text-sm font-medium text-[#333]">
                            Type de construction <span class="text-[#d73027]">*</span>
                        </label>
                        <select id="type_construction" name="type_construction"
                            class="w-full rounded border border-[#ddd] px-3 py-2 text-sm">
                            <option value="">-- Choisir --</option>
                            <option value="maison_individuelle">Maison individuelle</option>
                            <option value="immeuble_collectif">Immeuble collectif</option>
                            <option value="extension">Extension</option>
                            <option value="commerce">Local commercial</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>

                    <div>
                        <label for="description_projet" class="mb-1 block text-sm font-medium text-[#333]">
                            Description du projet <span class="text-xs text-[#888]">(facultatif)</span>
                        </label>
                        <textarea id="description_projet" name="description_projet" rows="4" maxlength="1000"
                            class="w-full rounded border border-[#ddd] px-3 py-2 text-sm"></textarea>
                    </div>

                    <fieldset class="space-y-2">
                        <legend class="text-sm font-medium text-[#333]">Disposez-vous d’un titre foncier définitif ?</legend>
                        <label class="flex items-center gap-2 text-sm text-[#555]">
                            <input type="radio" name="titre_foncier_definitif" value="1" required>
                            Oui
                        </label>
                        <label class="flex items-center gap-2 text-sm text-[#555]">
                            <input type="radio" name="titre_foncier_definitif" value="0" required>
                            Non
                        </label>
                    </fieldset>

                    <fieldset class="space-y-3 border-t border-[#e8e8e8] pt-4">
                        <legend class="mb-3 text-sm font-semibold text-[#333]">Pièces du dossier</legend>
                        @foreach (\App\Enums\PieceDossier::cases() as $piece)
                            <div>
                                <label for="{{ $piece->value }}" class="mb-1 block text-xs text-[#555]">
                                    {{ $piece->libelle() }}
                                    @if ($piece === \App\Enums\PieceDossier::PreuvePaiement)
                                        <span class="text-[#888]">(facultative au dépôt)</span>
                                    @endif
                                </label>
                                <input id="{{ $piece->value }}" name="{{ $piece->value }}" type="file"
                                    accept=".pdf,.jpg,.jpeg,.png"
                                    class="block w-full text-xs text-[#666] file:mr-2 file:rounded file:border-0 file:bg-[#eef5ff] file:px-2 file:py-1 file:text-xs file:text-[#1e5aa8]">
                            </div>
                        @endforeach
                        <p class="text-xs text-[#666]">Les exemplaires papier des plans sont à déposer à la mairie. La signature et l’agrément de l’architecte sont vérifiés par le service instructeur.</p>
                        <p class="text-xs text-[#666]">À titre indicatif : timbre fiscal de 10 000 F CFA; taxe d’urbanisme de 1 000 à 5 000 F CFA, montant à confirmer auprès de la mairie. La plateforme n’encaisse pas les paiements.</p>
                        <p class="text-xs text-[#888]">Liste, montants et exigibilité de la provision de bail à confirmer auprès de la mairie de Keur Massar.</p>
                    </fieldset>

                    <button type="submit" id="btnSoumettre" disabled
                        class="w-full rounded-lg bg-[#3388ff] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1e5aa8] disabled:cursor-not-allowed disabled:opacity-50">
                        Soumettre la demande
                    </button>
                </form>

                <div id="retour" role="status" aria-live="polite" class="mt-4 hidden rounded-lg p-4 text-sm"></div>
            </div>

            <div class="rounded-lg border border-[#e8e8e8] bg-[#f9f9f9] p-4 text-xs text-[#666]">
                <p class="mb-1 font-semibold text-[#333]">Avant de soumettre</p>
                <p>La demande est analysée automatiquement par rapport aux zones inondables. Un agent instructeur examinera ensuite votre dossier.</p>
            </div>
        </div>
    </div>
</div>

<script>
    const map = L.map('map').setView([14.79, -17.32], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let zonesLayer = null;
    let quartiersLayer = null;
    const boutonsCouches = {};
    const basculesCouches = [
        { key: 'zones', couche: () => zonesLayer, actif: 'Masquer les zones inondables', inactif: 'Afficher les zones inondables', visibleInitialement: true },
        { key: 'quartiers', couche: () => quartiersLayer, actif: 'Masquer les quartiers', inactif: 'Afficher les quartiers', visibleInitialement: false }
    ];

    function creerControleCouches() {
        const controle = L.control({ position: 'topright' });
        controle.onAdd = function () {
            const conteneur = L.DomUtil.create('div', 'leaflet-bar');
            L.DomEvent.disableClickPropagation(conteneur);

            basculesCouches.forEach(bascule => {
                const bouton = L.DomUtil.create('button', '', conteneur);
                bouton.type = 'button';
                bouton.textContent = 'Chargement...';
                bouton.disabled = true;
                bouton.setAttribute('aria-pressed', String(bascule.visibleInitialement));
                bouton.style.cssText = 'display:block;width:100%;padding:6px 10px;background:#fff;border:none;cursor:pointer;font-size:13px;color:#333;white-space:nowrap;text-align:left;';
                boutonsCouches[bascule.key] = bouton;

                bouton.addEventListener('click', () => {
                    const couche = bascule.couche();
                    if (!couche) return;

                    if (map.hasLayer(couche)) {
                        map.removeLayer(couche);
                        bouton.textContent = bascule.inactif;
                        bouton.setAttribute('aria-pressed', 'false');
                    } else {
                        map.addLayer(couche);
                        bouton.textContent = bascule.actif;
                        bouton.setAttribute('aria-pressed', 'true');
                    }
                });
            });

            return conteneur;
        };
        controle.addTo(map);
    }

    function ajouterCouche(cle, couche, visibleInitialement) {
        const bascule = basculesCouches.find(item => item.key === cle);
        if (visibleInitialement) couche.addTo(map);

        const bouton = boutonsCouches[cle];
        if (bouton) {
            bouton.disabled = false;
            bouton.textContent = visibleInitialement ? bascule.actif : bascule.inactif;
            bouton.setAttribute('aria-pressed', String(visibleInitialement));
        }
    }

    creerControleCouches();

    const controlePosition = L.control({ position: 'topright' });
    controlePosition.onAdd = function () {
        const conteneur = L.DomUtil.create('div', 'leaflet-bar');
        L.DomEvent.disableClickPropagation(conteneur);

        const bouton = L.DomUtil.create('button', '', conteneur);
        bouton.type = 'button';
        bouton.textContent = '📍 Ma position';
        bouton.style.cssText = 'display:block;width:100%;padding:6px 10px;background:#fff;border:none;cursor:pointer;font-size:13px;color:#333;white-space:nowrap;text-align:left;';

        bouton.addEventListener('click', () => {
            if (!navigator.geolocation) {
                afficherRetour('La géolocalisation n’est pas supportée par ce navigateur.', 'erreur');
                return;
            }

            bouton.textContent = 'Recherche...';
            navigator.geolocation.getCurrentPosition(
                position => {
                    map.setView([position.coords.latitude, position.coords.longitude], 18);
                    bouton.textContent = '📍 Ma position';
                },
                error => {
                    bouton.textContent = '📍 Ma position';
                    const messages = {
                        1: 'Autorisation refusée. Vous pouvez naviguer sur la carte manuellement.',
                        2: 'Position indisponible. Réessayez.',
                        3: 'Délai dépassé. Réessayez.',
                    };
                    afficherRetour(messages[error.code] ?? 'Erreur de géolocalisation.', 'erreur');
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        });

        return conteneur;
    };
    controlePosition.addTo(map);

    fetch('/api/zones-inondables')
        .then(response => {
            if (!response.ok) throw new Error('Chargement des zones inondables impossible.');
            return response.json();
        })
        .then(data => {
            zonesLayer = L.geoJSON(data, {
                style: feature => {
                    const color = feature.properties.niveau_risque === 'élevé' ? '#d73027'
                        : feature.properties.niveau_risque === 'moyen' ? '#fc8d59' : '#fee08b';
                    return { color, fillColor: color, weight: 1, fillOpacity: 0.35 };
                }
            });
            ajouterCouche('zones', zonesLayer, true);
        })
        .catch(error => {
            if (boutonsCouches.zones) boutonsCouches.zones.textContent = 'Zones indisponibles';
            console.error(error);
        });

    fetch('/api/quartiers')
        .then(response => {
            if (!response.ok) throw new Error('Chargement des quartiers impossible.');
            return response.json();
        })
        .then(data => {
            const quartiersIndex = data.features;
            quartiersLayer = L.geoJSON(data, {
                style: { color: '#3388ff', weight: 1, fillOpacity: 0.05 },
                onEachFeature: (feature, layer) => {
                    layer.bindTooltip(feature.properties.nom ?? 'Quartier');
                }
            });
            ajouterCouche('quartiers', quartiersLayer, false);

            const datalist = document.getElementById('listeQuartiers');
            quartiersIndex
                .map(feature => feature.properties.nom)
                .filter(Boolean)
                .sort()
                .forEach(name => {
                    const option = document.createElement('option');
                    option.value = name;
                    datalist.appendChild(option);
                });
        })
        .catch(error => {
            if (boutonsCouches.quartiers) boutonsCouches.quartiers.textContent = 'Quartiers indisponibles';
            console.error(error);
        });

    document.getElementById('rechercheQuartier').addEventListener('change', event => {
        const name = event.target.value.trim();
        if (!name || !quartiersLayer) return;

        quartiersLayer.eachLayer(layer => {
            if (layer.feature.properties.nom === name) {
                map.fitBounds(layer.getBounds(), { padding: [20, 20] });
                layer.openTooltip();
            }
        });
    });

    const dessins = new L.FeatureGroup().addTo(map);
    let parcelleGeoJSON = null;

    map.addControl(new L.Control.Draw({
        draw: {
            polygon: { allowIntersection: false, showArea: true },
            polyline: false,
            rectangle: false,
            circle: false,
            marker: false,
            circlemarker: false
        },
        edit: { featureGroup: dessins, remove: true }
    }));

    map.on(L.Draw.Event.CREATED, event => {
        dessins.clearLayers();
        dessins.addLayer(event.layer);
        parcelleGeoJSON = event.layer.toGeoJSON().geometry;
        majEtat();
    });
    map.on(L.Draw.Event.EDITED, event => {
        event.layers.eachLayer(layer => parcelleGeoJSON = layer.toGeoJSON().geometry);
        majEtat();
    });
    map.on(L.Draw.Event.DELETED, () => {
        parcelleGeoJSON = null;
        majEtat();
    });

    function majEtat() {
        const hasParcel = Boolean(parcelleGeoJSON);
        document.getElementById('etatParcelle').textContent = hasParcel
            ? 'Parcelle tracée' : 'Aucune parcelle tracée';
        document.getElementById('btnSoumettre').disabled = !hasParcel;
    }

    async function lireReponse(response) {
        const payload = await response.json().catch(() => ({}));
        if (!response.ok) {
            const firstError = Object.values(payload.errors ?? {}).flat()[0];
            throw new Error(firstError ?? payload.message ?? 'La demande n’a pas pu aboutir.');
        }
        return payload;
    }

    document.getElementById('formPermis').addEventListener('submit', async event => {
        event.preventDefault();
        const type = document.getElementById('type_construction').value;
        const token = window.apiToken;

        if (!parcelleGeoJSON) return;
        if (!type) {
            afficherRetour('Veuillez choisir un type de construction.', 'erreur');
            return;
        }
        if (!document.querySelector('input[name="titre_foncier_definitif"]:checked')) {
            afficherRetour('Veuillez indiquer si vous disposez d’un titre foncier définitif.', 'erreur');
            return;
        }
        const selectDemandeur = document.getElementById('demandeur_id');
        const demandeurId = selectDemandeur ? selectDemandeur.value : null;
        if (selectDemandeur && !demandeurId) {
            afficherRetour('Veuillez choisir le citoyen demandeur.', 'erreur');
            return;
        }
        if (!token) {
            afficherRetour('Connectez-vous pour soumettre votre demande. Utilisez le lien Connexion en haut de la page.', 'erreur');
            return;
        }

        const button = document.getElementById('btnSoumettre');
        const description = document.getElementById('description_projet').value || null;
        button.disabled = true;
        button.textContent = 'Envoi en cours...';

        const headers = {
            'Accept': 'application/json',
            'Authorization': `Bearer ${token}`
        };
        const jsonHeaders = {
            ...headers,
            'Content-Type': 'application/json',
        };
        let parcelId = null;

        try {
            const parcelResponse = await fetch('/api/parcelles', {
                method: 'POST',
                headers: jsonHeaders,
                body: JSON.stringify({
                    geom: parcelleGeoJSON.coordinates[0],
                    type_construction: type,
                    description_projet: description,
                    demandeur_id: demandeurId,
                })
            });
            const parcel = await lireReponse(parcelResponse);
            parcelId = parcel.id ?? parcel.properties?.id;
            if (!parcelId) throw new Error('La parcelle a été créée sans identifiant exploitable.');

            const demandeFormData = new FormData();
            demandeFormData.append('parcelle_id', parcelId);
            demandeFormData.append('type_construction', type);
            demandeFormData.append('description_projet', description ?? '');
            if (demandeurId) {
                demandeFormData.append('demandeur_id', demandeurId);
            }
            demandeFormData.append(
                'titre_foncier_definitif',
                document.querySelector('input[name="titre_foncier_definitif"]:checked')?.value ?? '0'
            );

            @foreach (\App\Enums\PieceDossier::cases() as $piece)
                const {{ $piece->value }}File = document.getElementById('{{ $piece->value }}').files[0];
                if ({{ $piece->value }}File) demandeFormData.append('{{ $piece->value }}', {{ $piece->value }}File);
            @endforeach

            const requestResponse = await fetch('/api/demandes-permis', {
                method: 'POST',
                headers,
                body: demandeFormData,
            });
            const request = await lireReponse(requestResponse);

            const riskMessage = request.en_zone_inondable
                ? `Parcelle située en zone inondable (risque ${request.niveau_risque_detecte ?? 'à vérifier'}). Le dossier sera examiné avec une attention particulière.`
                : 'Parcelle hors zone inondable détectée.';
            afficherRetour(`Demande n° ${request.id} enregistrée. ${riskMessage}`, 'succes');
            document.getElementById('formPermis').reset();
            dessins.clearLayers();
            parcelleGeoJSON = null;
            majEtat();
        } catch (error) {
            const prefix = parcelId ? `La parcelle n° ${parcelId} a été créée, mais ` : '';
            afficherRetour(prefix + error.message, 'erreur');
        } finally {
            button.textContent = 'Soumettre la demande';
            button.disabled = !parcelleGeoJSON;
        }
    });

    function afficherRetour(message, type) {
        const feedback = document.getElementById('retour');
        feedback.className = 'mt-4 rounded-lg p-4 text-sm ' +
            (type === 'succes' ? 'bg-[#e8f8e8] text-[#157a3f]' : 'bg-[#ffe8e8] text-[#b8220a]');
        feedback.textContent = message;
    }
</script>
@endsection
