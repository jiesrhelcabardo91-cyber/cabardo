-- ============================================================
-- Company DB — Database Schema & Initial Seed Data
-- For cabardo-update-Aug-6-2026 Project
-- ============================================================

CREATE DATABASE IF NOT EXISTS company_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE company_db;

-- 1. Create Employees Table
CREATE TABLE IF NOT EXISTS employees (
    employee_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name  VARCHAR(50)  NOT NULL,
    last_name   VARCHAR(50)  NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    hire_date   DATE         NOT NULL,
    department  VARCHAR(50)  NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Create Salaries Table
CREATE TABLE IF NOT EXISTS salaries (
    salary_id    INT AUTO_INCREMENT PRIMARY KEY,
    employee_id  INT            NOT NULL UNIQUE,
    basic_salary DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
    allowances   DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
    deductions   DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
    payment_date DATE           NOT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_salaries_employee 
        FOREIGN KEY (employee_id) REFERENCES employees(employee_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample Data (Optional)
INSERT INTO employees (first_name, last_name, email, hire_date, department) VALUES
('Juan', 'Dela Cruz', 'juan@example.com', '2026-01-15', 'IT Department'),
('Maria', 'Santos', 'maria@example.com', '2026-02-01', 'Human Resources')
ON DUPLICATE KEY UPDATE employee_id=employee_id;

INSERT INTO salaries (employee_id, basic_salary, allowances, deductions, payment_date) VALUES
(1, 25000.00, 3000.00, 1500.00, '2026-08-01'),
(2, 22000.00, 2500.00, 1200.00, '2026-08-01')
ON DUPLICATE KEY UPDATE employee_id=employee_id;
