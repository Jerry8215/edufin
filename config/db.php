<?php
/**
 * Conexión a la base de datos mediante PDO.
 * Devuelve una única instancia compartida (patrón singleton simple).
 */
require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_CHARSET
    );

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        http_response_code(500);
        die(
            '<div style="font-family:sans-serif;max-width:600px;margin:80px auto;'
            . 'padding:24px;border:1px solid #e11;border-radius:12px;color:#333">'
            . '<h2 style="color:#e11">No se pudo conectar a la base de datos</h2>'
            . '<p>Verifica que MySQL esté activo (XAMPP) y que hayas importado '
            . '<code>sql/schema.sql</code>.</p>'
            . '<p style="color:#888;font-size:13px">Detalle: '
            . htmlspecialchars($e->getMessage()) . '</p></div>'
        );
    }

    return $pdo;
}
