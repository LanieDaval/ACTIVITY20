-- Database schema for Software Management System

-- Create database
CREATE DATABASE IF NOT EXISTS software;
USE software;

-- User table
CREATE TABLE IF NOT EXISTS user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Software table
CREATE TABLE IF NOT EXISTS software (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  version VARCHAR(20),
  category VARCHAR(50),
  price DECIMAL(10, 2),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO software (name, description, version, category, price) VALUES
('Visual Studio Code', 'A free source-code editor made by Microsoft', '1.85.0', 'Development Tools', 0.00),
('Node.js', 'JavaScript runtime built on Chrome\'s V8 JavaScript engine', '20.10.0', 'Runtime Environment', 0.00),
('MySQL Workbench', 'Visual database design tool', '8.0.34', 'Database Tools', 0.00),
('Postman', 'API development and testing tool', '10.20.0', 'API Tools', 0.00),
('Git', 'Distributed version control system', '2.42.0', 'Version Control', 0.00);
