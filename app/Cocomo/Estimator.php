<?php
declare(strict_types=1);

namespace App\Cocomo;

final class Estimator
{
    public float $kloc;
    public float $salary;
    public string $modeKey;
    public array $levels;

    public function __construct(float $kloc, float $salary, string $modeKey, array $levels)
    {
        if ($kloc <= 0)  throw new \InvalidArgumentException("KLOC debe ser > 0");
        if ($salary <= 0) throw new \InvalidArgumentException("Salario debe ser > 0");
        $mode = Modes::get($modeKey);
        if (!$mode) throw new \InvalidArgumentException("Modo inválido");

        $this->kloc = $kloc;
        $this->salary = $salary;
        $this->modeKey = $modeKey;
        $this->levels = $levels;
    }

    public function compute(): array
    {
        $mode = Modes::get($this->modeKey);
        ['EAF' => $eaf, 'used' => $used] = CostDrivers::eaf($this->levels);

        $a = (float)$mode['a']; $b = (float)$mode['b'];
        $c = (float)$mode['c']; $d = (float)$mode['d'];

        $PM   = $a * pow($this->kloc, $b) * $eaf;  // Persona-Meses
        $TDEV = $c * pow($PM, $d);                 // Meses
        $P    = $PM / $TDEV;                       // Personas promedio

        // Costos: (1) mensual y (2) total del proyecto
        $cost_monthly = $P * $this->salary;
        $cost_total   = $P * $this->salary;

        return compact('PM','TDEV','P','eaf') + [
            'EAF' => $eaf, 'a'=>$a,'b'=>$b,'c'=>$c,'d'=>$d,
            'cost_monthly' => $cost_monthly,
            'cost_total'   => $cost_total,
            'used' => $used,
        ];
    }
}


