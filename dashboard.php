<?php
require_once 'config/config.php';

// 1. Total Employees Count
$total_employees_query = "SELECT COUNT(*) as total FROM employees";
$total_result = $conn->query($total_employees_query);
$total_employees = $total_result->fetch_assoc()['total'];

// 2. Fetch Employee & Salary Details
$sql = "SELECT e.employee_id, CONCAT(e.first_name, ' ', e.last_name) AS employee_name, 
               e.department, s.basic_salary, s.allowances, s.deductions, 
               (s.basic_salary + s.allowances - s.deductions) AS net_salary
        FROM employees e
        LEFT JOIN salaries s ON e.employee_id = s.employee_id
        ORDER BY e.employee_id ASC";

$result = $conn->query($sql);

$total_payroll = 0;
$dept_counts = [];
$employees_list = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $net = floatval($row['net_salary'] ?? 0);
        $total_payroll += $net;
        $dept = $row['department'] ?? 'Other';
        $dept_counts[$dept] = ($dept_counts[$dept] ?? 0) + 1;
        $employees_list[] = $row;
    }
}
$avg_salary = $total_employees > 0 ? ($total_payroll / $total_employees) : 0;
$total_departments = count($dept_counts);

// Reset pointer for backward compatibility
if ($result && $result->num_rows > 0) {
    $result->data_seek(0);
}

// 3. Load the Modern Interactive JavaScript Dashboard HTML View
include 'views/dashboard.html';

$conn->close();
?>