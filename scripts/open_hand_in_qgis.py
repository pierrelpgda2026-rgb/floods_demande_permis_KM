from pathlib import Path
import sys

from qgis.core import (
    QgsApplication,
    QgsCoordinateReferenceSystem,
    QgsCoordinateTransform,
    QgsProject,
    QgsReferencedRectangle,
    QgsRasterLayer,
    QgsSingleBandGrayRenderer,
    QgsSingleSymbolRenderer,
    QgsFillSymbol,
    QgsRectangle,
    QgsVectorLayer,
)


ROOT = Path(__file__).resolve().parents[1]
DEM_PATH = ROOT / "storage" / "app" / "data" / "srtm_keur_massar.tif"
PROJECT_PATH = ROOT / "storage" / "app" / "hand_validation.qgz"
API_BASE = "http://127.0.0.1:8000/api"


app = QgsApplication([], False)
app.initQgis()

project = QgsProject.instance()
project.clear()
project_crs = QgsCoordinateReferenceSystem("EPSG:32628")
project.setCrs(project_crs)
project.setTitle("Validation HAND - Keur Massar")

# Show elevation below the flood polygons for a direct terrain comparison.
dem = QgsRasterLayer(str(DEM_PATH), "MNT SRTM - Keur Massar")
if not dem.isValid():
    raise RuntimeError(f"MNT illisible par QGIS : {DEM_PATH}")
renderer = QgsSingleBandGrayRenderer(dem.dataProvider(), 1)
dem.setRenderer(renderer)
project.addMapLayer(dem)

quartiers = QgsVectorLayer(f"{API_BASE}/quartiers", "Quartiers de Keur Massar", "ogr")
if not quartiers.isValid() or quartiers.featureCount() == 0:
    raise RuntimeError("Impossible de charger les quartiers depuis l'API Laravel.")
quartiers_symbol = QgsFillSymbol.createSimple({
    "style": "no",
    "outline_color": "20,210,220,255",
    "outline_width": "0.45",
})
quartiers.setRenderer(QgsSingleSymbolRenderer(quartiers_symbol))
project.addMapLayer(quartiers)

zones = QgsVectorLayer(f"{API_BASE}/zones-inondables", "Zones HAND (rouge)", "ogr")
if not zones.isValid() or zones.featureCount() == 0:
    raise RuntimeError("Impossible de charger les zones HAND depuis l'API Laravel.")
zones_symbol = QgsFillSymbol.createSimple({
    "color": "220,35,35,150",
    "outline_color": "125,20,20,220",
    "outline_width": "0.12",
})
zones.setRenderer(QgsSingleSymbolRenderer(zones_symbol))
project.addMapLayer(zones)

# Frame the map to the full quartier extent, expressed in the project's UTM CRS.
transform = QgsCoordinateTransform(quartiers.crs(), project_crs, project)
extent = transform.transformBoundingBox(quartiers.extent())
extent.scale(1.08)
project.viewSettings().setDefaultViewExtent(QgsReferencedRectangle(extent, project_crs))

if not project.write(str(PROJECT_PATH)):
    raise RuntimeError(f"Impossible d'enregistrer le projet QGIS : {PROJECT_PATH}")

print(f"Projet créé : {PROJECT_PATH}")
print(f"Quartiers chargés : {quartiers.featureCount()}")
print(f"Zones HAND chargées : {zones.featureCount()}")

app.exitQgis()
