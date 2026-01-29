-- =============================================
-- Database: sekolah_it
-- Sistem Informasi Terintegrasi Yayasan SDIT
-- =============================================

CREATE DATABASE IF NOT EXISTS sekolah_it 
DEFAULT CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE sekolah_it;

-- =============================================
-- Table: schools
-- Foundation schools (4 SDIT schools)
-- =============================================
CREATE TABLE IF NOT EXISTS schools (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) NOT NULL UNIQUE,
    address TEXT,
    phone VARCHAR(20),
    email VARCHAR(100),
    logo_path VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_code (code),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB;

-- =============================================
-- Table: roles
-- System roles for RBAC
-- =============================================
CREATE TABLE IF NOT EXISTS roles (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    display_name VARCHAR(100) NOT NULL,
    description TEXT,
    level INT UNSIGNED DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- Table: users
-- All system users with tenant association
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    school_id INT UNSIGNED NOT NULL,
    role_id INT UNSIGNED NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    avatar_path VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    last_login TIMESTAMP NULL,
    password_changed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE RESTRICT,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT,
    INDEX idx_school_id (school_id),
    INDEX idx_role_id (role_id),
    INDEX idx_email (email),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB;

-- =============================================
-- Table: audit_logs
-- Security audit trail for all actions
-- =============================================
CREATE TABLE IF NOT EXISTS audit_logs (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    school_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED,
    action VARCHAR(50) NOT NULL,
    entity_type VARCHAR(50),
    entity_id INT UNSIGNED,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_school_id (school_id),
    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_entity (entity_type, entity_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- =============================================
-- Table: sessions
-- Session management for security
-- =============================================
CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(128) PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    payload TEXT,
    last_activity INT UNSIGNED,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_last_activity (last_activity)
) ENGINE=InnoDB;

-- =============================================
-- SEED DATA
-- =============================================

-- Seed Roles (with hierarchy levels)
INSERT INTO roles (name, display_name, description, level) VALUES
('SUPER_ADMIN_YAYASAN', 'Super Admin Yayasan', 'Administrator yayasan dengan akses penuh ke semua sekolah', 5),
('ADMIN_SEKOLAH', 'Admin Sekolah', 'Administrator sekolah dengan akses penuh di sekolahnya', 4),
('KEPALA_SEKOLAH', 'Kepala Sekolah', 'Kepala sekolah dengan akses manajemen dan laporan', 3),
('GURU', 'Guru', 'Guru dengan akses ke data siswa dan kelas', 2),
('TU', 'Tata Usaha', 'Staff administrasi sekolah', 1);

-- Seed Schools (4 SDIT schools)
INSERT INTO schools (name, code, address, phone, email) VALUES
('SDIT Al-Hikmah 1', 'SDIT-01', 'Jl. Pendidikan No. 1, Jakarta', '021-1234567', 'sdit1@yayasan.sch.id'),
('SDIT Al-Hikmah 2', 'SDIT-02', 'Jl. Pendidikan No. 2, Jakarta', '021-2345678', 'sdit2@yayasan.sch.id'),
('SDIT Al-Hikmah 3', 'SDIT-03', 'Jl. Pendidikan No. 3, Jakarta', '021-3456789', 'sdit3@yayasan.sch.id'),
('SDIT Al-Hikmah 4', 'SDIT-04', 'Jl. Pendidikan No. 4, Jakarta', '021-4567890', 'sdit4@yayasan.sch.id');

-- Seed Default Super Admin (password: Admin@123)
-- Note: In production, change this password immediately
INSERT INTO users (school_id, role_id, username, email, password_hash, full_name) VALUES
(1, 1, 'superadmin', 'superadmin@yayasan.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Administrator');

-- Seed Admin for each school (password: Admin@123)
INSERT INTO users (school_id, role_id, username, email, password_hash, full_name) VALUES
(1, 2, 'admin.sdit1', 'admin@sdit1.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin SDIT 1'),
(2, 2, 'admin.sdit2', 'admin@sdit2.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin SDIT 2'),
(3, 2, 'admin.sdit3', 'admin@sdit3.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin SDIT 3'),
(4, 2, 'admin.sdit4', 'admin@sdit4.sch.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin SDIT 4');
