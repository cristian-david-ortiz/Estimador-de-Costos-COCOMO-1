<?php
declare(strict_types=1);

namespace App\Cocomo;

/**
 * Tabla de multiplicadores COCOMO I (modo intermedio) por nivel.
 */
final class CostDrivers
{
    
    public static function table(): array
    {
        return [
            // PRODUCTO
            'RELY' => ['Muy Bajo'=>0.75,'Bajo'=>0.88,'Nominal'=>1.00,'Alto'=>1.15,'Muy Alto'=>1.40],
            'DATA' => ['Bajo'=>0.94,'Nominal'=>1.00,'Alto'=>1.08,'Muy Alto'=>1.16],
            'CPLX' => ['Muy Bajo'=>0.70,'Bajo'=>0.85,'Nominal'=>1.00,'Alto'=>1.15,'Muy Alto'=>1.30,'Extra Alto'=>1.65],

            // HARDWARE
            'TIME' => ['Nominal'=>1.00,'Alto'=>1.11,'Muy Alto'=>1.30,'Extra Alto'=>1.66],
            'STOR' => ['Nominal'=>1.00,'Alto'=>1.06,'Muy Alto'=>1.21,'Extra Alto'=>1.56],
            'VIRT' => ['Muy Bajo'=>0.87,'Bajo'=>0.94,'Nominal'=>1.00,'Alto'=>1.10,'Muy Alto'=>1.15],
            'TURN' => ['Bajo'=>0.87,'Nominal'=>1.00,'Alto'=>1.07,'Muy Alto'=>1.15],

            // PERSONAL
            'ACAP' => ['Muy Bajo'=>1.46,'Bajo'=>1.19,'Nominal'=>1.00,'Alto'=>0.86,'Muy Alto'=>0.71],
            'AEXP' => ['Muy Bajo'=>1.29,'Bajo'=>1.13,'Nominal'=>1.00,'Alto'=>0.91,'Muy Alto'=>0.82],
            'PCAP' => ['Muy Bajo'=>1.42,'Bajo'=>1.17,'Nominal'=>1.00,'Alto'=>0.86,'Muy Alto'=>0.70],
            'VEXP' => ['Muy Bajo'=>1.19,'Bajo'=>1.10,'Nominal'=>1.00,'Alto'=>0.90,'Muy Alto'=>0.85],
            'LTEX' => ['Muy Bajo'=>1.14,'Bajo'=>1.07,'Nominal'=>1.00,'Alto'=>0.95,'Muy Alto'=>0.84],

            // PROYECTO
            'MODP' => ['Muy Bajo'=>1.24,'Bajo'=>1.10,'Nominal'=>1.00,'Alto'=>0.91,'Muy Alto'=>0.82],
            'TOOL' => ['Muy Bajo'=>1.24,'Bajo'=>1.10,'Nominal'=>1.00,'Alto'=>0.91,'Muy Alto'=>0.83],
            'SCED' => ['Muy Bajo'=>1.23,'Bajo'=>1.08,'Nominal'=>1.00,'Alto'=>1.04,'Muy Alto'=>1.10],
        ];
    }

    /** Valida y devuelve el multiplicador de un driver dado su nivel. */
    public static function factor(string $code, string $level): float
    {
        $tbl = self::table();
        if (!isset($tbl[$code])) {
            throw new \InvalidArgumentException("Driver desconocido: $code");
        }
        if (!isset($tbl[$code][$level])) {
            throw new \InvalidArgumentException("Nivel inválido para $code: $level");
        }
        return $tbl[$code][$level];
    }

    
    public static function eaf(array $levels): array
    {
        $tbl = self::table();
        $used = [];
        $product = 1.0;

        foreach ($tbl as $code => $levelsMap) {
            if (!isset($levels[$code])) {
                throw new \InvalidArgumentException("Falta seleccionar el factor $code");
            }
            $level = $levels[$code];
            if (!isset($levelsMap[$level])) {
                throw new \InvalidArgumentException("Nivel inválido para $code: $level");
            }
            $value = $levelsMap[$level];
            $used[$code] = ['level' => $level, 'multiplier' => $value];
            $product *= $value;
        }

        return ['EAF' => $product, 'used' => $used];
    }
}
