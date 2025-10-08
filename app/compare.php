<?php
declare(strict_types=1);
use App\Cocomo\Modes;
use App\Cocomo\Comparator;

require __DIR__ . '/Cocomo/Modes.php';
require __DIR__ . '/Cocomo/CostDrivers.php';
require __DIR__ . '/Cocomo/Estimator.php';
require __DIR__ . '/Cocomo/Comparator.php';


function h(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$err = null; $kloc = $salary = 0.0; $levels = []; $results = [];
try {
    $kloc   = isset($_POST['kloc'])   ? (float)$_POST['kloc']   : 0;
    $salary = isset($_POST['salary']) ? (float)$_POST['salary'] : 0;
    $levels = isset($_POST['drivers']) && is_array($_POST['drivers']) ? $_POST['drivers'] : [];

    if ($kloc <= 0 || $salary <= 0 || count($levels) < 15) {
        throw new InvalidArgumentException('Completá KLOC, salario y todos los factores antes de comparar.');
    }

    $cmp = new Comparator();
    $results = $cmp->compare($kloc, $salary, $levels);

} catch (Throwable $e) {
    $err = $e->getMessage();
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Comparación de Modos — COCOMO I</title>
  <link rel="stylesheet" href="../assets/styles.css" />
</head>
<body>
<main class="container">
  <h1>Comparación de Modos (Orgánico / Semiacoplado / Empotrado)</h1>
  <a class="badge" href="../index.html">← Volver</a>

  <?php if ($err): ?>
    <div class="card"><h2>Error</h2><p class="muted"><?= h($err) ?></p></div>
  <?php else: ?>
    <section class="card">
      <h2>Parámetros</h2>
      <table class="table">
        <tr><th>KLOC</th><td><?= number_format($kloc, 2) ?></td></tr>
        <tr><th>Salario mensual (USD)</th><td><?= number_format($salary, 2) ?></td></tr>
        <tr><th>Drivers</th><td class="muted">Se usaron los mismos 15 factores para todos los modos.</td></tr>
      </table>
    </section>

    <section class="card">
      <h2>Resultados comparativos</h2>
      <table class="table">
        <thead>
          <tr>
            <th>Modo</th>
            <th>PM</th>
            <th>TDEV (meses)</th>
            <th>Personas (P)</th>
            <th>EAF</th>
            <th>Costo mensual (USD)</th>
            <th>Costo total (USD)</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($results as $r): ?>
            <tr>
              <td><?= h($r['label']) ?> (a=<?= $r['a'] ?>, b=<?= $r['b'] ?>)</td>
              <td><?= number_format($r['PM'], 2) ?></td>
              <td><?= number_format($r['TDEV'], 2) ?></td>
              <td><?= number_format($r['P'], 2) ?></td>
              <td><?= number_format($r['EAF'], 4) ?></td>
              <td><?= 'USD ' . number_format($r['cost_monthly'], 2) ?></td>
              <td><?= 'USD ' . number_format($r['cost_total'], 2) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  <?php endif; ?>
</main>
</body>
</html>
