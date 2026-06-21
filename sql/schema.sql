-- ============================================================
-- EduFin - Esquema de base de datos
-- Tesis: Educación financiera e inversión para universitarios
-- Importar desde phpMyAdmin o:  mysql -u root < schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS edufin
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE edufin;

-- Para reimportar limpio:
DROP TABLE IF EXISTS education_progress;
DROP TABLE IF EXISTS simulations;
DROP TABLE IF EXISTS risk_profiles;
DROP TABLE IF EXISTS test_results;
DROP TABLE IF EXISTS users;

-- ------------------------------------------------------------
-- Usuarios
-- ------------------------------------------------------------
CREATE TABLE users (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    nombre              VARCHAR(100)  NOT NULL,
    email               VARCHAR(150)  NOT NULL UNIQUE,
    password_hash       VARCHAR(255)  NOT NULL,
    edad                INT           NOT NULL,
    universidad         VARCHAR(150)  NOT NULL,
    nivel_conocimiento  ENUM('Básico','Intermedio','Avanzado') NOT NULL DEFAULT 'Básico',
    created_at          TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Resultados del test de educación financiera
-- ------------------------------------------------------------
CREATE TABLE test_results (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NOT NULL,
    aciertos        INT NOT NULL,
    total           INT NOT NULL,
    porcentaje      INT NOT NULL,
    nivel_resultado VARCHAR(20) NOT NULL,
    respuestas_json TEXT,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Perfiles de riesgo
-- ------------------------------------------------------------
CREATE TABLE risk_profiles (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NOT NULL,
    puntos          INT NOT NULL,
    perfil          ENUM('Conservador','Moderado','Agresivo') NOT NULL,
    respuestas_json TEXT,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Simulaciones de inversión
-- ------------------------------------------------------------
CREATE TABLE simulations (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NOT NULL,
    monto           DECIMAL(12,2) NOT NULL,
    horizonte_anios INT NOT NULL,
    perfil_riesgo   VARCHAR(20),
    mejor_alternativa VARCHAR(50),
    resultados_json TEXT,
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Progreso educativo (un registro por módulo completado)
-- ------------------------------------------------------------
CREATE TABLE education_progress (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    modulo_id   VARCHAR(50) NOT NULL,
    completado  TINYINT(1) NOT NULL DEFAULT 1,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_user_modulo (user_id, modulo_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- NOTA: Los datos demo (usuario demo@edufin.ec / demo1234) se
-- cargan con el instalador install.php para generar el hash de
-- contraseña correcto. Recomendado: abrir install.php en el
-- navegador una sola vez tras importar este esquema.
-- ============================================================
