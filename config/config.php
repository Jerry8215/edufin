<?php
/**
 * Configuración general de la aplicación EduFin.
 * Tesis: Educación financiera e inversión para universitarios ecuatorianos.
 */

// Mostrar errores solo en desarrollo (comentar en producción).
error_reporting(E_ALL);
ini_set('display_errors', '1');

// --- Parámetros de la base de datos (valores por defecto para XAMPP) ---
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'edufin');
define('DB_USER', 'root');
define('DB_PASS', '');           // En XAMPP normalmente está vacío.
define('DB_CHARSET', 'utf8mb4');

// --- Aplicación ---
define('APP_NAME', 'EduFin');
define('APP_TAGLINE', 'Educación financiera para universitarios');
define('APP_CURRENCY', '$');     // Dólar estadounidense (Ecuador).

// Ruta base del sitio. Ajustar si se instala en un subdirectorio distinto.
// Ej.: si la app está en http://localhost/edufin/ entonces BASE_URL = '/edufin'
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$scriptDir = preg_replace('#/(config|includes|api)$#', '', $scriptDir);
define('BASE_URL', rtrim($scriptDir, '/'));

// Zona horaria de Ecuador.
date_default_timezone_set('America/Guayaquil');

// Iniciar sesión de forma segura.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
