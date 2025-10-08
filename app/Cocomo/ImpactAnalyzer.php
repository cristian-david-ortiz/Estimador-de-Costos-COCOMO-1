<?php
declare(strict_types=1);

namespace App\Cocomo;

final class ImpactAnalyzer
{
    /** Estimador para la línea base */
    private Estimator $baseline;

    
    public function __construct(float $kloc, float $salary, string $modeKey, array $levels)
    {
        $this->baseline = new Estimator($kloc, $salary, $modeKey, $levels);
    }

    /**
     * Analiza el impacto de cambios de niveles en los factores de coste.
     */
    public function analyze(array $changes): array
    {
        $base = $this->baseline->compute();

        // Clone de niveles baseline y aplicación de cambios seleccionados
        $refLevels = $this->baseline->levels;
        foreach ($changes as $code => $level) {
            if ($level !== '' && $level !== null) {
                $refLevels[$code] = $level;
            }
        }

        // Recalcular con los cambios
        $ref = new Estimator($this->baseline->kloc, $this->baseline->salary, $this->baseline->modeKey, $refLevels);
        $chg = $ref->compute();

        // Diferencias numéricas (delta)
        $delta = [
            'PM'           => $chg['PM']           - $base['PM'],
            'TDEV'         => $chg['TDEV']         - $base['TDEV'],
            'P'            => $chg['P']            - $base['P'],
            'cost_total'   => $chg['cost_total']   - $base['cost_total'],
            'cost_monthly' => $chg['cost_monthly'] - $base['cost_monthly'],
            'EAF'          => $chg['EAF']          - $base['EAF'],
        ];

        return ['baseline' => $base, 'changed' => $chg, 'delta' => $delta];
    }
}
