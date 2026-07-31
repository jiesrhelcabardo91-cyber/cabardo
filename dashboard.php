<?php
require_once 'config/config.php';

// 1. Kukunin ang kabuuang bilang ng mga empleyado
$total_employees_query = "SELECT COUNT(*) as total FROM employees";
$total_result = $conn->query($total_employees_query);
$total_employees = $total_result->fetch_assoc()['total'];

// 2. Kukunin ang listahan ng mga empleyado at sweldo
$sql = "SELECT e.employee_id, CONCAT(e.first_name, ' ', e.last_name) AS employee_name, 
               e.department, s.basic_salary, s.allowances, s.deductions, 
               (s.basic_salary + s.allowances - s.deductions) AS net_salary
        FROM employees e
        LEFT JOIN salaries s ON e.employee_id = s.employee_id
        ORDER BY e.employee_id ASC";

$result = $conn->query($sql);

// 3. I-load ang hiwalay na HTML UI file
include 'views/dashboard.html';

$conn->close();
?>