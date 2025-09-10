
CREATE DATABASE IF NOT EXISTS hotspot_system;
USE hotspot_system;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  phone VARCHAR(20),
  password VARCHAR(255),
  role ENUM('user','admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE packages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  price DECIMAL(10,2),
  speed VARCHAR(50),
  duration_days INT,
  mikrotik_profile VARCHAR(100)
);

CREATE TABLE transactions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  package_id INT,
  pesapal_txn VARCHAR(100),
  status ENUM('pending','paid','failed'),
  payment_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (package_id) REFERENCES packages(id)
);

CREATE TABLE routers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50),
  ip_address VARCHAR(50),
  username VARCHAR(50),
  password VARCHAR(50),
  port INT DEFAULT 8728
);

-- Insert default admin and user
INSERT INTO users (full_name, email, phone, password, role)
VALUES 
('Admin User', 'admin@hotspot.com', '0700000000', 'admin', 'admin'),
('Normal User', 'user@hotspot.com', '0711111111', 'user', 'user');
