<?php
require_once __DIR__ . '/includes/functions.php';

if (usuario_actual()) {
    redirect('dashboard.php');
}

$errores = [];
$old = ['nombre' => '', 'email' => '', 'edad' => '', 'universidad' => '', 'nivel' => 'Básico'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['nombre']      = trim($_POST['nombre'] ?? '');
    $old['email']       = trim($_POST['email'] ?? '');
    $old['edad']        = trim($_POST['edad'] ?? '');
    $old['universidad'] = trim($_POST['universidad'] ?? '');
    $old['nivel']       = $_POST['nivel'] ?? 'Básico';
    $pass               = $_POST['password'] ?? '';
    $pass2              = $_POST['password2'] ?? '';

    if (strlen($old['nombre']) < 2)             $errores[] = 'Ingresa tu nombre.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errores[] = 'Correo electrónico no válido.';
    if (!ctype_digit($old['edad']) || (int)$old['edad'] < 15 || (int)$old['edad'] > 99)
                                                $errores[] = 'Ingresa una edad válida (15–99).';
    if (strlen($old['universidad']) < 2)        $errores[] = 'Ingresa tu universidad.';
    if (!in_array($old['nivel'], ['Básico', 'Intermedio', 'Avanzado'], true))
                                                $errores[] = 'Selecciona un nivel de conocimiento.';
    if (strlen($pass) < 6)                       $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
    if ($pass !== $pass2)                        $errores[] = 'Las contraseñas no coinciden.';

    if (!$errores) {
        $chk = db()->prepare('SELECT id FROM users WHERE email = ?');
        $chk->execute([$old['email']]);
        if ($chk->fetch()) {
            $errores[] = 'Ya existe una cuenta con ese correo.';
        } else {
            $stmt = db()->prepare(
                'INSERT INTO users (nombre, email, password_hash, edad, universidad, nivel_conocimiento)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $old['nombre'],
                $old['email'],
                password_hash($pass, PASSWORD_DEFAULT),
                (int) $old['edad'],
                $old['universidad'],
                $old['nivel'],
            ]);
            login_usuario((int) db()->lastInsertId());
            redirect('test.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Crear cuenta · <?= APP_NAME ?></title>
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body class="auth-bg">
<div class="auth-card">
    <h1 class="brand">📊 <?= APP_NAME ?></h1>
    <p class="muted"><?= APP_TAGLINE ?></p>
    <h2>Crear cuenta</h2>

    <?php if ($errores): ?>
        <div class="alert alert-error">
            <?php foreach ($errores as $err): ?><p><?= e($err) ?></p><?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" class="form">
        <label>Nombre completo
            <input type="text" name="nombre" value="<?= e($old['nombre']) ?>" required>
        </label>
        <label>Correo electrónico
            <input type="email" name="email" value="<?= e($old['email']) ?>" required>
        </label>
        <div class="form-row">
            <label>Edad
                <input type="number" name="edad" min="15" max="99" value="<?= e($old['edad']) ?>" required>
            </label>
            <label>Nivel de conocimiento financiero
                <select name="nivel">
                    <?php foreach (['Básico', 'Intermedio', 'Avanzado'] as $n): ?>
                        <option value="<?= $n ?>" <?= $old['nivel'] === $n ? 'selected' : '' ?>><?= $n ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <label>Universidad
            <input type="text" name="universidad" value="<?= e($old['universidad']) ?>" required>
        </label>
        <div class="form-row">
            <label>Contraseña
                <input type="password" name="password" required>
            </label>
            <label>Repetir contraseña
                <input type="password" name="password2" required>
            </label>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Crear cuenta</button>
    </form>
    <p class="muted center">¿Ya tienes cuenta? <a href="<?= url('login.php') ?>">Inicia sesión</a></p>
</div>
</body>
</html>
