-- ============================================================
-- MIGRACION: Tablas para App Movil de Cobranza
-- Base de datos: base_financiera
-- Fecha: Mayo 2026
-- ============================================================

-- 1. Configuracion de app por financiera
CREATE TABLE IF NOT EXISTS `app_config` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `config_key` VARCHAR(100) NOT NULL,
  `config_value` TEXT,
  `description` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_config_key` (`config_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos iniciales de configuracion
INSERT INTO `app_config` (`config_key`, `config_value`, `description`) VALUES
('app_name', 'Financiera App', 'Nombre de la financiera'),
('app_currency', 'C$', 'Simbolo de moneda'),
('app_currency_code', 'NIO', 'Codigo ISO de moneda'),
('app_date_format', 'd/m/Y', 'Formato de fecha'),
('app_min_version', '1.0.0', 'Version minima requerida de la app'),
('app_logo_url', '', 'URL del logo de la financiera'),
('receipt_width', '58', 'Ancho de recibo en mm (58 o 80)'),
('receipt_header', '', 'Encabezado personalizado del recibo'),
('receipt_footer', 'Gracias por su pago', 'Pie de recibo'),
('gps_required', '0', 'Si GPS es obligatorio (1/0)'),
('offline_max_days', '3', 'Dias maximos offline antes de alertar'),
('sync_auto_interval', '300', 'Intervalo de sync automatica en segundos');

-- 2. Dispositivos registrados
CREATE TABLE IF NOT EXISTS `app_devices` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `device_uuid` VARCHAR(100) NOT NULL,
  `device_model` VARCHAR(100),
  `device_os` VARCHAR(50),
  `device_os_version` VARCHAR(20),
  `app_version` VARCHAR(20),
  `push_token` VARCHAR(255),
  `last_sync` TIMESTAMP NULL,
  `last_login` TIMESTAMP NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_user_id` (`user_id`),
  UNIQUE KEY `uk_device_uuid` (`device_uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Ubicaciones GPS
CREATE TABLE IF NOT EXISTS `app_gps_locations` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `event_type` ENUM('LOGIN','ROUTE_START','VISIT','PAYMENT','EXPENSE','CLOSE_DAY') NOT NULL,
  `latitude` DECIMAL(10, 8),
  `longitude` DECIMAL(11, 8),
  `accuracy` FLOAT,
  `ref_id` INT DEFAULT NULL COMMENT 'ID de referencia (loan_id, customer_id, expense_id, etc.)',
  `ref_type` VARCHAR(50) DEFAULT NULL COMMENT 'Tipo de referencia: payment, customer, expense, etc.',
  `device_uuid` VARCHAR(100),
  `notes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `synced` TINYINT(1) DEFAULT 1,
  `local_uuid` VARCHAR(50) DEFAULT NULL COMMENT 'UUID local para anti-duplicados',
  KEY `idx_user_id` (`user_id`),
  KEY `idx_event_type` (`event_type`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_local_uuid` (`local_uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Gastos operativos del gestor
CREATE TABLE IF NOT EXISTS `app_expenses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `amount` DECIMAL(12, 2) NOT NULL,
  `concept` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) DEFAULT 'general',
  `evidence_path` VARCHAR(500) DEFAULT NULL,
  `latitude` DECIMAL(10, 8) DEFAULT NULL,
  `longitude` DECIMAL(11, 8) DEFAULT NULL,
  `device_uuid` VARCHAR(100),
  `local_uuid` VARCHAR(50) NOT NULL COMMENT 'UUID unico generado por el dispositivo',
  `caja_id` INT DEFAULT NULL,
  `synced` TINYINT(1) DEFAULT 1,
  `sync_status` ENUM('synced','pending','error','conflict','voided') DEFAULT 'synced',
  `expense_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_user_id` (`user_id`),
  KEY `idx_expense_date` (`expense_date`),
  UNIQUE KEY `uk_local_uuid` (`local_uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Cola de sincronizacion
CREATE TABLE IF NOT EXISTS `app_sync_queue` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `device_uuid` VARCHAR(100) NOT NULL,
  `operation_type` ENUM('payment','expense','location','close_day','schedule','route_order') NOT NULL,
  `local_uuid` VARCHAR(50) NOT NULL COMMENT 'UUID unico del dispositivo',
  `payload` JSON NOT NULL COMMENT 'Datos de la operacion en JSON',
  `status` ENUM('pending','processing','completed','failed','conflict') DEFAULT 'pending',
  `server_ref_id` INT DEFAULT NULL COMMENT 'ID asignado por el servidor tras procesar',
  `error_message` TEXT,
  `attempts` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `processed_at` TIMESTAMP NULL,
  KEY `idx_user_device` (`user_id`, `device_uuid`),
  KEY `idx_status` (`status`),
  UNIQUE KEY `uk_local_uuid` (`local_uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Bitacora de auditoria
CREATE TABLE IF NOT EXISTS `app_audit_log` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `action` VARCHAR(100) NOT NULL COMMENT 'ej: payment_created, payment_voided, expense_created, login, logout, sync, config_change',
  `entity_type` VARCHAR(50) DEFAULT NULL COMMENT 'ej: loan_payment, expense, customer, loan',
  `entity_id` INT DEFAULT NULL,
  `old_value` TEXT DEFAULT NULL,
  `new_value` TEXT DEFAULT NULL,
  `reason` TEXT DEFAULT NULL COMMENT 'Motivo del cambio',
  `ip_address` VARCHAR(45),
  `device_uuid` VARCHAR(100),
  `latitude` DECIMAL(10, 8) DEFAULT NULL,
  `longitude` DECIMAL(11, 8) DEFAULT NULL,
  `metadata` JSON DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_user_id` (`user_id`),
  KEY `idx_action` (`action`),
  KEY `idx_entity` (`entity_type`, `entity_id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Programacion de clientes (gestor propone para dia siguiente)
CREATE TABLE IF NOT EXISTS `app_schedules` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `customer_id` INT NOT NULL,
  `loan_id` INT DEFAULT NULL,
  `schedule_date` DATE NOT NULL,
  `priority` INT DEFAULT 0,
  `notes` TEXT,
  `status` ENUM('proposed','approved','rejected','completed','no_contact','rescheduled') DEFAULT 'proposed',
  `reviewed_by` INT DEFAULT NULL,
  `reviewed_at` TIMESTAMP NULL,
  `local_uuid` VARCHAR(50),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_user_date` (`user_id`, `schedule_date`),
  KEY `idx_customer` (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Orden de ruta local (se sincroniza pero es referencia del gestor)
CREATE TABLE IF NOT EXISTS `app_route_order` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `route_date` DATE NOT NULL,
  `customer_id` INT NOT NULL,
  `loan_id` INT DEFAULT NULL,
  `position` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_user_date` (`user_id`, `route_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Cierres diarios del gestor (complementa la caja existente)
CREATE TABLE IF NOT EXISTS `app_daily_closings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `closing_date` DATE NOT NULL,
  `total_collected` DECIMAL(12, 2) DEFAULT 0,
  `total_expenses` DECIMAL(12, 2) DEFAULT 0,
  `total_disbursements` DECIMAL(12, 2) DEFAULT 0,
  `expected_cash` DECIMAL(12, 2) DEFAULT 0,
  `declared_cash` DECIMAL(12, 2) DEFAULT 0,
  `difference` DECIMAL(12, 2) DEFAULT 0,
  `receipts_count` INT DEFAULT 0,
  `clients_visited` INT DEFAULT 0,
  `latitude` DECIMAL(10, 8) DEFAULT NULL,
  `longitude` DECIMAL(11, 8) DEFAULT NULL,
  `device_uuid` VARCHAR(100),
  `local_uuid` VARCHAR(50),
  `notes` TEXT,
  `caja_id` INT DEFAULT NULL,
  `synced` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_user_date` (`user_id`, `closing_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Agregar columnas necesarias a tablas existentes
-- Columna para UUID local en loan_payments (anti-duplicados)
ALTER TABLE `loan_payments` 
  ADD COLUMN IF NOT EXISTS `local_uuid` VARCHAR(50) DEFAULT NULL COMMENT 'UUID local del dispositivo para anti-duplicados',
  ADD COLUMN IF NOT EXISTS `device_uuid` VARCHAR(100) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `latitude` DECIMAL(10, 8) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `longitude` DECIMAL(11, 8) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `sync_status` ENUM('synced','pending','conflict') DEFAULT 'synced';

-- Indice para anti-duplicados
ALTER TABLE `loan_payments` ADD INDEX IF NOT EXISTS `idx_local_uuid` (`local_uuid`);

-- Columna URL en branch para multi-financiera (si no existe)
-- ALTER TABLE `branch` ADD COLUMN IF NOT EXISTS `api_url` VARCHAR(255) DEFAULT NULL;

-- 11. Columna de supervision en roles (Fase 5)
ALTER TABLE `roles` ADD COLUMN IF NOT EXISTS `ac_supervision` VARCHAR(1) DEFAULT 'N' COMMENT 'Permiso de supervisión de gestores';

-- 12. Columna visited_at en app_schedules (Fase 5)
ALTER TABLE `app_schedules` ADD COLUMN IF NOT EXISTS `visited_at` TIMESTAMP NULL COMMENT 'Fecha/hora de visita real';

-- 13. Medio de pago en loan_payments (para diferenciar APP/WEB)
ALTER TABLE `loan_payments` ADD COLUMN IF NOT EXISTS `medio` VARCHAR(20) DEFAULT NULL COMMENT 'Medio de pago: WEB, APP, APP_OFFLINE';

-- 14. Configuración adicional
INSERT IGNORE INTO `app_config` (`config_key`, `config_value`, `description`) VALUES
('require_gps_for_payment', 'N', 'Requiere GPS para registrar pago'),
('max_offline_payments', '50', 'Máximo de pagos offline antes de forzar sync'),
('allow_expense_without_evidence', 'Y', 'Permitir gastos sin foto de evidencia'),
('supervisor_can_void', 'Y', 'Supervisor puede anular pagos de otros gestores');
