<?php
/**
 * Endpoint: marca/desmarca un módulo educativo como completado.
 * Devuelve JSON. Usado por assets/js/app.js.
 */
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json; charset=utf-8');

$u = usuario_actual();
if (!$u) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'No autenticado']);
    exit;
}

$modulo = $_POST['modulo'] ?? '';
$idsValidos = array_column(educacion_modulos(), 'id');
if (!in_array($modulo, $idsValidos, true)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Módulo no válido']);
    exit;
}

// Alternar estado.
$stmt = db()->prepare('SELECT id FROM education_progress WHERE user_id = ? AND modulo_id = ?');
$stmt->execute([$u['id'], $modulo]);
$existe = $stmt->fetch();

if ($existe) {
    db()->prepare('DELETE FROM education_progress WHERE user_id = ? AND modulo_id = ?')
        ->execute([$u['id'], $modulo]);
    $done = false;
} else {
    db()->prepare('INSERT INTO education_progress (user_id, modulo_id, completado) VALUES (?, ?, 1)')
        ->execute([$u['id'], $modulo]);
    $done = true;
}

$total = count($idsValidos);
$hechos = count(modulos_completados($u['id']));

echo json_encode([
    'ok'         => true,
    'done'       => $done,
    'completados'=> $hechos,
    'total'      => $total,
    'porcentaje' => $total ? round($hechos / $total * 100) : 0,
]);
