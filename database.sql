-- FAQ Content Management System Database Schema
-- Create database and tables for FAQ CMS

CREATE DATABASE IF NOT EXISTS faq_cms;
USE faq_cms;

-- Admin users table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- FAQ entries table
CREATE TABLE IF NOT EXISTS faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    category VARCHAR(100) DEFAULT 'General',
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES admin_users(id) ON DELETE SET NULL
);

-- Insert default admin user (username: admin, password: admin123)
-- Password hash for 'admin123' using PHP's password_hash()
INSERT INTO admin_users (username, password, email) VALUES 
('admin', '$2y$10$cYZbP190XSj4wOFQtN8RpOX6Y22zRff8k4/ui3NRV0lbBTwr9Evzy', 'admin@example.com');

-- Insert sample FAQ entries
INSERT INTO faqs (question, answer, category, display_order, created_by) VALUES 
('What is this FAQ system?', 'This is a simple FAQ Content Management System built with PHP and MySQL. It allows administrators to manage frequently asked questions and provides a public interface for visitors to browse them.', 'General', 1, 1),
('How do I add a new FAQ?', 'Log in to the admin panel using your credentials, then click on "Add New FAQ" button. Fill in the question and answer fields, select a category, and click save.', 'Administration', 2, 1),
('Can I edit existing FAQs?', 'Yes, administrators can edit any existing FAQ by clicking the "Edit" button next to the FAQ entry in the admin panel.', 'Administration', 3, 1),
('Is this system mobile-friendly?', 'Yes, the FAQ system is built with responsive design principles and works well on both desktop and mobile devices.', 'Technical', 4, 1),
('How do I change my admin password?', 'Currently, password changes need to be done directly in the database. Future versions will include a password change feature in the admin panel.', 'Administration', 5, 1);

-- Create indexes for better performance
CREATE INDEX idx_faqs_category ON faqs(category);
CREATE INDEX idx_faqs_active ON faqs(is_active);
CREATE INDEX idx_faqs_order ON faqs(display_order);

