<?php
declare(strict_types=1);

namespace App\Cocomo;

final class Modes
{
    /**
     * Retorna coeficientes COCOMO I para cada modo.

     */
    public static function all(): array
    {
        return [
            'organico' => ['label' => 'Orgánico', 'a' => 2.4, 'b' => 1.05, 'c' => 2.5, 'd' => 0.38],
            'semiacoplado' => ['label' => 'Semiacoplado', 'a' => 3.0, 'b' => 1.12, 'c' => 2.5, 'd' => 0.35],
            'empotrado' => ['label' => 'Empotrado',   'a' => 2.8, 'b' => 1.20, 'c' => 2.5, 'd' => 0.32],
        ];
    }

    public static function get(string $key): ?array
    {
        $m = self::all();
        return $m[$key] ?? null;
    }
}
