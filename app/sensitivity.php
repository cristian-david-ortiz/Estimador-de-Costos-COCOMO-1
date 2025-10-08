<?php
declare(strict_types=1);
use App\Cocomo\Modes;
use App\Cocomo\ImpactAnalyzer;
use App\Cocomo\CostDrivers;

require __DIR__ . '/Cocomo/Modes.php';
require __DIR__ . '/Cocomo/CostDrivers.php';
require __DIR__ . '/Cocomo/Estimator.php';
require __DIR__ . '/Cocomo/ImpactAnalyzer.php';



function h(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$err = null; $mode = 'organico'; $kloc = $salary = 0.0; $levels = []; $changes = []; $out = null;
$driversTable = CostDrivers::table();
$modes = Modes::all();

try {
    // Lectura de baseline
    $kloc   = isset($_POST['kloc'])   ? (float)$_POST['kloc']   : 0;
    $salary = isset($_POST['salary']) ? (float)$_POST['salary'] : 0;
    $mode   = isset($_POST['mode'])   ? (string)$_POST['mode']  : 'organico';
    $levels = isset($_POST['drivers']) && is_array($_POST['drivers']) ? $_POST['drivers'] : [];

    // Cambios (sensibilidad)
    $changes = isset($_POST['changes']) && is_array($_POST['changes']) ? array_filter($_POST['changes']) : [];

    if ($kloc > 0 && $salary > 0 && count($levels) === 15) {
        $ia = new ImpactAnalyzer($kloc, $salary, $mode, $levels);
        $out = $ia->analyze($changes);
    }
} catch (Throwable $e) {
    $err = $e->getMessage();
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Análisis de Sensibilidad — COCOMO I</title>
  <link rel="stylesheet" href="../assets/styles.css" />
</head>
<body>
<main class="container">
  <h1>Análisis de Sensibilidad</h1>
  <a class="badge" href="../index.html">← Volver</a>

  <form class="card" action="" method="post" novalidate>
    <section class="grid-2">
      <div>
        <label for="kloc">KLOC</label>
        <input type="number" step="0.01" min="0.01" name="kloc" id="kloc" required value="<?= $kloc ?: '' ?>">
      </div>
      <div>
        <label for="salary">Salario mensual (USD)</label>
        <input type="number" step="1" min="1" name="salary" id="salary" required value="<?= $salary ?: '' ?>">
      </div>
      <div>
        <label for="mode">Modo</label>
        <select name="mode" id="mode">
          <?php foreach ($modes as $k => $m): ?>
            <option value="<?= h($k) ?>" <?= $mode===$k?'selected':'' ?>><?= h($m['label']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </section>

    <h2>Baseline: 15 factores</h2>
    <section class="grid-3">
      <?php foreach ($driversTable as $code => $levelsMap): ?>
        <div class="fieldset">
          <label><?= h($code) ?></label>
          <select name="drivers[<?= h($code) ?>]" required>
            <?php foreach ($levelsMap as $level => $mult): ?>
              <option value="<?= h($level) ?>" <?= (isset($levels[$code]) && $levels[$code]===$level)?'selected':'' ?>>
                <?= h($level) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <span class="muted small">mult: <?= implode(' | ', array_map(fn($l,$m)=>"$l=$m", array_keys($levelsMap), array_values($levelsMap))) ?></span>
        </div>
      <?php endforeach; ?>
    </section>

    <h2>Cambios a probar (sensibilidad)</h2>
    <p class="muted small">Elegí nuevos niveles para uno o varios factores para ver su impacto vs. baseline.</p>
    <section class="grid-3">
      <?php foreach ($driversTable as $code => $levelsMap): ?>
        <div class="fieldset">
          <label>Nuevo nivel para <?= h($code) ?> (opcional)</label>
          <select name="changes[<?= h($code) ?>]">
            <option value="">— sin cambio —</option>
            <?php foreach ($levelsMap as $level => $mult): ?>
              <option value="<?= h($level) ?>" <?= (isset($changes[$code]) && $changes[$code]===$level)?'selected':'' ?>>
                <?= h($level) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endforeach; ?>
    </section>

    <footer class="actions">
      <button type="submit">Analizar impacto</button>
      <button type="reset" class="ghost" onclick="window.location.href='sensitivity.php'">Reiniciar</button>
    </footer>
  </form>

  <?php if ($err): ?>
    <div class="card"><h2>Error</h2><p class="muted"><?= h($err) ?></p></div>
  <?php elseif ($out): ?>
    <section class="card">
      <h2>Resultados: Baseline vs. Cambios</h2>
      <table class="table">
        <thead>
          <tr>
            <th>Métrica</th>
            <th>Baseline</th>
            <th>Con Cambios</th>
            <th>Δ (diferencia)</th>
          </tr>
        </thead>
        <tbody>
          <tr><td>Esfuerzo (PM)</td>
              <td><?= number_format($out['baseline']['PM'], 2) ?></td>
              <td><?= number_format($out['changed']['PM'], 2) ?></td>
              <td><?= sprintf('%+.2f', $out['delta']['PM']) ?></td></tr>
          <tr><td>Duración (TDEV, meses)</td>
              <td><?= number_format($out['baseline']['TDEV'], 2) ?></td>
              <td><?= number_format($out['changed']['TDEV'], 2) ?></td>
              <td><?= sprintf('%+.2f', $out['delta']['TDEV']) ?></td></tr>
          <tr><td>Personas (P)</td>
              <td><?= number_format($out['baseline']['P'], 2) ?></td>
              <td><?= number_format($out['changed']['P'], 2) ?></td>
              <td><?= sprintf('%+.2f', $out['delta']['P']) ?></td></tr>
          <tr><td>EAF</td>
              <td><?= number_format($out['baseline']['EAF'], 4) ?></td>
              <td><?= number_format($out['changed']['EAF'], 4) ?></td>
              <td><?= sprintf('%+.4f', $out['delta']['EAF']) ?></td></tr>
          <tr><td>Costo mensual (USD)</td>
              <td><?= number_format($out['baseline']['cost_monthly'], 2) ?></td>
              <td><?= number_format($out['changed']['cost_monthly'], 2) ?></td>
              <td><?= sprintf('%+.2f', $out['delta']['cost_monthly']) ?></td></tr>
          <tr><td>Costo total (USD)</td>
              <td><?= number_format($out['baseline']['cost_total'], 2) ?></td>
              <td><?= number_format($out['changed']['cost_total'], 2) ?></td>
              <td><?= sprintf('%+.2f', $out['delta']['cost_total']) ?></td></tr>
        </tbody>
      </table>
    </section>
  <?php endif; ?>
</main>
</body>
</html>
