<?php
header('Content-Type: application/json');
require_once '../config/config.php';

// Update an existing employee record
$input = json_decode(file_get_contents('php://input'), true);

$id         = intval($input['employee_id'] ?? $_POST['employee_id'] ?? 0);
$firstName  = $conn->real_escape_string($input['first_name'] ?? $_POST['first_name'] ?? '');
$lastName   = $conn->real_escape_string($input['last_name'] ?? $_POST['last_name'] ?? '');
$email      = $conn->real_escape_string($input['email'] ?? $_POST['email'] ?? '');
$hireDate   = $conn->real_escape_string($input['hire_date'] ?? $_POST['hire_date'] ?? '');
$department = $conn->real_escape_string($input['department'] ?? $_POST['department'] ?? '');

if ($id <= 0 || !$firstName || !$lastName || !$email || !$hireDate || !$department) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid employee data for update.']);
    exit;
}

$sql = "UPDATE employees 
        SET first_name='$firstName', last_name='$lastName', email='$email', hire_date='$hireDate', department='$department' 
        WHERE employee_id=$id";

if ($conn->query($sql)) {
    echo json_encode(['status' => 'success', 'message' => 'Employee updated successfully!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error updating employee: ' . $conn->error]);
}

$conn->close();
?>
