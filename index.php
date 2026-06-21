<?php
require_once __DIR__ . '/includes/functions.php';
// La portada redirige según el estado de sesión.
redirect(usuario_actual() ? 'dashboard.php' : 'login.php');
