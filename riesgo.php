<?php
require_once __DIR__ . '/includes/functions.php';
requiere_login();
$u = usuario_actual();
$preguntas = riesgo_preguntas();
$total = count($preguntas);
$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $puntos = 0;
    $respuestas = [];
    foreach ($preguntas as $i => $p) {
        $sel = isset($_POST['q' . $i]) ? (int) $_POST['q' . $i] : 0;
        $sel = max(0, min($sel, count($p['opciones']) - 1));
        $respuestas[] = $sel;
        $puntos += $p['opciones'][$sel]['puntos'];
    }
    $clas = riesgo_clasificar($puntos);

    $stmt = db()->prepare(
        'INSERT INTO risk_profiles (user_id, puntos, perfil, respuestas_json) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$u['id'], $puntos, $clas['perfil'], json_encode($respuestas)]);

    $resultado = ['puntos' => $puntos, 'clas' => $clas];
}

$pageTitle = 'Perfil de riesgo';
require __DIR__ . '/includes/header.php';
?>

<?php if ($resultado): ?>
    <section class="page-head">
        <h1>Tu perfil de riesgo</h1>
        <p class="muted">Define qué tipo de inversiones se ajustan mejor a ti.</p>
    </section>

    <div class="card result-card">
        <div class="profile-emblem" style="background:<?= e($resultado['clas']['color']) ?>">
            <?= e($resultado['clas']['perfil']) ?>
        </div>
        <div>
            <h2>Eres un inversor <?= e($resultado['clas']['perfil']) ?></h2>
            <p><?= e($resultado['clas']['mensaje']) ?></p>
            <p class="muted">Puntaje: <?= $resultado['puntos'] ?> de 28</p>
            <div class="cta-row">
                <a class="btn btn-primary" href="<?= url('simulador.php') ?>">Siguiente: Simular inversiones →</a>
                <a class="btn btn-ghost" href="<?= url('dashboard.php') ?>">Ver mi dashboard</a>
            </div>
        </div>
    </div>

    <div class="info-grid">
        <?php foreach (inversion_recomendadas($resultado['clas']['perfil']) as $key):
            $a = inversion_alternativas()[$key]; ?>
            <div class="card">
                <h4><?= e($a['nombre']) ?></h4>
                <p class="muted"><?= e($a['desc']) ?></p>
                <p class="rate">Rendimiento estimado: <strong><?= number_format($a['tasa'] * 100, 1) ?>% anual</strong></p>
            </div>
        <?php endforeach; ?>
    </div>

<?php else: ?>
    <section class="page-head">
        <h1>Perfil de riesgo</h1>
        <p class="muted">Responde con sinceridad. Usaremos tu perfil para personalizar el simulador.</p>
    </section>

    <form method="post" class="quiz">
        <?php foreach ($preguntas as $i => $p): ?>
            <div class="card quiz-q">
                <p class="quiz-title"><?= ($i + 1) . '. ' . e($p['pregunta']) ?></p>
                <div class="options">
                    <?php foreach ($p['opciones'] as $j => $op): ?>
                        <label class="option">
                            <input type="radio" name="q<?= $i ?>" value="<?= $j ?>" required>
                            <span><?= e($op['texto']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <div class="quiz-foot">
            <span class="muted" id="quizProgress">0 / <?= $total ?> respondidas</span>
            <button class="btn btn-primary" type="submit">Calcular mi perfil</button>
        </div>
    </form>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
