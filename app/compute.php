<?php
declare(strict_types=1);
use App\Cocomo\Estimator;
use App\Cocomo\CostDrivers;
use App\Cocomo\Modes;

require __DIR__ . '/Cocomo/Modes.php';
require __DIR__ . '/Cocomo/CostDrivers.php';
require __DIR__ . '/Cocomo/Estimator.php';
require __DIR__ . '/Cocomo/ImpactAnalyzer.php';


function h(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

try {
    // Sanitizar/leer POST
    $kloc   = isset($_POST['kloc'])   ? (float)$_POST['kloc']   : 0;
    $salary = isset($_POST['salary']) ? (float)$_POST['salary'] : 0;
    $mode   = isset($_POST['mode'])   ? (string)$_POST['mode']  : '';
    $levels = isset($_POST['drivers']) && is_array($_POST['drivers']) ? $_POST['drivers'] : [];

    $est = new Estimator($kloc, $salary, $mode, $levels);
    $out = $est->compute();

    $modes = Modes::all();
    $modeLabel = $modes[$mode]['label'] ?? $mode;

} catch (Throwable $e) {
    http_response_code(400);
    $err = $e->getMessage();
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Resultados COCOMO I</title>
  <link rel="stylesheet" href="../assets/styles.css" />
</head>
<body>
<main class="container">
  <h1>Resultados — COCOMO I</h1>
  <a href="../index.html" class="badge">← Volver</a>

  
<form action="compare.php" method="post" style="display:inline;">
  <input type="hidden" name="kloc" value="<?= h((string)$kloc) ?>">
  <input type="hidden" name="salary" value="<?= h((string)$salary) ?>">
  <?php foreach ($levels as $k=>$v): ?>
    <input type="hidden" name="drivers[<?= h($k) ?>]" value="<?= h($v) ?>">
  <?php endforeach; ?>
  <button class="secondary" type="submit" style="margin-left:8px;">Comparar modos</button>
</form>
<form action="sensitivity.php" method="post" style="display:inline;">
  <input type="hidden" name="kloc" value="<?= h((string)$kloc) ?>">
  <input type="hidden" name="salary" value="<?= h((string)$salary) ?>">
  <input type="hidden" name="mode" value="<?= h((string)$mode) ?>">
  <?php foreach ($levels as $k=>$v): ?>
    <input type="hidden" name="drivers[<?= h($k) ?>]" value="<?= h($v) ?>">
  <?php endforeach; ?>
  <button class="warning" type="submit" style="margin-left:8px;">Analizar sensibilidad</button>
</form>

  
  <?php if (isset($err)): ?>
    <div class="card">
      <h2>Error de entrada</h2>
      <p class="muted"><?= h($err) ?></p>
      <p>Revisá los datos y volvé a intentar.</p>
    </div> 
  <?php else: ?> 
    <section class="card">
      <h2>Parámetros</h2>
      <table class="table">
        <tr><th>KLOC</th><td><?= number_format($kloc, 2) ?></td></tr>
        <tr><th>Salario mensual (USD)</th><td><?= number_format($salary, 2) ?></td></tr>
        <tr><th>Modo</th><td><?= h($modeLabel) ?> (a=<?= $out['a'] ?>, b=<?= $out['b'] ?>, c=<?= $out['c'] ?>, d=<?= $out['d'] ?>)</td></tr>
        <tr><th>EAF</th><td><?= number_format($out['EAF'], 4) ?></td></tr>
      </table>
    </section>

    <section class="card">
      <h2>Resultados</h2>
      <table class="table">
        <tr><th>Esfuerzo (PM)</th><td><?= number_format($out['PM'], 2) ?> persona-meses</td></tr>
        <tr><th>Duración (TDEV)</th><td><?= number_format($out['TDEV'], 2) ?> meses</td></tr>
        <tr><th>Tamaño de equipo (P)</th><td><?= number_format($out['P'], 2) ?> personas</td></tr>
        <tr><th>Costo mensual</th><td>USD <?= number_format($out['cost_monthly'], 2) ?> (≈ P × salario)</td></tr>
        <tr><th>Costo total</th><td>USD <?= number_format($out['cost_total'], 2) ?> (≈ PM × salario)</td></tr>
      </table>
      <p class="muted small">Nota: en literatura COCOMO, el costo total suele estimarse como PM × salario mensual promedio.</p>
    </section>

    <section class="card">
      <h2>Multiplicadores usados (EAF)</h2>
      <table class="table">
        <thead><tr><th>Factor</th><th>Nivel</th><th>Multiplicador</th></tr></thead>
        <tbody>
        <?php foreach ($out['used'] as $code => $info): ?>
          <tr>
            <td><?= h($code) ?></td>
            <td><?= h($info['level']) ?></td>
            <td><?= number_format($info['multiplier'], 2) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  <?php endif; ?>
</main>
</body>
</html>
