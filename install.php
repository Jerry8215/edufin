<?php
/**
 * Instalador EduFin.
 * Crea la base de datos, las tablas y un usuario demo con datos de ejemplo.
 * Ejecutar una sola vez:  http://localhost/edufin/install.php
 */
require_once __DIR__ . '/config/config.php';

$mensajes = [];
$error    = null;

try {
    // 1) Conectar sin seleccionar base de datos y crearla.
    $pdoRoot = new PDO(
        sprintf('mysql:host=%s;port=%s;charset=%s', DB_HOST, DB_PORT, DB_CHARSET),
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // 2) Ejecutar el esquema (schema.sql).
    $sql = file_get_contents(__DIR__ . '/sql/schema.sql');
    if ($sql === false) {
        throw new RuntimeException('No se encontró sql/schema.sql');
    }
    $pdoRoot->exec($sql);
    $mensajes[] = 'Base de datos y tablas creadas correctamente.';

    // 3) Conectar ya a la base de datos creada.
    require_once __DIR__ . '/config/db.php';
    $pdo = db();

    // 4) Sembrar usuario demo (con hash de contraseña real).
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
    foreach (['education_progress', 'simulations', 'risk_profiles', 'test_results', 'users'] as $t) {
        $pdo->exec("DELETE FROM $t");
    }
    $pdo->exec('ALTER TABLE users AUTO_INCREMENT = 1');
    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

    $hash = password_hash('demo1234', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        'INSERT INTO users (id, nombre, email, password_hash, edad, universidad, nivel_conocimiento)
         VALUES (1, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute(['María Demo', 'demo@edufin.ec', $hash, 21,
                    'Universidad Central del Ecuador', 'Intermedio']);

    $pdo->prepare(
        'INSERT INTO test_results (user_id, aciertos, total, porcentaje, nivel_resultado, respuestas_json)
         VALUES (1, 7, 10, 70, "Intermedio", ?)'
    )->execute([json_encode([1,2,1,1,1,2,1,0,1,0])]);

    $pdo->prepare(
        'INSERT INTO risk_profiles (user_id, puntos, perfil, respuestas_json)
         VALUES (1, 18, "Moderado", ?)'
    )->execute([json_encode([2,3,3,2,3,2,3])]);

    $pdo->prepare(
        'INSERT INTO simulations (user_id, monto, horizonte_anios, perfil_riesgo, mejor_alternativa, resultados_json)
         VALUES (1, 1000.00, 5, "Moderado", "acciones", ?)'
    )->execute([json_encode(['poliza'=>1435.63,'bonos'=>1503.66,'fondo'=>1574.24,'acciones'=>1762.34])]);

    $ins = $pdo->prepare('INSERT INTO education_progress (user_id, modulo_id) VALUES (1, ?)');
    foreach (['acciones', 'bonos', 'diversificacion'] as $m) {
        $ins->execute([$m]);
    }

    $mensajes[] = 'Usuario demo creado: <b>demo@edufin.ec</b> / <b>demo1234</b>';
    $mensajes[] = 'Datos de ejemplo cargados (test, perfil de riesgo, simulación y progreso).';
} catch (Throwable $ex) {
    $error = $ex->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Instalación · <?= APP_NAME ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="auth-bg">
<div class="auth-card" style="max-width:560px">
    <h1 class="brand">📊 <?= APP_NAME ?></h1>
    <h2>Instalación</h2>
    <?php if ($error): ?>
        <div class="alert alert-error">
            <strong>Ocurrió un error:</strong><br><?= e($error) ?>
            <p class="muted" style="margin-top:10px">Revisa que MySQL esté activo en XAMPP y que las
            credenciales en <code>config/config.php</code> sean correctas.</p>
        </div>
    <?php else: ?>
        <div class="alert alert-success">
            <?php foreach ($mensajes as $m): ?><p>✅ <?= $m ?></p><?php endforeach; ?>
        </div>
        <p class="muted">La instalación finalizó. Por seguridad, elimina <code>install.php</code> después de usarlo.</p>
        <a class="btn btn-primary btn-block" href="<?= BASE_URL ?>/login.php">Ir al inicio de sesión →</a>
    <?php endif; ?>
</div>
</body>
</html>
