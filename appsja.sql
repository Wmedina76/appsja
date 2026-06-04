DROP DATABASE IF EXISTS appsja;
CREATE DATABASE appsja;
USE appsja;
SET NAMES utf8mb4;
SET COLLATE utf8mb4_unicode_ci;


-- =========================
-- CARRERAS
-- =========================
CREATE TABLE carreras (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL UNIQUE
);

INSERT INTO carreras (nombre) VALUES
('Electromecánica'),
('Biomédica'),
('Riego y Producción Agrícola'),
('Gastronomía'),
('Derecho'),
('Enfermería'),
('Educación Básica'),
('Educación Inicial');

-- =========================
-- USUARIOS
-- =========================
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NULL,
  correo VARCHAR(100) UNIQUE NOT NULL,
  clave VARCHAR(255) NOT NULL,
  rol ENUM('estudiante','docente','administrativo') NOT NULL,
  carrera_id INT NULL,
  creado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (carrera_id) REFERENCES carreras(id) ON DELETE SET NULL
);

-- =========================
-- SOLICITUDES
-- =========================
CREATE TABLE solicitudes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cedula VARCHAR(20) NOT NULL,
  carrera_id INT NOT NULL,
  asignatura VARCHAR(100) NOT NULL,
  docente VARCHAR(100) NOT NULL,
  docente_id INT NULL,
  estudiante_id INT NOT NULL,
  motivo TEXT NOT NULL,
  archivo VARCHAR(255) NOT NULL,
  estado_admin ENUM('pendiente','aprobado','rechazado') DEFAULT 'pendiente',
  estado_docente ENUM('pendiente','visto') DEFAULT 'pendiente',
  fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
  
  FOREIGN KEY (carrera_id) REFERENCES carreras(id) ON DELETE CASCADE,
  FOREIGN KEY (docente_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  FOREIGN KEY (estudiante_id) REFERENCES usuarios(id) ON DELETE CASCADE
);


-- =========================
-- NOTIFICACIONES
-- =========================
CREATE TABLE notificaciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT,
  mensaje TEXT,
  leido TINYINT DEFAULT 0,
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- =========================
-- QR TOKENS (Fase 1)
-- =========================
CREATE TABLE qr_tokens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  token VARCHAR(64) UNIQUE NOT NULL,
  rol ENUM('estudiante','docente','administrativo') NOT NULL,
  usado TINYINT DEFAULT 0,
  usado_en DATETIME NULL,
  expira_en DATETIME NULL,
  creado_en DATETIME DEFAULT CURRENT_TIMESTAMP
);
