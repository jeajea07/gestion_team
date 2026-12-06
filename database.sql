CREATE DATABASE IF NOT EXISTS gestion_team CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_team;

CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL,
    location VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE positions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    department_id INT NULL,
    position_id INT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'chef', 'membre') NOT NULL DEFAULT 'membre',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id),
    FOREIGN KEY (position_id) REFERENCES positions(id)
);

CREATE TABLE role_permissions (
    role ENUM('chef', 'membre') NOT NULL,
    permission VARCHAR(50) NOT NULL,
    PRIMARY KEY (role, permission)
);

CREATE TABLE password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    actor_id INT NULL,
    action VARCHAR(50) NOT NULL,
    target_type VARCHAR(30) NOT NULL,
    target_id INT NULL,
    details VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (actor_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_attempts (email, ip)
);

INSERT INTO departments (name, description, location) VALUES
('Marketing', 'Développer la marque, comprendre les clients et faire rayonner nos produits.', 'Antananarivo'),
('Ressources humaines', 'Accompagner les collaborateurs et développer une culture de travail positive.', 'Antananarivo'),
('Production', 'Garantir la qualité, la continuité et l''amélioration des opérations.', 'Antsirabe');

INSERT INTO positions (name) VALUES
('Chef de département'),
('Responsable contenu'),
('Designer graphique'),
('Chargé de communication'),
('Chargé de recrutement'),
('Gestionnaire RH'),
('Superviseur qualité'),
('Technicien production');

INSERT INTO role_permissions (role, permission) VALUES
('chef', 'team.update'),
('chef', 'member.create'),
('chef', 'member.update'),
('chef', 'member.delete');
