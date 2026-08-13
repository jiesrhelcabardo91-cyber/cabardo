<?php
require_once 'config/config.php';

// KAPAG CLINICK ANG '+ SALARY' BUTTON (GET Request sa URL)
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $employee_id = intval($_GET['id']);

    // Kukunin ang pangalan ng employee mula sa database
    $sql = "SELECT employee_id, first_name, last_name FROM employees WHERE employee_id = $employee_id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $employee = $result->fetch_assoc();
        // I-load ang HTML form
        include 'views/add_salary.html';
    } else {
        echo "Employee not found.";
    }
} 
// KAPAG IN-SUBMIT ANG SALARY FORM (POST Request)
else if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employee_id  = intval($_POST['employee_id']);
    $basic_salary = floatval($_POST['basic_salary']);
    $allowances   = floatval($_POST['allowances']);
    $deductions   = floatval($_POST['deductions']);
    $payment_date = $conn->real_escape_string($_POST['payment_date']);

    // I-save o i-update ang sweldo sa salaries table
    $sql = "INSERT INTO salaries (employee_id, basic_salary, allowances, deductions, payment_date) 
            VALUES ($employee_id, $basic_salary, $allowances, $deductions, '$payment_date')
            ON DUPLICATE KEY UPDATE 
                basic_salary = $basic_salary, 
                allowances = $allowances, 
                deductions = $deductions, 
                payment_date = '$payment_date'";

    if ($conn->query($sql) === TRUE) {
        // Kapag na-save na, ibalik sa dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error saving salary: " . $conn->error;
    }
} else {
    header("Location: dashboard.php");
    exit();
}

$conn->close();
?>