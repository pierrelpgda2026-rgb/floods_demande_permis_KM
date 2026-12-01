<?php

namespace App\Services;

use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class HandCalculatorService
{
    /**
     * Calcule les zones inondables via le modèle HAND
     */
    public function calculateZones(
        string $demPath,
        float $handThreshold = 3.0,
        int $streamThreshold = 500,
        int $breachDistance = 1000
    ): array {

        $outputPath = storage_path('app/zones_inondables_' . uniqid('', true) . '.geojson');
        $pythonCandidates = [
            base_path('.venv-1/Scripts/python.exe'),
            base_path('.venv/Scripts/python.exe'),
            base_path('.venv-1/bin/python'),
            base_path('.venv/bin/python'),
        ];
        $python = 'python';
        foreach ($pythonCandidates as $candidate) {
            if (is_file($candidate)) {
                $python = $candidate;
                break;
            }
        }

        $process = new Process([
            $python,
            base_path('scripts/calculate_hand.py'),
            $demPath,
            '--output', $outputPath,
            '--threshold', (string)$handThreshold,
            '--stream-threshold', (string)$streamThreshold,
            '--breach-distance', (string)$breachDistance,
        ]);
        $process->setTimeout(1800);

        try {
            $process->mustRun(static function (string $type, string $buffer): void {
                if ($type === Process::OUT) {
                    echo $buffer;
                }
            });
            return json_decode(file_get_contents($outputPath), true, 512, JSON_THROW_ON_ERROR);
        } catch (ProcessFailedException $e) {
            throw new \Exception(
                "Erreur calcul HAND: " . $e->getProcess()->getErrorOutput()
            );
        } finally {
            if (file_exists($outputPath)) {
                unlink($outputPath);
            }
        }
    }
}
