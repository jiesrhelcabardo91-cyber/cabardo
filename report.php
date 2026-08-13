<?php
require_once 'config/config.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $employee_id = intval($_GET['id']);

    // Kukunin ang kumpletong impormasyon ng employee at salary nito
    $sql = "SELECT 
                e.employee_id, 
                CONCAT(e.first_name, ' ', e.last_name) AS employee_name, 
                e.email, 
                e.hire_date, 
                e.department, 
                s.basic_salary, 
                s.allowances, 
                s.deductions, 
                (s.basic_salary + s.allowances - s.deductions) AS net_salary,
                s.payment_date
            FROM employees e
            LEFT JOIN salaries s ON e.employee_id = s.employee_id
            WHERE e.employee_id = $employee_id";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        include 'views/report.html';
    } else {
        echo "Employee record not found.";
    }
} else {
    header("Location: dashboard.php");
    exit();
}

$conn->close();
?>