@extends('layouts.app')

@section('title', 'Carte des inondations')

@section('content')
<div class="relative">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>
    
    <style>
        #map { height: 100vh; width: 100%; }
        body { margin: 0; }
        .search-box {
            position: absolute; top: 10px; left: 60px; z-index: 1000;
            background: white; padding: 8px; border-radius: 4px; box-shadow: 0 1px 5px rgba(0,0,0,0.4);
        }
        .draw-info {
            position: absolute; bottom: 20px; left: 60px; z-index: 1000;
            background: white; padding: 12px; border-radius: 4px; box-shadow: 0 1px 5px rgba(0,0,0,0.4);
            max-width: 300px; font-size: 12px;
        }
        .draw-info button {
            background: #3388ff; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; margin-top: 8px;
        }
        .legende-carte {
            position: absolute; bottom: 20px; right: 20px; z-index: 1000;
            background: white; padding: 12px 16px; border-radius: 6px;
            box-shadow: 0 1px 5px rgba(0,0,0,0.4); font-size: 13px; max-width: 240px;
        }
        .legende-carte strong { display: block; margin-bottom: 8px; }
        .zones-toggle-button {
            display: block;
            width: 100%;
            padding: 6px 10px;
            border: 0;
            background: #fff;
            color: #333;
            cursor: pointer;
            font-size: 13px;
            white-space: nowrap;
            text-align: left;
        }
        .zones-toggle-button:disabled { color: #888; cursor: wait; }
        .legende-ligne { margin-bottom: 6px; }
        .legende-swatch {
            display: inline-block; width: 14px; height: 14px; vertical-align: middle; margin-right: 6px;
        }
        .legende-quartiers { border: 2px solid #3388ff; }
        .legende-signalement {
            width: 12px; height: 12px; border-radius: 50%; background: #0066cc; border: 1px solid #000;
        }
        .legende-carte hr { margin: 8px 0; }
        @media (max-width: 600px) {
            .legende-carte {
                bottom: 64px; right: 10px; max-width: 180px; padding: 9px 11px; font-size: 11px;
            }
            .legende-carte strong { margin-bottom: 5px; }
        }
    </style>

    <div class="search-box">
        <input type="text" id="rechercheQuartier" list="listeQuartiers" placeholder="Rechercher un quartier...">
        <datalist id="listeQuartiers"></datalist>
    </div>

    <div class="draw-info" id="draw-info"></div>
    <div id="map"></div>
    <div class="legende-carte" aria-label="Légende de la carte">
        <strong>Légende</strong>
        <div id="legendeZones">
        <div class="legende-ligne">
            <span class="legende-swatch" style="background:#d73027; border:1px solid #d73027;"></span>
            Risque élevé (médiane HAND &lt; 1 m)
        </div>
        <div class="legende-ligne">
            <span class="legende-swatch" style="background:#fc8d59; border:1px solid #fc8d59;"></span>
            Risque moyen (médiane HAND 1 à &lt; 2 m)
        </div>
        <div class="legende-ligne" style="margin-bottom:10px;">
            <span class="legende-swatch" style="background:#fee08b; border:1px solid #fee08b;"></span>
            Risque faible (médiane HAND 2 à &lt; 3 m)
        </div>
        <hr>
        </div>
        <div id="legendeQuartiers" class="legende-ligne">
            <span class="legende-swatch legende-quartiers"></span>
            Quartiers
        </div>
        <div>
            <span class="legende-swatch legende-signalement"></span>
            Inondation signalée
        </div>
    </div>

    <script>
        // Vérifier le token
        console.log('Token présent ?', !!window.apiToken);
        if (!window.apiToken) {
            console.warn('⚠️ Aucun token - certaines fonctionnalités ne marcheront pas');
        }

        // ========== INITIALISATION CARTE ==========
        const map = L.map('map').setView([14.79, -17.32], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // ========== LEAFLET.DRAW ==========
        const drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);

        const drawControl = new L.Control.Draw({
            draw: {
                polygon: true,
                polyline: false,
                rectangle: false,
                circle: false,
                marker: false,
            },
            edit: {
                featureGroup: drawnItems,
                remove: true,
            }
        });
        map.addControl(drawControl);

        map.on('draw:created', function (e) {
            const layer = e.layer;
            drawnItems.addLayer(layer);
            afficherFormulaireCreationParcelle(layer.toGeoJSON());
        });

        map.on('draw:edited', function (e) {
            const layers = e.layers;
            layers.eachLayer(layer => {
                afficherFormulaireCreationParcelle(layer.toGeoJSON());
            });
        });

        function afficherFormulaireCreationParcelle(geojson) {
            const infoBox = document.getElementById('draw-info');
            infoBox.innerHTML = `
                <strong>Nouvelle parcelle dessinée</strong><br>
                <label>Type de construction :</label><br>
                <input type="text" id="typeConstruction" placeholder="Ex: Maison R+1" style="width: 100%; padding: 4px; margin: 4px 0;">
                <label>Description (optionnel) :</label><br>
                <textarea id="descriptionProjet" placeholder="Détails du projet..." style="width: 100%; padding: 4px; margin: 4px 0; height: 60px;"></textarea>
                <button onclick="envoyerParcelle('${JSON.stringify(geojson).replace(/"/g, '&quot;')}')">Créer la parcelle</button>
                <button onclick="annulerDessin()" style="background: #999; margin-left:4px;">Annuler</button>
            `;
        }

        function envoyerParcelle(geojson) {
            const typeConstruction = document.getElementById('typeConstruction').value.trim();
            if (!typeConstruction) {
                alert('Le type de construction est obligatoire');
                return;
            }

            const geoObj = JSON.parse(geojson);
            const token = window.apiToken;
            if (!token) {
                alert('Vous devez être connecté pour créer une parcelle.');
                return;
            }

            fetch('/api/parcelles', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`,
                },
                body: JSON.stringify({
                    geom: geoObj.geometry,
                    type_construction: typeConstruction,
                    description_projet: document.getElementById('descriptionProjet').value || null,
                }),
            })
            .then(r => r.json())
            .then(data => {
                const parcelleId = data.id ?? data.properties?.id;
                if (parcelleId) {
                    alert(`Parcelle créée avec l'ID #${parcelleId}\nVous pouvez maintenant créer une demande de permis.`);
                    annulerDessin();
                } else {
                    alert('Erreur : ' + JSON.stringify(data));
                }
            })
            .catch(err => alert('Erreur réseau : ' + err));
        }

        function annulerDessin() {
            drawnItems.clearLayers();
            document.getElementById('draw-info').innerHTML = '';
        }

        // ========== COULEURS RISQUE ==========
        function couleurRisque(niveau) {
            return niveau === 'élevé' ? '#d73027'
                 : niveau === 'moyen' ? '#fc8d59'
                 : '#fee08b';
        }

        // ========== VARIABLES GLOBALES ==========
        let quartiersLayer = null, zonesLayer = null, inondationsLayer = null;
        const boutonsCouches = {};
        let quartiersData;
        let quartierSurligne = null;
        const styleQuartierDefaut = { color: '#3388ff', weight: 1, fillOpacity: 0.05 };
        const styleQuartierSurligne = { color: '#ff7800', weight: 3, fillOpacity: 0.25 };

        const basculesCouches = [
            { key: 'zones', couche: () => zonesLayer, actif: 'Masquer les zones inondables', inactif: 'Afficher les zones inondables', legende: 'legendeZones' },
            { key: 'quartiers', couche: () => quartiersLayer, actif: 'Masquer les quartiers', inactif: 'Afficher les quartiers', legende: 'legendeQuartiers' }
        ];

        function creerControleCouches() {
            const controle = L.control({ position: 'topright' });
            controle.onAdd = function () {
            const conteneur = L.DomUtil.create('div', 'leaflet-bar');
            L.DomEvent.disableClickPropagation(conteneur);

            basculesCouches.forEach(bascule => {
                const bouton = L.DomUtil.create('button', 'zones-toggle-button', conteneur);
                bouton.type = 'button';
                bouton.textContent = 'Chargement...';
                bouton.disabled = true;
                bouton.setAttribute('aria-pressed', 'true');
                boutonsCouches[bascule.key] = bouton;

                bouton.addEventListener('click', () => {
                    const couche = bascule.couche();
                    if (!couche) return;

                    if (map.hasLayer(couche)) {
                        map.removeLayer(couche);
                        bouton.textContent = bascule.inactif;
                        bouton.setAttribute('aria-pressed', 'false');
                        document.getElementById(bascule.legende).style.display = 'none';
                    } else {
                        map.addLayer(couche);
                        bouton.textContent = bascule.actif;
                        bouton.setAttribute('aria-pressed', 'true');
                        document.getElementById(bascule.legende).style.display = '';
                    }
                });
            });

            return conteneur;
            };
            controle.addTo(map);
        }

        function ajouterCouche(cle, couche) {
            const bascule = basculesCouches.find(item => item.key === cle);
            couche.addTo(map);
            if (boutonsCouches[cle]) {
                boutonsCouches[cle].disabled = false;
                boutonsCouches[cle].textContent = bascule.actif;
            }
        }

        creerControleCouches();

        // ========== CHARGER QUARTIERS ==========
        fetch('/api/quartiers')
            .then(r => r.json())
            .then(data => {
                quartiersData = data;
                quartiersLayer = L.geoJSON(data, {
                    style: styleQuartierDefaut,
                    onEachFeature: (feature, layer) => {
                        layer.bindPopup(`<strong>${feature.properties.nom}</strong>`);
                    }
                });
                ajouterCouche('quartiers', quartiersLayer);

                // Remplir autocomplétation
                const datalist = document.getElementById('listeQuartiers');
                data.features
                    .map(f => f.properties.nom)
                    .sort()
                    .forEach(nom => {
                        const option = document.createElement('option');
                        option.value = nom;
                        datalist.appendChild(option);
                    });
            })
            .catch(err => console.error('❌ Erreur quartiers:', err));

        // ========== CHARGER ZONES INONDABLES ✅ ==========
        fetch('/api/zones-inondables')
            .then(r => r.json())
            .then(data => {
                console.log('✓ Zones inondables chargées:', data.features.length);

                if (data.features.length === 0) {
                    console.warn('⚠️ Aucune zone inondable trouvée');
                    boutonsCouches.zones.textContent = 'Aucune zone disponible';
                    return;
                }

                // ✅ PAS DE TRANSFORMATION - données déjà en WGS84
                zonesLayer = L.geoJSON(data, {
                    style: (feature) => {
                        const niveau = feature.properties.niveau_risque;
                        return {
                            color: couleurRisque(niveau),
                            fillColor: couleurRisque(niveau),
                            weight: 2,
                            opacity: 0.8,
                            fillOpacity: 0.4
                        };
                    },
                    onEachFeature: (feature, layer) => {
                        layer.bindPopup(`
                            <strong>${feature.properties.nom}</strong><br>
                            Risque : <strong>${feature.properties.niveau_risque}</strong><br>
                            Source : ${feature.properties.source}
                        `);
                    }
                });

                ajouterCouche('zones', zonesLayer);
                console.log('✓ Zones inondables affichées sur la carte');
            })
            .catch(err => {
                boutonsCouches.zones.textContent = 'Zones indisponibles';
                console.error('❌ Erreur zones:', err);
            });

        // ========== CHARGER INONDATIONS DÉCLARÉES ==========
        const echapperHtml = valeur => String(valeur).replace(/[&<>"']/g, caractere => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[caractere]);

        fetch('/api/inondations-declarees', {
            headers: {
                'Authorization': `Bearer ${window.apiToken || ''}`
            }
        })
            .then(r => {
                if (!r.ok) {
                    console.warn(`Statut ${r.status}:`, r.statusText);
                    return null;
                }
                return r.json();
            })
            .then(data => {
                if (!data || !data.features || data.features.length === 0) {
                    console.log('Aucune déclaration');
                    return;
                }

                console.log('✓ Déclarations chargées:', data.features.length);
                
                inondationsLayer = L.geoJSON(data, {
                    pointToLayer: (feature, latlng) => L.circleMarker(latlng, {
                        radius: 6,
                        fillColor: '#0066cc',
                        color: '#000',
                        weight: 1,
                        fillOpacity: 0.8
                    }),
                    onEachFeature: (feature, layer) => {
                        layer.bindPopup(`
                            <strong>Inondation signalée</strong><br>
                            Type : ${echapperHtml(feature.properties.type_inondation ?? 'Non renseigné')}<br>
                            Date : ${new Date(feature.properties.date_declaration).toLocaleString('fr-FR')}
                        `);
                    }
                }).addTo(map);

                console.log('✓ Déclarations affichées');
            })
            .catch(err => console.error('❌ Erreur déclarations:', err));

        // ========== RECHERCHE QUARTIER ==========
        function rechercherQuartier(nomExact) {
            if (!quartiersLayer) return;

            if (quartierSurligne) {
                quartierSurligne.setStyle(styleQuartierDefaut);
                quartierSurligne = null;
            }

            let trouve = null;
            quartiersLayer.eachLayer(layer => {
                if (layer.feature.properties.nom === nomExact) {
                    trouve = layer;
                }
            });

            if (trouve) {
                trouve.setStyle(styleQuartierSurligne);
                quartierSurligne = trouve;
                map.fitBounds(trouve.getBounds());
                trouve.openPopup();
            }
        }

        function reinitialiserRecherche() {
            document.getElementById('rechercheQuartier').value = '';
            if (quartierSurligne) {
                quartierSurligne.setStyle(styleQuartierDefaut);
                quartierSurligne = null;
            }

            if (quartiersLayer) {
                map.fitBounds(quartiersLayer.getBounds());
            }
        }

        document.getElementById('rechercheQuartier').addEventListener('change', function (e) {
            if (e.target.value.trim() === '') {
                reinitialiserRecherche();
            } else {
                rechercherQuartier(e.target.value.trim());
            }
        });
    </script>
</div>
@endsection