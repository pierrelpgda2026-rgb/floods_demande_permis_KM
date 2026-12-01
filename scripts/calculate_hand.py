#!/usr/bin/env python3
"""
Calcul du modèle HAND (Height Above Nearest Drainage)
Génère les zones inondables à partir d'un MNT et d'un réseau hydrographique
"""

import os
import tempfile

import rasterio
from rasterio.features import geometry_mask, shapes
import numpy as np
from whitebox import WhiteboxTools
import json
import sys
import argparse


def classer_risque(hand_values):
    """Classe le risque selon la médiane HAND des pixels de la zone, en mètres."""
    mediane = np.nanmedian(hand_values)
    if mediane < 1.0:
        return "élevé"
    if mediane < 2.0:
        return "moyen"
    return "faible"


def calculate_hand(dem_path, hand_threshold=3.0, stream_threshold=500, breach_distance=1000):
    """
    Calcule HAND et retourne les zones inondables en GeoJSON
    
    Args:
        dem_path: Chemin du MNT (GeoTIFF)
        hand_threshold: Seuil HAND en mètres (zones où HAND < seuil = inondable)
        stream_threshold: Seuil d'accumulation D8 définissant les cours d'eau
        breach_distance: Distance maximale de correction des dépressions
    
    Returns:
        GeoJSON FeatureCollection
    """
    
    with tempfile.TemporaryDirectory(prefix="whitebox_hand_") as work_dir:
        breached_path = os.path.join(work_dir, "dem_breached.tif")
        accumulation_path = os.path.join(work_dir, "accum.tif")
        streams_path = os.path.join(work_dir, "streams.tif")
        hand_path = os.path.join(work_dir, "hand.tif")

        wbt = WhiteboxTools()
        wbt.set_working_dir(work_dir)
        wbt.verbose = False

        print("[*] Correction des dépressions du MNT...")
        wbt.breach_depressions_least_cost(
            dem_path, breached_path, dist=breach_distance, fill=True
        )
        if not os.path.isfile(breached_path):
            raise RuntimeError("WhiteboxTools n'a pas pu corriger les dépressions du MNT")

        print("[*] Calcul de l'accumulation des flux D8...")
        wbt.d8_flow_accumulation(breached_path, accumulation_path, out_type="cells")
        if not os.path.isfile(accumulation_path):
            raise RuntimeError("WhiteboxTools n'a pas pu calculer l'accumulation D8")

        print(f"[*] Extraction des cours d'eau (seuil {stream_threshold})...")
        wbt.extract_streams(accumulation_path, streams_path, threshold=stream_threshold)
        if not os.path.isfile(streams_path):
            raise RuntimeError("WhiteboxTools n'a pas pu extraire les cours d'eau")

        print("[*] Calcul du raster HAND...")
        wbt.elevation_above_stream(breached_path, streams_path, hand_path)
        if not os.path.isfile(hand_path):
            raise RuntimeError("WhiteboxTools n'a pas pu calculer le raster HAND")

        print(f"[*] Vectorisation des cellules HAND < {hand_threshold} m...")
        with rasterio.open(hand_path) as src:
            hand = src.read(1, masked=True).astype(np.float32)
            valid_pixels = (~np.ma.getmaskarray(hand)) & np.isfinite(hand.data)
            hand_values = hand.data[valid_pixels]
            print("[*] Répartition des pixels HAND valides :")
            print(f"    < 1 m : {np.count_nonzero(hand_values < 1)}")
            print(f"    1-2 m : {np.count_nonzero((hand_values >= 1) & (hand_values < 2))}")
            print(f"    2-3 m : {np.count_nonzero((hand_values >= 2) & (hand_values < 3))}")
            print(f"    >= 3 m : {np.count_nonzero(hand_values >= 3)}")

            valid = valid_pixels & (hand.data < hand_threshold)
            inondable_mask = valid.astype(np.uint8)
            transform = src.transform
            crs = src.crs
            features = []

            for geom, value in shapes(inondable_mask, mask=valid, transform=transform):
                if value != 1:
                    continue

                polygon_mask = geometry_mask(
                    [geom], out_shape=hand.shape, transform=transform, invert=True
                ) & valid
                hand_values = hand.data[polygon_mask]
                niveau_risque = classer_risque(hand_values)

                features.append({
                    "type": "Feature",
                    "properties": {
                        "nom": "Zone inondable HAND",
                        "niveau_risque": niveau_risque,
                        "source": "WhiteboxTools HAND (MNT SRTM)",
                        "hand_threshold": hand_threshold,
                    },
                    "geometry": geom,
                })

    geojson = {
        "type": "FeatureCollection",
        "crs": {
            "type": "name",
            "properties": {"name": f"EPSG:{crs.to_epsg()}"}
        },
        "features": features
    }
    
    print(f"[OK] {len(features)} zone(s) inondable(s) détectée(s)")
    return geojson

if __name__ == "__main__":
    parser = argparse.ArgumentParser(
        description="Calculer les zones inondables avec le modèle HAND"
    )
    parser.add_argument("dem", help="Chemin du MNT (GeoTIFF)")
    parser.add_argument("--output", "-o", default="zones_inondables.geojson",
                        help="Fichier GeoJSON de sortie")
    parser.add_argument("--threshold", "-t", type=float, default=3.0,
                        help="Seuil HAND en mètres (défaut: 3.0)")
    parser.add_argument("--stream-threshold", type=int, default=500,
                        help="Seuil d'accumulation D8 pour extraire les cours d'eau")
    parser.add_argument("--breach-distance", type=int, default=1000,
                        help="Distance maximale de correction des dépressions")
    
    args = parser.parse_args()
    
    try:
        geojson_result = calculate_hand(
            args.dem, args.threshold, args.stream_threshold, args.breach_distance
        )
        
        with open(args.output, 'w') as f:
            json.dump(geojson_result, f, indent=2)
        
        print(f"[OK] Résultat sauvegardé dans {args.output}")
        
    except Exception as e:
        print(f"[ERROR] Erreur: {e}", file=sys.stderr)
        sys.exit(1)
