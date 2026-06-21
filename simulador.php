<?php
require_once __DIR__ . '/includes/functions.php';
requiere_login();
$u = usuario_actual();

$riesgo = ultimo_riesgo($u['id']);
$perfilActual = $riesgo['perfil'] ?? 'Moderado';
$alternativas = inversion_alternativas();

$sim = null;
$old = [
    'monto'     => 1000,
    'horizonte' => 5,
    'perfil'    => $perfilActual,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['monto']     = max(1, (float) ($_POST['monto'] ?? 0));
    $old['horizonte'] = max(1, min(40, (int) ($_POST['horizonte'] ?? 1)));
    $old['perfil']    = in_array($_POST['perfil'] ?? '', ['Conservador', 'Moderado', 'Agresivo'], true)
                        ? $_POST['perfil'] : $perfilActual;

    $keys = inversion_recomendadas($old['perfil']);
    $resultados = [];
    foreach ($keys as $k) {
        $a = $alternativas[$k];
        $vf = valor_futuro($old['monto'], $a['tasa'], $old['horizonte']);
        $resultados[$k] = [
            'nombre'   => $a['nombre'],
            'tasa'     => $a['tasa'],
            'color'    => $a['color'],
            'riesgo'   => $a['riesgo'],
            'final'    => $vf,
            'ganancia' => round($vf - $old['monto'], 2),
            'serie'    => serie_crecimiento($old['monto'], $a['tasa'], $old['horizonte']),
        ];
    }
    // Mejor alternativa por valor final.
    uasort($resultados, fn($a, $b) => $b['final'] <=> $a['final']);
    $mejor = array_key_first($resultados);

    // Guardar simulación.
    $resumen = [];
    foreach ($resultados as $k => $r) {
        $resumen[$k] = $r['final'];
    }
    $stmt = db()->prepare(
        'INSERT INTO simulations (user_id, monto, horizonte_anios, perfil_riesgo, mejor_alternativa, resultados_json)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $u['id'], $old['monto'], $old['horizonte'], $old['perfil'], $mejor, json_encode($resumen)
    ]);

    $sim = ['resultados' => $resultados, 'mejor' => $mejor];
}

$pageTitle = 'Simulador de inversiones';
require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <h1>Simulador de inversiones</h1>
    <p class="muted">Proyecta cuánto podría crecer tu dinero según tu perfil. Cálculo con interés compuesto anual.</p>
</section>

<?php if (!$riesgo): ?>
    <div class="alert alert-info">
        Aún no has definido tu <a href="<?= url('riesgo.php') ?>">perfil de riesgo</a>.
        Puedes simular igualmente eligiendo un perfil manualmente.
    </div>
<?php endif; ?>

<div class="sim-layout">
    <form method="post" class="card sim-form">
        <h3>Parámetros</h3>
        <label>Monto a invertir (<?= APP_CURRENCY ?>)
            <input type="number" name="monto" min="1" step="50" value="<?= e((string) $old['monto']) ?>" required>
        </label>
        <label>Horizonte de tiempo (años)
            <input type="range" name="horizonte" min="1" max="30" value="<?= e((string) $old['horizonte']) ?>"
                   oninput="document.getElementById('hzVal').textContent=this.value">
            <span class="range-val"><span id="hzVal"><?= e((string) $old['horizonte']) ?></span> años</span>
        </label>
        <label>Perfil de riesgo
            <select name="perfil">
                <?php foreach (['Conservador', 'Moderado', 'Agresivo'] as $pf): ?>
                    <option value="<?= $pf ?>" <?= $old['perfil'] === $pf ? 'selected' : '' ?>>
                        <?= $pf ?><?= $pf === $perfilActual && $riesgo ? ' (tu perfil)' : '' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="btn btn-primary btn-block" type="submit">Simular</button>
    </form>

    <div class="sim-results">
        <?php if ($sim): ?>
            <?php $best = $sim['resultados'][$sim['mejor']]; ?>
            <div class="card highlight-card">
                <p class="muted">Mejor proyección para un perfil <?= e($old['perfil']) ?>
                    en <?= (int) $old['horizonte'] ?> años</p>
                <h2><?= e($best['nombre']) ?></h2>
                <div class="kpi-row">
                    <div><span class="kpi-label">Inversión</span><span class="kpi-val"><?= money($old['monto']) ?></span></div>
                    <div><span class="kpi-label">Valor final</span><span class="kpi-val accent"><?= money($best['final']) ?></span></div>
                    <div><span class="kpi-label">Ganancia</span><span class="kpi-val pos">+<?= money($best['ganancia']) ?></span></div>
                </div>
            </div>

            <div class="card">
                <h3>Crecimiento proyectado</h3>
                <canvas id="growthChart" height="220"></canvas>
            </div>

            <div class="card">
                <h3>Comparativa de alternativas</h3>
                <table class="table">
                    <thead>
                        <tr><th>Alternativa</th><th>Tasa anual</th><th>Riesgo</th><th>Valor final</th><th>Ganancia</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sim['resultados'] as $k => $r): ?>
                            <tr class="<?= $k === $sim['mejor'] ? 'row-best' : '' ?>">
                                <td><span class="dot" style="background:<?= e($r['color']) ?>"></span><?= e($r['nombre']) ?></td>
                                <td><?= number_format($r['tasa'] * 100, 1) ?>%</td>
                                <td><?= str_repeat('●', $r['riesgo']) . str_repeat('○', 5 - $r['riesgo']) ?></td>
                                <td><?= money($r['final']) ?></td>
                                <td class="pos">+<?= money($r['ganancia']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <p class="muted small">⚠ Las tasas son referenciales con fines educativos; no representan rendimientos garantizados.</p>
            </div>

            <script id="simData" type="application/json"><?= json_encode([
                'labels' => range(0, (int) $old['horizonte']),
                'series' => array_map(fn($r) => [
                    'label' => $r['nombre'],
                    'color' => $r['color'],
                    'data'  => $r['serie'],
                ], array_values($sim['resultados'])),
            ]) ?></script>
        <?php else: ?>
            <div class="card empty-state">
                <div class="empty-emoji">🧮</div>
                <h3>Configura tu simulación</h3>
                <p class="muted">Ingresa un monto y un horizonte de tiempo, y compara cómo crecería tu dinero
                    en distintas alternativas adecuadas a tu perfil de riesgo.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
