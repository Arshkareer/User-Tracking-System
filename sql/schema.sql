CREATE DATABASE IF NOT EXISTS user_tracking;
USE user_tracking;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Roles Table
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL
);

-- User-Roles Many-to-Many
CREATE TABLE user_roles (
    user_id INT,
    role_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- Login & Logout Logs
CREATE TABLE login_logout_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    login_time DATETIME,
    logout_time DATETIME,
    duration_minutes INT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Activity Log
CREATE TABLE activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action_type VARCHAR(50),
    button_id VARCHAR(100),
    click_type VARCHAR(20),
    timestamp DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
CREATE TABLE user_activity (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    activity_type VARCHAR(50) NOT NULL,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Theme Toggle Log
CREATE TABLE theme_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    theme_mode VARCHAR(20),
    timestamp DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert Default Admin
INSERT INTO users (username, password) VALUES
('admin', '$2y$10$wVj4zUxsH2.7/9Qs/NZkU.9mjLe2qoxu6GKb38BG0AXmKZ9B4URDe'); 
-- password: admin123 (hashed)

-- Add roles
INSERT INTO roles (role_name) VALUES ('X'), ('Y'), ('Z'), ('Admin');

-- Assign admin role
INSERT INTO user_roles (user_id, role_id) VALUES (1, 4); -- admin has Admin role
