<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Services\HandCalculatorService;

class ZoneInondableSeeder extends Seeder
{
    public function run(): void
    {
        $demPath = storage_path('app/data/srtm_keur_massar.tif');

        if (!file_exists($demPath)) {
            $this->command->error("Fichiers manquants");
            return;
        }
        
        $this->command->info("Calcul des zones inondables...");
        
        try {
            $service = new HandCalculatorService();
            $geojson = $service->calculateZones($demPath, 3.0, 500, 1000);

            if (DB::table('quartiers')->whereNotNull('geom')->doesntExist()) {
                throw new \RuntimeException('Aucune géométrie de quartier disponible pour découper les zones HAND.');
            }

            $insertedCount = 0;
            DB::transaction(function () use ($geojson, &$insertedCount): void {
                DB::table('zones_inondables')->whereIn('source', [
                    'WhiteboxTools HAND (MNT SRTM)',
                    'Modèle HAND (MNT SRTM)',
                    'Modèle HAND',
                ])->delete();

                $insertSql = <<<'SQL'
                    INSERT INTO zones_inondables
                        (nom, niveau_risque, source, geom, created_at, updated_at)
                    SELECT ?, ?, ?, clipped.geom, NOW(), NOW()
                    FROM (
                        SELECT ST_Multi(ST_CollectionExtract(
                            ST_MakeValid(ST_Intersection(
                                ST_MakeValid(ST_SetSRID(ST_GeomFromGeoJSON(?), 4326)),
                                quartier_union.geom
                            )),
                            3
                        )) AS geom
                        FROM (
                            SELECT ST_UnaryUnion(ST_Collect(geom)) AS geom
                            FROM quartiers
                            WHERE geom IS NOT NULL
                        ) AS quartier_union
                    ) AS clipped
                    WHERE clipped.geom IS NOT NULL AND NOT ST_IsEmpty(clipped.geom)
                SQL;

                foreach ($geojson['features'] as $feature) {
                    $geometry = $this->transformUTMtoWGS84($feature['geometry']);
                    $geometryJson = json_encode($geometry, JSON_THROW_ON_ERROR);
                    $insertedCount += DB::affectingStatement($insertSql, [
                        $feature['properties']['nom'] ?? 'Zone inondable HAND',
                        $feature['properties']['niveau_risque'] ?? 'moyen',
                        $feature['properties']['source'] ?? 'Modèle HAND',
                        $geometryJson,
                    ]);
                }
            });

            $this->command->info("{$insertedCount} zone(s) HAND insérée(s) après découpage sur les quartiers.");
            $this->command->info('Seeder terminé !');
            
        } catch (\Exception $e) {
            $this->command->error("Erreur: " . $e->getMessage());
        }
    }

    /**
     * Transforme les coordonnées UTM zone 28N vers WGS84.
     */
    private function transformUTMtoWGS84(array $geometry): array
    {
        if ($geometry['type'] === 'MultiPolygon') {
            $geometry['coordinates'] = array_map(function (array $polygon): array {
                return array_map(function (array $ring): array {
                    return array_map(function (array $coord): array {
                        return $this->utm2latlon($coord[0], $coord[1], 28, 'N');
                    }, $ring);
                }, $polygon);
            }, $geometry['coordinates']);
        } elseif ($geometry['type'] === 'Polygon') {
            $geometry['coordinates'] = array_map(function (array $ring): array {
                return array_map(function (array $coord): array {
                    return $this->utm2latlon($coord[0], $coord[1], 28, 'N');
                }, $ring);
            }, $geometry['coordinates']);
        }

        return $geometry;
    }

    /**
     * Convertit une coordonnée UTM en paire GeoJSON [longitude, latitude].
     */
    private function utm2latlon(float $easting, float $northing, int $zone, string $hemisphere): array
    {
        $K0 = 0.9996;
        $a = 6378137.0;
        $e = 0.081819190842962;
        $e2 = $e * $e;
        $ePrime2 = $e2 / (1.0 - $e2);
        $falseEasting = 500000;
        $falseNorthing = $hemisphere === 'S' ? 10000000 : 0;
        $x = $easting - $falseEasting;
        $y = $northing - $falseNorthing;
        $m = $y / $K0;
        $e1 = (1.0 - sqrt(1.0 - $e2)) / (1.0 + sqrt(1.0 - $e2));
        $mu = $m / ($a * (1.0 - $e2 / 4.0 - 3.0 * $e2 * $e2 / 64.0 - 5.0 * $e2 * $e2 * $e2 / 256.0));
        $phi1 = $mu
            + (3.0 * $e1 / 2.0 - 27.0 * pow($e1, 3) / 32.0) * sin(2.0 * $mu)
            + (21.0 * $e1 * $e1 / 16.0 - 55.0 * pow($e1, 4) / 32.0) * sin(4.0 * $mu)
            + (151.0 * pow($e1, 3) / 96.0) * sin(6.0 * $mu)
            + (1097.0 * pow($e1, 4) / 512.0) * sin(8.0 * $mu);
        $sinPhi1 = sin($phi1);
        $cosPhi1 = cos($phi1);
        $tanPhi1 = tan($phi1);
        $n1 = $a / sqrt(1.0 - $e2 * $sinPhi1 * $sinPhi1);
        $r1 = $a * (1.0 - $e2) / pow(1.0 - $e2 * $sinPhi1 * $sinPhi1, 1.5);
        $t1 = $tanPhi1 * $tanPhi1;
        $c1 = $ePrime2 * $cosPhi1 * $cosPhi1;
        $d = $x / ($n1 * $K0);
        $latitude = $phi1 - ($n1 * $tanPhi1 / $r1) * (
            $d * $d / 2.0
            - (5.0 + 3.0 * $t1 + 10.0 * $c1 - 4.0 * $c1 * $c1 - 9.0 * $ePrime2) * pow($d, 4) / 24.0
            + (61.0 + 90.0 * $t1 + 298.0 * $c1 + 45.0 * $t1 * $t1 - 252.0 * $ePrime2 - 3.0 * $c1 * $c1) * pow($d, 6) / 720.0
        );
        $longitude = (($zone - 1) * 6.0 - 180.0) + 3.0 + rad2deg((
            $d
            - (1.0 + 2.0 * $t1 + $c1) * pow($d, 3) / 6.0
            + (5.0 - 2.0 * $c1 + 28.0 * $t1 - 3.0 * $c1 * $c1 + 8.0 * $ePrime2 + 24.0 * $t1 * $t1) * pow($d, 5) / 120.0
        ) / $cosPhi1);

        if ($hemisphere === 'S') {
            $latitude = -$latitude;
        }

        return [$longitude, rad2deg($latitude)];
    }
}
