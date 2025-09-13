-- Fiverr Clone Database Schema
CREATE DATABASE IF NOT EXISTS fiverr_clone;
USE fiverr_clone;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('client', 'freelancer') NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Proposals table (freelancer services)
CREATE TABLE proposals (
    id INT PRIMARY KEY AUTO_INCREMENT,
    freelancer_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    delivery_time INT NOT NULL COMMENT 'Days',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (freelancer_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Offers table (client submissions to proposals)
CREATE TABLE offers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    client_id INT NOT NULL,
    proposal_id INT NOT NULL,
    message TEXT,
    budget DECIMAL(10,2),
    delivery_time INT COMMENT 'Days',
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (proposal_id) REFERENCES proposals(id) ON DELETE CASCADE,
    UNIQUE KEY unique_client_proposal (client_id, proposal_id)
);

-- Insert sample data
INSERT INTO users (username, email, password, role, first_name, last_name) VALUES
('john_client', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'John', 'Doe'),
('jane_freelancer', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'freelancer', 'Jane', 'Smith'),
('bob_client', 'bob@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'Bob', 'Johnson');

INSERT INTO proposals (freelancer_id, title, description, price, delivery_time) VALUES
(2, 'Professional Logo Design', 'I will create a stunning logo for your business with unlimited revisions', 50.00, 3),
(2, 'Website Development', 'Full-stack website development with modern design and responsive layout', 200.00, 7),
(2, 'Content Writing', 'High-quality blog posts and articles for your website', 25.00, 2);

-- Insert a sample offer (so we can test the duplicate prevention)
INSERT INTO offers (client_id, proposal_id, message, budget, delivery_time) VALUES
(1, 1, 'I need a logo for my startup company', 50.00, 3);
