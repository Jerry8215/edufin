<?php
/**
 * Funciones de apoyo: autenticación, helpers de vista y acceso a datos.
 */
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/data.php';

/* ---------- Sesión / autenticación ---------- */

function usuario_actual(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $cache = $stmt->fetch() ?: null;
    return $cache;
}

function requiere_login(): void
{
    if (!usuario_actual()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}

function login_usuario(int $id): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $id;
}

function logout_usuario(): void
{
    $_SESSION = [];
    session_destroy();
}

/* ---------- Helpers de vista ---------- */

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function money($n): string
{
    return APP_CURRENCY . number_format((float) $n, 2, '.', ',');
}

function activo(string $page): string
{
    $current = basename($_SERVER['PHP_SELF']);
    return $current === $page ? 'active' : '';
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

/* ---------- Acceso a datos del usuario ---------- */

function ultimo_test(int $userId): ?array
{
    $stmt = db()->prepare(
        'SELECT * FROM test_results WHERE user_id = ? ORDER BY created_at DESC LIMIT 1'
    );
    $stmt->execute([$userId]);
    return $stmt->fetch() ?: null;
}

function ultimo_riesgo(int $userId): ?array
{
    $stmt = db()->prepare(
        'SELECT * FROM risk_profiles WHERE user_id = ? ORDER BY created_at DESC LIMIT 1'
    );
    $stmt->execute([$userId]);
    return $stmt->fetch() ?: null;
}

function simulaciones(int $userId, int $limit = 10): array
{
    $stmt = db()->prepare(
        'SELECT * FROM simulations WHERE user_id = ? ORDER BY created_at DESC LIMIT ' . (int) $limit
    );
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function modulos_completados(int $userId): array
{
    $stmt = db()->prepare(
        'SELECT modulo_id FROM education_progress WHERE user_id = ? AND completado = 1'
    );
    $stmt->execute([$userId]);
    return array_column($stmt->fetchAll(), 'modulo_id');
}

/* ---------- Lógica del simulador (interés compuesto) ---------- */

/**
 * Calcula el valor final de una inversión con capitalización anual.
 */
function valor_futuro(float $capital, float $tasaAnual, int $anios): float
{
    return round($capital * pow(1 + $tasaAnual, $anios), 2);
}

/**
 * Genera la serie año a año para graficar.
 */
function serie_crecimiento(float $capital, float $tasaAnual, int $anios): array
{
    $serie = [];
    for ($i = 0; $i <= $anios; $i++) {
        $serie[] = round($capital * pow(1 + $tasaAnual, $i), 2);
    }
    return $serie;
}
