CREATE DATABASE clinic;
USE clinic;

CREATE TABLE appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  patient_name VARCHAR(100),
  patient_email VARCHAR(100),
  date DATE,
  slot VARCHAR(20),
  status ENUM('available','booked') DEFAULT 'booked',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','user') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email, password, role)
VALUES (
  'Admin',
  'admin@test.com',
  '$2y$10$/UJunJxHmbo1XgVDFOBRXu3wJ6lgM0/syDr1e4sxYY2G5GWMVi70a', // hashed password for '123456'
  'admin'
);