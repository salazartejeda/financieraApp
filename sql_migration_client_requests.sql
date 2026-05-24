-- =====================================================
-- Migración: Solicitudes de clientes nuevos desde App
-- Fecha: 2026-05-23
-- =====================================================

CREATE TABLE IF NOT EXISTS `app_client_requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL COMMENT 'Gestor que envía la solicitud',
  `nombre_completo` VARCHAR(200) NOT NULL,
  `cedula` VARCHAR(30) DEFAULT NULL,
  `telefono` VARCHAR(50) DEFAULT NULL,
  `telefono2` VARCHAR(50) DEFAULT NULL,
  `direccion_domicilio` TEXT DEFAULT NULL,
  `nombre_negocio` VARCHAR(200) DEFAULT NULL,
  `tipo_negocio` VARCHAR(100) DEFAULT NULL,
  `direccion_negocio` TEXT DEFAULT NULL,
  `monto_solicitado` DECIMAL(12,2) DEFAULT 0,
  `plazo_sugerido` INT DEFAULT 0,
  `frecuencia_sugerida` VARCHAR(20) DEFAULT NULL,
  `observaciones` TEXT DEFAULT NULL,
  `foto_cedula` VARCHAR(300) DEFAULT NULL,
  `foto_negocio` VARCHAR(300) DEFAULT NULL,
  `foto_extra` VARCHAR(300) DEFAULT NULL,
  `latitude` VARCHAR(30) DEFAULT NULL,
  `longitude` VARCHAR(30) DEFAULT NULL,
  `device_uuid` VARCHAR(100) DEFAULT NULL,
  `local_uuid` VARCHAR(100) DEFAULT NULL,
  `status` ENUM('pendiente','aprobada','rechazada','procesada') DEFAULT 'pendiente',
  `admin_notes` TEXT DEFAULT NULL,
  `reviewed_by` INT DEFAULT NULL,
  `reviewed_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_user_status` (`user_id`, `status`),
  INDEX `idx_local_uuid` (`local_uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Solicitudes de clientes nuevos desde la app';
