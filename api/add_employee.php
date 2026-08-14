<?php
header('Content-Type: application/json');
require_once '../config/config.php';

// Add new employee record
$input = json_decode(file_get_contents('php://input'), true);

$firstName  = $conn->real_escape_string($input['first_name'] ?? $_POST['first_name'] ?? '');
$lastName   = $conn->real_escape_string($input['last_name'] ?? $_POST['last_name'] ?? '');
$email      = $conn->real_escape_string($input['email'] ?? $_POST['email'] ?? '');
$hireDate   = $conn->real_escape_string($input['hire_date'] ?? $_POST['hire_date'] ?? '');
$department = $conn->real_escape_string($input['department'] ?? $_POST['department'] ?? '');

if (!$firstName || !$lastName || !$email || !$hireDate || !$department) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
    exit;
}

$sql = "INSERT INTO employees (first_name, last_name, email, hire_date, department) 
        VALUES ('$firstName', '$lastName', '$email', '$hireDate', '$department')";

if ($conn->query($sql)) {
    echo json_encode(['status' => 'success', 'message' => 'Employee added successfully!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error adding employee: ' . $conn->error]);
}

$conn->close();
?>
