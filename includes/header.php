<?php
require_once __DIR__ . '/functions.php';
$u = usuario_actual();
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · <?= APP_NAME ?></title>
<meta name="description" content="<?= APP_TAGLINE ?>">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
<script>window.EDUFIN_BASE = <?= json_encode(BASE_URL) ?>;</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" defer></script>
<script src="<?= url('assets/js/app.js') ?>" defer></script>
</head>
<body>
<?php if ($u): ?>
<header class="topbar">
    <a class="topbar-brand" href="<?= url('dashboard.php') ?>">📊 <?= APP_NAME ?></a>
    <button class="nav-toggle" aria-label="Menú" onclick="document.body.classList.toggle('nav-open')">☰</button>
    <nav class="topnav">
        <a class="<?= activo('dashboard.php') ?>" href="<?= url('dashboard.php') ?>">Dashboard</a>
        <a class="<?= activo('test.php') ?>" href="<?= url('test.php') ?>">Test</a>
        <a class="<?= activo('riesgo.php') ?>" href="<?= url('riesgo.php') ?>">Perfil de riesgo</a>
        <a class="<?= activo('simulador.php') ?>" href="<?= url('simulador.php') ?>">Simulador</a>
        <a class="<?= activo('educacion.php') ?>" href="<?= url('educacion.php') ?>">Aprende</a>
        <span class="nav-user"><?= e(explode(' ', $u['nombre'])[0]) ?></span>
        <a class="nav-logout" href="<?= url('logout.php') ?>">Salir</a>
    </nav>
</header>
<?php endif; ?>
<main class="container">
