<?php
require_once __DIR__ . '/includes/functions.php';
requiere_login();
$u = usuario_actual();

$test   = ultimo_test($u['id']);
$riesgo = ultimo_riesgo($u['id']);
$sims   = simulaciones($u['id'], 5);
$completados = modulos_completados($u['id']);
$modulos = educacion_modulos();
$totalM = count($modulos);
$pctEdu = $totalM ? round(count($completados) / $totalM * 100) : 0;

// Progreso global del recorrido (4 hitos).
$pasos = [
    'Test de educación financiera' => (bool) $test,
    'Perfil de riesgo'            => (bool) $riesgo,
    'Primera simulación'          => count($sims) > 0,
    'Aprendizaje (≥50%)'          => $pctEdu >= 50,
];
$completadosPasos = count(array_filter($pasos));
$pctRecorrido = round($completadosPasos / count($pasos) * 100);

$colorPerfil = $riesgo ? riesgo_clasificar((int) $riesgo['puntos'])['color'] : '#94a3b8';

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <h1>Hola, <?= e(explode(' ', $u['nombre'])[0]) ?> 👋</h1>
    <p class="muted"><?= e($u['universidad']) ?> · <?= (int) $u['edad'] ?> años · Nivel declarado: <?= e($u['nivel_conocimiento']) ?></p>
</section>

<!-- Tarjetas resumen -->
<div class="stat-grid">
    <div class="card stat">
        <span class="stat-ico">🎓</span>
        <span class="stat-label">Nivel financiero (test)</span>
        <span class="stat-value"><?= $test ? e($test['nivel_resultado']) : '—' ?></span>
        <span class="muted small"><?= $test ? $test['aciertos'].'/'.$test['total'].' aciertos' : 'Sin realizar' ?></span>
        <?php if (!$test): ?><a class="link" href="<?= url('test.php') ?>">Hacer test →</a><?php endif; ?>
    </div>
    <div class="card stat">
        <span class="stat-ico">🛡️</span>
        <span class="stat-label">Perfil de riesgo</span>
        <span class="stat-value" style="color:<?= e($colorPerfil) ?>"><?= $riesgo ? e($riesgo['perfil']) : '—' ?></span>
        <span class="muted small"><?= $riesgo ? $riesgo['puntos'].'/28 puntos' : 'Sin definir' ?></span>
        <?php if (!$riesgo): ?><a class="link" href="<?= url('riesgo.php') ?>">Definir perfil →</a><?php endif; ?>
    </div>
    <div class="card stat">
        <span class="stat-ico">🧮</span>
        <span class="stat-label">Simulaciones</span>
        <span class="stat-value"><?= count(simulaciones($u['id'], 999)) ?></span>
        <span class="muted small">realizadas</span>
        <a class="link" href="<?= url('simulador.php') ?>">Simular →</a>
    </div>
    <div class="card stat">
        <span class="stat-ico">📚</span>
        <span class="stat-label">Progreso educativo</span>
        <span class="stat-value"><?= $pctEdu ?>%</span>
        <span class="muted small"><?= count($completados) ?>/<?= $totalM ?> módulos</span>
        <a class="link" href="<?= url('educacion.php') ?>">Aprender →</a>
    </div>
</div>

<div class="dash-cols">
    <!-- Recorrido -->
    <div class="card">
        <h3>Tu recorrido</h3>
        <p class="muted small">Completa los 4 pasos para una experiencia financiera integral.</p>
        <div class="progress-bar big"><div class="progress-fill" style="width:<?= $pctRecorrido ?>%"><?= $pctRecorrido ?>%</div></div>
        <ul class="steps">
            <?php foreach ($pasos as $nombre => $ok): ?>
                <li class="<?= $ok ? 'ok' : '' ?>"><?= $ok ? '✔' : '○' ?> <?= e($nombre) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Gráfico perfil / dona educativa -->
    <div class="card">
        <h3>Aprendizaje completado</h3>
        <canvas id="eduChart" height="200"></canvas>
        <script id="eduData" type="application/json"><?= json_encode([
            'done' => count($completados),
            'rest' => max(0, $totalM - count($completados)),
        ]) ?></script>
    </div>
</div>

<!-- Historial de simulaciones -->
<div class="card">
    <h3>Últimas simulaciones</h3>
    <?php if ($sims): ?>
        <table class="table">
            <thead><tr><th>Fecha</th><th>Monto</th><th>Plazo</th><th>Perfil</th><th>Mejor opción</th></tr></thead>
            <tbody>
                <?php $alt = inversion_alternativas(); foreach ($sims as $s): ?>
                    <tr>
                        <td><?= e(date('d/m/Y H:i', strtotime($s['created_at']))) ?></td>
                        <td><?= money($s['monto']) ?></td>
                        <td><?= (int) $s['horizonte_anios'] ?> años</td>
                        <td><?= e($s['perfil_riesgo']) ?></td>
                        <td><?= e($alt[$s['mejor_alternativa']]['nombre'] ?? $s['mejor_alternativa']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="muted">Aún no has realizado simulaciones. <a href="<?= url('simulador.php') ?>">Crea la primera →</a></p>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
