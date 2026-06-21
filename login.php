<?php
require_once __DIR__ . '/includes/functions.php';

if (usuario_actual()) {
    redirect('dashboard.php');
}

$error = null;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = db()->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password_hash'])) {
        login_usuario((int) $user['id']);
        redirect('dashboard.php');
    }
    $error = 'Correo o contraseña incorrectos.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Iniciar sesión · <?= APP_NAME ?></title>
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body class="auth-bg">
<div class="auth-card">
    <h1 class="brand">📊 <?= APP_NAME ?></h1>
    <p class="muted"><?= APP_TAGLINE ?></p>
    <h2>Iniciar sesión</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><p><?= e($error) ?></p></div>
    <?php endif; ?>

    <form method="post" class="form">
        <label>Correo electrónico
            <input type="email" name="email" value="<?= e($email) ?>" required autofocus>
        </label>
        <label>Contraseña
            <input type="password" name="password" required>
        </label>
        <button class="btn btn-primary btn-block" type="submit">Entrar</button>
    </form>

    <div class="demo-box">
        <strong>Cuenta de demostración</strong>
        <p>Correo: <code>demo@edufin.ec</code> · Contraseña: <code>demo1234</code></p>
    </div>

    <p class="muted center">¿No tienes cuenta? <a href="<?= url('registro.php') ?>">Regístrate</a></p>
</div>
</body>
</html>
