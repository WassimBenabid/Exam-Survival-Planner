CREATE DATABASE IF NOT EXISTS exam_survival_planner
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE exam_survival_planner;

-- Comptes des étudiants et informations d'authentification.
CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Matières suivies par chaque étudiant avec les données de priorité.
CREATE TABLE IF NOT EXISTS subjects (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    difficulty TINYINT UNSIGNED NOT NULL,
    coefficient DECIMAL(4,1) NOT NULL,
    UNIQUE KEY uq_subject_user_name (user_id, name),
    CONSTRAINT chk_subject_difficulty CHECK (difficulty BETWEEN 1 AND 5),
    CONSTRAINT chk_subject_coefficient CHECK (coefficient >= 0.1 AND coefficient <= 20),
    CONSTRAINT fk_subject_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Une échéance au maximum est associée à chaque matière.
CREATE TABLE IF NOT EXISTS exams (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    subject_id BIGINT UNSIGNED NOT NULL UNIQUE,
    exam_date DATE NOT NULL,
    CONSTRAINT fk_exam_subject FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    INDEX idx_exam_date (exam_date)
) ENGINE=InnoDB;

-- Heures de révision disponibles, uniques pour chaque jour et utilisateur.
CREATE TABLE IF NOT EXISTS availabilities (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    day_name ENUM('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday') NOT NULL,
    available_hours TINYINT UNSIGNED NOT NULL DEFAULT 0,
    UNIQUE KEY uq_availability_user_day (user_id, day_name),
    CONSTRAINT chk_available_hours CHECK (available_hours <= 12),
    CONSTRAINT fk_availability_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Séances générées par date et matière pour chaque utilisateur.
CREATE TABLE IF NOT EXISTS study_plans (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    subject_id BIGINT UNSIGNED NOT NULL,
    study_date DATE NOT NULL,
    hours DECIMAL(4,1) NOT NULL,
    UNIQUE KEY uq_plan_subject_date (user_id, subject_id, study_date),
    CONSTRAINT chk_plan_hours CHECK (hours > 0 AND hours <= 12),
    CONSTRAINT fk_plan_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_plan_subject FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    INDEX idx_plan_user_date (user_id, study_date)
) ENGINE=InnoDB;
