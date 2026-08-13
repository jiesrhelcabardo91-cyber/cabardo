<?php
require_once 'config/config.php';

// Kapag nag-submit ng form (POST Request)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name  = $conn->real_escape_string($_POST['last_name']);
    $email      = $conn->real_escape_string($_POST['email']);
    $hire_date  = $conn->real_escape_string($_POST['hire_date']);
    $department = $conn->real_escape_string($_POST['department']);

    $sql = "INSERT INTO employees (first_name, last_name, email, hire_date, department) 
            VALUES ('$first_name', '$last_name', '$email', '$hire_date', '$department')";

    if ($conn->query($sql) === TRUE) {
        // Kapag matagumpay, lilipat sa Dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    // Kapag binitbit lang ang index.php sa browser, ipakita ang HTML Form
    include 'views/form.html';
}
?>