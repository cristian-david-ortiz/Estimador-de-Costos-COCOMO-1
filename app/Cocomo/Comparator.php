<?php
declare(strict_types=1);

namespace App\Cocomo;

/**
 * Compara resultados entre modos de COCOMO I (Orgánico / Semiacoplado / Empotrado)
 */
final class Comparator
{
    
    private array $modes;

   
    public function __construct(?array $modes = null)
    {
        // Por defecto, compara los 3 modos clásicos de COCOMO I
        $this->modes = $modes ?? ['organico','semiacoplado','empotrado'];
    }

    /*comparacion entre modos*/
    public function compare(float $kloc, float $salary, array $levels): array
    {
        $out = [];
        foreach ($this->modes as $modeKey) {
            $estimator = new Estimator($kloc, $salary, $modeKey, $levels);
            $res = $estimator->compute();
            $mode = Modes::get($modeKey);
            $out[$modeKey] = $res + ['label' => (string)$mode['label']];
        }
        return $out;
    }
}
