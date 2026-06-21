<?php
require_once __DIR__ . '/includes/functions.php';
requiere_login();
$u = usuario_actual();
$modulos = educacion_modulos();
$completados = modulos_completados($u['id']);

// Recomendación según el nivel del test.
$test = ultimo_test($u['id']);
$nivelTest = $test['nivel_resultado'] ?? null;

$pageTitle = 'Aprende';
require __DIR__ . '/includes/header.php';
?>

<section class="page-head">
    <h1>Educación financiera</h1>
    <p class="muted">Conceptos esenciales para invertir con criterio. Marca cada módulo cuando lo termines.</p>
</section>

<?php if ($nivelTest): ?>
    <div class="alert alert-info">
        Tu nivel en el test fue <strong><?= e($nivelTest) ?></strong>.
        <?php if ($nivelTest === 'Básico'): ?>
            Te recomendamos empezar por <em>El interés compuesto</em> y <em>Presupuesto y fondo de emergencia</em>.
        <?php elseif ($nivelTest === 'Intermedio'): ?>
            Refuerza <em>Diversificación</em> y <em>Riesgo y rentabilidad</em>.
        <?php else: ?>
            ¡Buen nivel! Repasa estos módulos para consolidar lo aprendido.
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php
$hechos = count($completados);
$totalM = count($modulos);
$pct = $totalM ? round($hechos / $totalM * 100) : 0;
?>
<div class="card progress-card">
    <div>
        <strong>Tu progreso educativo</strong>
        <p class="muted"><?= $hechos ?> de <?= $totalM ?> módulos completados</p>
    </div>
    <div class="progress-bar"><div class="progress-fill" style="width:<?= $pct ?>%"><?= $pct ?>%</div></div>
</div>

<div class="modules-grid">
    <?php foreach ($modulos as $m):
        $done = in_array($m['id'], $completados, true); ?>
        <article class="card module-card <?= $done ? 'done' : '' ?>" id="mod-<?= e($m['id']) ?>">
            <div class="module-icon"><?= $m['icono'] ?></div>
            <h3><?= e($m['titulo']) ?></h3>
            <p class="muted"><?= e($m['resumen']) ?></p>
            <div class="module-body"><?= $m['contenido'] ?></div>
            <button class="btn <?= $done ? 'btn-success' : 'btn-ghost' ?> btn-mod"
                    data-modulo="<?= e($m['id']) ?>" data-done="<?= $done ? '1' : '0' ?>">
                <?= $done ? '✔ Completado' : 'Marcar como leído' ?>
            </button>
        </article>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
