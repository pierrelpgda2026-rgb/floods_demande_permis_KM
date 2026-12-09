function ajouterFondsCarte(map) {
        const attributionPlan = '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>';
        const attributionSatellite = 'Tiles &copy; Esri — Source: Esri, Maxar, Earthstar Geographics, and the GIS User Community';
        const attributionNoms = '&copy; Esri';

        const plan = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: attributionPlan
        });
        const satellite = L.tileLayer(
            'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxNativeZoom: 18,
                maxZoom: 20,
                attribution: attributionSatellite
            }
        );
        const satelliteAvecNoms = L.layerGroup([
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxNativeZoom: 18,
                maxZoom: 20,
                attribution: attributionSatellite
            }),
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                maxNativeZoom: 18,
                maxZoom: 20,
                attribution: attributionNoms
            })
        ]);

        plan.addTo(map);
        L.control.layers({
            'Plan': plan,
            'Satellite': satellite,
            'Satellite + noms': satelliteAvecNoms
        }, null, { position: 'topright' }).addTo(map);
}
