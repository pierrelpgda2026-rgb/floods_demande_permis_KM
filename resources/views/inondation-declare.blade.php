@extends('layouts.app')

@section('content')
<div style="max-width: 1400px; margin: 0 auto; padding: 20px;">
    <h1 style="margin-bottom: 10px;">Déclarer une inondation</h1>
    <p style="color: #666; margin-bottom: 30px;">Cliquez sur la carte pour indiquer le lieu de l'inondation, ou recherchez un quartier.</p>

    <!-- SECTION RECHERCHE -->
    <div style="margin-bottom: 20px;">
        <input type="text" id="rechercheQuartier" list="listeQuartiers" placeholder="Rechercher un quartier..." style="width: 100%; max-width: 400px; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
        <datalist id="listeQuartiers"></datalist>
        <x-button type="button" variant="secondary" size="sm" onclick="resetRecherche()" class="ml-2">Réinitialiser</x-button>
    </div>

    <!-- LAYOUT PRINCIPAL -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; grid-template-rows: auto; min-height: 600px;">
        
        <!-- COLONNE GAUCHE : CARTE -->
        <div>
            <div id="map" style="height: 500px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border: 1px solid #ddd; width: 100%;"></div>

            <div style="margin-top: 15px; padding: 12px; background: #f0f0f0; border-radius: 4px; font-size: 14px;">
                <strong>Localisation sélectionnée :</strong><br>
                Latitude : <span id="coordLat">-</span><br>
                Longitude : <span id="coordLon">-</span><br>
                Quartier : <span id="coordQuartier">-</span>
            </div>
        </div>

        <!-- COLONNE DROITE : FORMULAIRE -->
        <div>
            @php
                $modeAgentAutorise = request()->query('saisie') === 'agent'
                    && in_array(auth()->user()?->role, ['agent_instructeur', 'administrateur'], true);
            @endphp
            <form id="formulaireDeclaration" data-mode-agent="{{ $modeAgentAutorise ? 'true' : 'false' }}" style="display: flex; flex-direction: column; gap: 15px;">
                @csrf

                <div id="bandeau-agent" class="{{ $modeAgentAutorise ? '' : 'hidden' }} mb-4 rounded-lg bg-[#e8f4ff] p-3 text-sm text-[#1e5aa8]">
                    Saisie pour le compte d'un signalement reçu par téléphone, WhatsApp ou au guichet.
                </div>

                <div id="bloc-canal" class="{{ $modeAgentAutorise ? '' : 'hidden' }} mb-4">
                    <label for="canal" class="mb-1 block text-sm font-medium">Reçu par</label>
                    <select id="canal" name="canal" {{ $modeAgentAutorise ? 'required' : '' }}
                            class="w-full rounded border border-[#ddd] px-3 py-2 text-sm">
                        <option value="">-- Choisir un canal --</option>
                        <option value="telephone">Téléphone (Allô Inondation)</option>
                        <option value="whatsapp">WhatsApp</option>
                        <option value="guichet">Guichet de la mairie</option>
                    </select>
                </div>

                <div class="mb-4">
                    <button type="button" id="btnPosition"
                        class="rounded-lg bg-[#3388ff] px-4 py-2 text-white hover:bg-[#1e5aa8]">
                        📍 Détecter ma position
                    </button>
                    <p id="statutPosition" class="mt-2 text-sm text-[#666]"></p>
                </div>

                <input type="hidden" id="latitude" name="latitude">
                <input type="hidden" id="longitude" name="longitude">

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: bold;">Nom *</label>
                    <input type="text" id="nom" name="nom" required placeholder="Nom" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: bold;">Prénom *</label>
                    <input type="text" id="prenom" name="prenom" required placeholder="Prénom" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                </div>

                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: bold;">Téléphone *</label>
                    <input type="tel" id="telephone" name="telephone" required placeholder="Ex : 77 123 45 67" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box;">
                </div>

                <div class="mb-4">
                    <label for="type_inondation" class="block font-semibold mb-1">
                        Type d'inondation <span class="text-[#d73027]">*</span>
                    </label>
                    <select id="type_inondation" name="type_inondation" required
                        class="w-full rounded border border-[#ddd] px-3 py-2">
                        <option value="">-- Choisir --</option>
                        <option value="pluie_intense">Pluies intenses</option>
                        <option value="tuyau_casse">Tuyau cassé / fuite d'eau</option>
                        <option value="canal_bouche">Canal ou caniveau bouché</option>
                        <option value="debordement_cours_eau">Débordement de cours d'eau</option>
                        <option value="remontee_nappe">Remontée de nappe</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>

                <div id="bloc-type-autre" class="mb-4 hidden">
                    <label for="type_autre" class="block font-semibold mb-1">Précisez le type</label>
                    <input type="text" id="type_autre" name="type_autre" maxlength="100"
                        class="w-full rounded border border-[#ddd] px-3 py-2">
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Photo de la zone inondée <span class="text-[#d73027]">*</span></label>
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" required
                        class="w-full rounded border border-[#ddd] px-3 py-2">
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Description <span class="text-[#888] text-sm">(facultatif)</span></label>
                    <textarea id="description" name="description" rows="3" maxlength="1000"
                        class="w-full rounded border border-[#ddd] px-3 py-2"></textarea>
                </div>

                <div>
                    <p style="margin: 0; color: #666; font-size: 13px;">Ces informations servent uniquement à vérifier votre signalement.</p>
                </div>

                <x-button type="submit" variant="danger" size="lg" class="mt-2 w-full">
                    📍 Envoyer la déclaration
                </x-button>

                <div id="message" style="padding: 12px; border-radius: 4px; display: none; text-align: center; font-size: 14px;"></div>
            </form>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Initialiser la carte
    const map = L.map('map').setView([14.79, -17.32], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let quartiersLayer = null, zonesLayer = null, marqueur;
    let quartiersData = [];
    const boutonsCouches = {};
    const basculesCouches = [
        { key: 'zones', couche: () => zonesLayer, actif: 'Masquer les zones inondables', inactif: 'Afficher les zones inondables' },
        { key: 'quartiers', couche: () => quartiersLayer, actif: 'Masquer les quartiers', inactif: 'Afficher les quartiers' },
    ];

    const controleCouches = L.control({ position: 'topright' });
    controleCouches.onAdd = function () {
        const conteneur = L.DomUtil.create('div', 'leaflet-bar');
        L.DomEvent.disableClickPropagation(conteneur);

        basculesCouches.forEach(bascule => {
            const bouton = L.DomUtil.create('button', '', conteneur);
            bouton.type = 'button';
            bouton.textContent = 'Chargement...';
            bouton.disabled = true;
            bouton.setAttribute('aria-pressed', 'true');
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
    controleCouches.addTo(map);

    function ajouterCouche(cle, couche) {
        const bascule = basculesCouches.find(item => item.key === cle);
        couche.addTo(map);
        boutonsCouches[cle].disabled = false;
        boutonsCouches[cle].textContent = bascule.actif;
    }

    // Charger les quartiers
    fetch('/api/quartiers')
        .then(r => r.json())
        .then(data => {
            quartiersData = data.features;

            quartiersLayer = L.geoJSON(data, {
                interactive: false,
                style: {
                    color: '#3388ff',
                    weight: 2,
                    fillOpacity: 0.1
                },
                onEachFeature: (feature, layer) => {
                    layer.bindTooltip(`<strong>${feature.properties.nom}</strong>`, {
                        permanent: false,
                        sticky: true
                    });
                }
            });
            ajouterCouche('quartiers', quartiersLayer);

            // Remplir la datalist des quartiers
            const datalist = document.getElementById('listeQuartiers');
            data.features.forEach(f => {
                const option = document.createElement('option');
                option.value = f.properties.nom;
                datalist.appendChild(option);
            });
        })
        .catch(error => {
            boutonsCouches.quartiers.textContent = 'Quartiers indisponibles';
            console.error('Erreur de chargement des quartiers :', error);
        });

    // Charger les zones inondables
    fetch('/api/zones-inondables')
        .then(r => r.json())
        .then(data => {
            zonesLayer = L.geoJSON(data, {
                interactive: false,
                style: (f) => ({
                    color: f.properties.niveau_risque === 'élevé' ? '#d73027' : f.properties.niveau_risque === 'moyen' ? '#fc8d59' : '#fee08b',
                    fillColor: f.properties.niveau_risque === 'élevé' ? '#d73027' : f.properties.niveau_risque === 'moyen' ? '#fc8d59' : '#fee08b',
                    weight: 1,
                    fillOpacity: 0.3
                }),
                onEachFeature: (feature, layer) => {
                    layer.bindTooltip(`<strong>Zone ${feature.properties.niveau_risque}</strong>`, {
                        permanent: false,
                        sticky: true
                    });
                }
            });
            ajouterCouche('zones', zonesLayer);
        })
        .catch(error => {
            boutonsCouches.zones.textContent = 'Zones indisponibles';
            console.error('Erreur de chargement des zones inondables :', error);
        });

    const btnPosition = document.getElementById('btnPosition');
    const statutPosition = document.getElementById('statutPosition');
    const form = document.getElementById('formulaireDeclaration');
    const modeAgent = form.dataset.modeAgent === 'true'
        && new URLSearchParams(window.location.search).get('saisie') === 'agent';
    const selectType = document.getElementById('type_inondation');
    const blocAutre = document.getElementById('bloc-type-autre');

    selectType.addEventListener('change', () => {
        blocAutre.classList.toggle('hidden', selectType.value !== 'autre');
    });

    btnPosition.addEventListener('click', () => {
        if (!navigator.geolocation) {
            statutPosition.textContent = 'La géolocalisation n\'est pas supportée par ce navigateur. Cliquez sur la carte.';
            return;
        }

        statutPosition.textContent = 'Recherche de votre position...';

        navigator.geolocation.getCurrentPosition(
            (pos) => {
                const { latitude, longitude, accuracy } = pos.coords;
                document.getElementById('latitude').value = latitude.toFixed(6);
                document.getElementById('longitude').value = longitude.toFixed(6);

                statutPosition.textContent =
                    `Position détectée (précision ≈ ${Math.round(accuracy)} m). Vérifiez-la sur la carte.`;

                const lat = latitude;
                const lon = longitude;

                if (marqueur) map.removeLayer(marqueur);
                marqueur = L.marker([lat, lon], {
                    icon: L.icon({
                        iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
                        shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                        iconSize: [25, 41],
                        shadowSize: [41, 41],
                        iconAnchor: [12, 41],
                        popupAnchor: [1, -34]
                    })
                }).addTo(map);

                map.setView([lat, lon], 16);
                document.getElementById('coordLat').textContent = lat.toFixed(6);
                document.getElementById('coordLon').textContent = lon.toFixed(6);
                detecterQuartier(lat, lon);
            },
            (err) => {
                const messages = {
                    1: 'Autorisation refusée. Vous pouvez cliquer directement sur la carte.',
                    2: 'Position indisponible. Réessayez ou cliquez sur la carte.',
                    3: 'Délai dépassé. Réessayez.',
                };
                statutPosition.textContent = messages[err.code] ?? 'Erreur de géolocalisation.';
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0,
            }
        );
    });

    // Cliquer sur la carte pour sélectionner un point
    map.on('click', (e) => {
        const lat = e.latlng.lat;
        const lon = e.latlng.lng;

        document.getElementById('latitude').value = lat.toFixed(6);
        document.getElementById('longitude').value = lon.toFixed(6);

        // Détecter le quartier
        detecterQuartier(lat, lon);

        // Ajouter un marqueur
        if (marqueur) map.removeLayer(marqueur);
        marqueur = L.marker([lat, lon], {
            icon: L.icon({
                iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
                shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                iconSize: [25, 41],
                shadowSize: [41, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34]
            })
        }).addTo(map);

        // Mettre à jour l'affichage des coords
        document.getElementById('coordLat').textContent = lat.toFixed(4);
        document.getElementById('coordLon').textContent = lon.toFixed(4);
    });

    function detecterQuartier(lat, lon) {
        // Réinitialiser
        document.getElementById('coordQuartier').textContent = '-';

        // Vérifier quel quartier contient ce point
        for (let feature of quartiersData) {
            if (feature.geometry.type === 'MultiPolygon') {
                for (let polygon of feature.geometry.coordinates) {
                    if (pointInPolygon([lon, lat], polygon[0])) {
                        document.getElementById('coordQuartier').textContent = feature.properties.nom;
                        return;
                    }
                }
            } else if (feature.geometry.type === 'Polygon') {
                if (pointInPolygon([lon, lat], feature.geometry.coordinates[0])) {
                    document.getElementById('coordQuartier').textContent = feature.properties.nom;
                    return;
                }
            }
        }
    }

    // Algorithme ray casting pour vérifier si un point est dans un polygone
    function pointInPolygon(point, polygon) {
        const [lon, lat] = point;
        let inside = false;

        for (let i = 0, j = polygon.length - 1; i < polygon.length; j = i++) {
            const [xi, yi] = polygon[i];
            const [xj, yj] = polygon[j];

            const intersect = ((yi > lat) !== (yj > lat)) && (lon < (xj - xi) * (lat - yi) / (yj - yi) + xi);
            if (intersect) inside = !inside;
        }

        return inside;
    }

    // Recherche de quartier
    document.getElementById('rechercheQuartier').addEventListener('change', function() {
        const nom = this.value.trim();
        if (!nom) return;

        const quartier = quartiersData.find(f => f.properties.nom === nom);
        if (!quartier) return;

        // Zoom sur le quartier
        const bounds = L.geoJSON(quartier).getBounds();
        map.fitBounds(bounds);

        // Surbriller le quartier
        if (quartiersLayer) {
            quartiersLayer.eachLayer(layer => {
                if (layer.feature.properties.nom === nom) {
                    layer.setStyle({ fillOpacity: 0.5, fillColor: '#ff9800', weight: 3 });
                } else {
                    layer.setStyle({ fillOpacity: 0.1, fillColor: '#3388ff', weight: 2 });
                }
            });
        }
    });

    function resetRecherche() {
        document.getElementById('rechercheQuartier').value = '';
        if (quartiersLayer) {
            quartiersLayer.eachLayer(layer => {
                layer.setStyle({ fillOpacity: 0.1, fillColor: '#3388ff', weight: 2 });
            });
        }
        map.fitBounds(L.geoJSON({features: quartiersData}).getBounds());
    }

    // Soumettre le formulaire
    form.addEventListener('submit', async (e) => {
        if (!document.getElementById('latitude').value) {
            statutPosition.textContent = 'Veuillez détecter votre position ou cliquer sur la carte.';
            e.preventDefault();
            return;
        }

        e.preventDefault();

        const photo = document.getElementById('photo').files[0];
        if (!photo) {
            statutPosition.textContent = 'La photo est obligatoire.';
            e.preventDefault();
            return;
        }

        const formData = new FormData();
        formData.append('latitude', document.getElementById('latitude').value);
        formData.append('longitude', document.getElementById('longitude').value);
        formData.append('description', document.getElementById('description').value);
        formData.append('type_inondation', selectType.value);
        formData.append('type_autre', document.getElementById('type_autre').value);
        formData.append('nom', document.getElementById('nom').value);
        formData.append('prenom', document.getElementById('prenom').value);
        formData.append('telephone', document.getElementById('telephone').value);
        formData.append('photo', photo);
        if (modeAgent) {
            formData.append('canal', document.getElementById('canal').value);
        }

        const headers = {};
        if (window.apiToken) {
            headers['Authorization'] = `Bearer ${window.apiToken}`;
        }

        const msgBox = document.getElementById('message');
        let response;
        try {
            response = await fetch('/api/inondations-declarees', {
                method: 'POST',
                headers: headers,
                body: formData,
            });
        } catch (error) {
            msgBox.style.background = '#ffe8e8';
            msgBox.style.color = '#d73027';
            msgBox.textContent = 'Erreur réseau : ' + error.message;
            msgBox.style.display = 'block';
            return;
        }

        let result;
        try {
            result = await response.json();
        } catch (error) {
            msgBox.style.background = '#ffe8e8';
            msgBox.style.color = '#d73027';
            msgBox.textContent = 'Erreur : réponse invalide du serveur.';
            msgBox.style.display = 'block';
            return;
        }

        if (!response.ok || !result.id) {
            msgBox.style.background = '#ffe8e8';
            msgBox.style.color = '#d73027';
            msgBox.textContent = 'Erreur : ' + (result.message || JSON.stringify(result));
            msgBox.style.display = 'block';
            return;
        }

        msgBox.style.background = '#e8f8e8';
        msgBox.style.color = '#157a3f';
        msgBox.innerHTML = `<strong>✓ Votre déclaration a été enregistrée.</strong><br>Numéro : #${result.id}<br><strong>Code de suivi : ${result.code_suivi}</strong><br><small>Conservez ce code pour suivre votre déclaration sur <a href="/suivi-declaration">la page de suivi</a>.</small>`;
        msgBox.style.display = 'block';
        form.reset();
        document.getElementById('bloc-type-autre')?.classList.add('hidden');
    });

    // Redimensionner la carte au chargement
    setTimeout(() => map.invalidateSize(), 100);
</script>

<style>
    @media (max-width: 1024px) {
        [style*="grid-template-columns: 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection