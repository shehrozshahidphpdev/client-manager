-- Database: teamsync
-- Description: Schema for TeamSync application to manage clients, projects, and communications
-- Created: April 28, 2025

-- Create database
CREATE DATABASE IF NOT EXISTS teamsync;
USE teamsync;

-- Table: client
-- Purpose: Stores client profiles
CREATE TABLE client (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL,
phone VARCHAR(20) NULL,
company VARCHAR(100) NULL,
address TEXT NULL,
industry VARCHAR(50) NULL,
status ENUM('Active', 'Inactive', 'Prospect') NOT NULL DEFAULT 'Prospect',
notes TEXT NULL,
created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
deleted_at TIMESTAMP NULL,
UNIQUE (email),
INDEX idx_name (name),
INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: user
-- Purpose: Stores team member accounts
CREATE TABLE user (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL,
password VARCHAR(255) NOT NULL,
role ENUM('Admin', 'Team Member') NOT NULL DEFAULT 'Team Member',
created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
deleted_at TIMESTAMP NULL,
UNIQUE (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: project
-- Purpose: Stores project details
CREATE TABLE project (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
client_id BIGINT UNSIGNED NOT NULL,
name VARCHAR(100) NOT NULL,
description TEXT NULL,
status ENUM('Pending', 'In Progress', 'Completed', 'On Hold') NOT NULL DEFAULT 'Pending',
start_date DATE NULL,
end_date DATE NULL,
budget DECIMAL(15, 2) NULL,
created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
deleted_at TIMESTAMP NULL,
FOREIGN KEY (client_id) REFERENCES client(id) ON DELETE RESTRICT,
INDEX idx_status (status),
INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: project_user
-- Purpose: Junction table for project-user assignments
CREATE TABLE project_user (
project_id BIGINT UNSIGNED NOT NULL,
user_id BIGINT UNSIGNED NOT NULL,
created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
PRIMARY KEY (project_id, user_id),
FOREIGN KEY (project_id) REFERENCES project(id) ON DELETE CASCADE,
FOREIGN KEY (user_id) REFERENCES user(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: communication
-- Purpose: Logs communications with clients/projects
CREATE TABLE communication (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
client_id BIGINT UNSIGNED NOT NULL,
project_id BIGINT UNSIGNED NULL,
type ENUM('Email', 'Call', 'Meeting', 'Note') NOT NULL,
notes TEXT NOT NULL,
date DATE NOT NULL,
created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
deleted_at TIMESTAMP NULL,
FOREIGN KEY (client_id) REFERENCES client(id) ON DELETE RESTRICT,
FOREIGN KEY (project_id) REFERENCES project(id) ON DELETE SET NULL,
INDEX idx_type (type),
INDEX idx_date (date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: attachment
-- Purpose: Stores file metadata for communication attachments
CREATE TABLE attachment (
id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
communication_id BIGINT UNSIGNED NOT NULL,
file_name VARCHAR(255) NOT NULL,
file_path VARCHAR(255) NOT NULL,
file_type VARCHAR(50) NOT NULL,
file_size BIGINT NOT NULL,
created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
deleted_at TIMESTAMP NULL,
FOREIGN KEY (communication_id) REFERENCES communication(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample data for testing
INSERT INTO client (name, email, company, status) VALUES
('John Doe', 'john.doe@example.com', 'ABC Corp', 'Active'),
('Jane Smith', 'jane.smith@example.com', 'XYZ Ltd', 'Prospect');

INSERT INTO user (name, email, password, role) VALUES
('Admin User', 'admin@teamsync.com', '$2y$10$hashedpassword', 'Admin'),
('Team Member', 'team@teamsync.com', '$2y$10$hashedpassword', 'Team Member');

INSERT INTO project (client_id, name, status, start_date, end_date) VALUES
(1, 'Website Redesign', 'In Progress', '2025-04-01', '2025-06-30'),
(2, 'Marketing Campaign', 'Pending', '2025-05-01', NULL);

INSERT INTO project_user (project_id, user_id) VALUES
(1, 2),
(2, 2);

INSERT INTO communication (client_id, project_id, type, notes, date) VALUES
(1, 1, 'Meeting', 'Discussed project requirements', '2025-04-15'),
(2, NULL, 'Email', 'Sent proposal', '2025-04-20');

INSERT INTO attachment (communication_id, file_name, file_path, file_type, file_size) VALUES
(1, 'requirements.pdf', '/storage/attachments/req.pdf', 'application/pdf', 102400);
