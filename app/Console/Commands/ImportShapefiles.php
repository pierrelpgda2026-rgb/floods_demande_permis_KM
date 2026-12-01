<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class ImportShapefiles extends Command
{
    protected $signature = 'import:shapefiles {path} {table} {geom_field=geom}';
    protected $description = 'Importe un shapefile dans PostGIS via ogr2ogr';

    public function handle()
    {
        $path = $this->argument('path');
        $table = $this->argument('table');
        $geomField = $this->argument('geom_field');

        if (!file_exists($path)) {
            $this->error("Fichier introuvable : $path");
            return 1;
        }

        if (! preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $table)
            || ! preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $geomField)) {
            $this->error('Le nom de table et le champ géométrique doivent être des identifiants SQL valides.');
            return self::FAILURE;
        }

        $connection = sprintf(
            'PG:host=%s dbname=%s user=%s password=%s',
            env('DB_HOST', '127.0.0.1'),
            env('DB_DATABASE'),
            env('DB_USERNAME'),
            env('DB_PASSWORD'),
        );

        $process = new Process([
            'ogr2ogr',
            '-f', 'PostgreSQL',
            $connection,
            $path,
            '-nln', $table,
            '-append',
            '-nlt', 'PROMOTE_TO_MULTI',
            '-lco', "GEOMETRY_NAME={$geomField}",
        ]);
        $process->run();

        if ($process->isSuccessful()) {
            $this->info("✓ Import réussi : $table");
            return self::SUCCESS;
        } else {
            $this->error("✗ Erreur d'import : " . $process->getErrorOutput());
            return self::FAILURE;
        }
    }
}