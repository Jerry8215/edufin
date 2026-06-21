<?php
require_once __DIR__ . '/includes/functions.php';
requiere_login();
$u = usuario_actual();
$preguntas = test_preguntas();
$total = count($preguntas);
$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aciertos = 0;
    $respuestas = [];
    foreach ($preguntas as $i => $p) {
        $r = isset($_POST['q' . $i]) ? (int) $_POST['q' . $i] : -1;
        $respuestas[] = $r;
        if ($r === $p['correcta']) {
            $aciertos++;
        }
    }
    $clas = test_clasificar($aciertos, $total);

    $stmt = db()->prepare(
        'INSERT INTO test_results (user_id, aciertos, total, porcentaje, nivel_resultado, respuestas_json)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $u['id'], $aciertos, $total, $clas['pct'], $clas['nivel'], json_encode($respuestas)
    ]);

    $resultado = [
        'aciertos'   => $aciertos,
        'total'      => $total,
        'clas'       => $clas,
        'respuestas' => $respuestas,
    ];
}

$pageTitle = 'Test de educación financiera';
require __DIR__ . '/includes/header.php';
?>

<?php if ($resultado): ?>
    <section class="page-head">
        <h1>Resultado del test</h1>
        <p class="muted">Tu nivel de educación financiera según tus respuestas.</p>
    </section>

    <div class="card result-card">
        <div class="score-ring" style="--pct:<?= $resultado['clas']['pct'] ?>">
            <span><?= $resultado['aciertos'] ?>/<?= $resultado['total'] ?></span>
        </div>
        <div>
            <span class="badge badge-level"><?= e($resultado['clas']['nivel']) ?></span>
            <h2><?= $resultado['clas']['pct'] ?>% de aciertos</h2>
            <p><?= e($resultado['clas']['mensaje']) ?></p>
            <div class="cta-row">
                <a class="btn btn-primary" href="<?= url('riesgo.php') ?>">Siguiente: Perfil de riesgo →</a>
                <a class="btn btn-ghost" href="<?= url('educacion.php') ?>">Reforzar con la sección Aprende</a>
            </div>
        </div>
    </div>

    <h3 class="section-title">Revisión de respuestas</h3>
    <div class="review-list">
        <?php foreach ($preguntas as $i => $p):
            $marc = $resultado['respuestas'][$i];
            $ok = $marc === $p['correcta']; ?>
            <div class="card review-item <?= $ok ? 'ok' : 'bad' ?>">
                <p class="review-q"><?= ($i + 1) . '. ' . e($p['pregunta']) ?>
                    <span class="tag"><?= $ok ? '✔ Correcta' : '✘ Incorrecta' ?></span>
                </p>
                <p class="muted">Respuesta correcta: <strong><?= e($p['opciones'][$p['correcta']]) ?></strong></p>
                <?php if (!$ok && $marc >= 0): ?>
                    <p class="muted">Tu respuesta: <?= e($p['opciones'][$marc]) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <p class="center"><a class="btn btn-ghost" href="<?= url('test.php') ?>">Repetir test</a></p>

<?php else: ?>
    <section class="page-head">
        <h1>Test de educación financiera</h1>
        <p class="muted">Responde estas <?= $total ?> preguntas para conocer tu nivel. Es el primer paso del recorrido.</p>
    </section>

    <form method="post" class="quiz" id="quizForm">
        <?php foreach ($preguntas as $i => $p): ?>
            <div class="card quiz-q" data-q="<?= $i ?>">
                <p class="quiz-title"><?= ($i + 1) . '. ' . e($p['pregunta']) ?></p>
                <div class="options">
                    <?php foreach ($p['opciones'] as $j => $op): ?>
                        <label class="option">
                            <input type="radio" name="q<?= $i ?>" value="<?= $j ?>" required>
                            <span><?= e($op) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <div class="quiz-foot">
            <span class="muted" id="quizProgress">0 / <?= $total ?> respondidas</span>
            <button class="btn btn-primary" type="submit">Calcular mi nivel</button>
        </div>
    </form>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
