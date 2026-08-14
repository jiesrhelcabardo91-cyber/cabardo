<?php
header('Content-Type: application/json');
require_once '../config/config.php';

// Delete employee record
$input = json_decode(file_get_contents('php://input'), true);
$id = intval($input['employee_id'] ?? $_POST['employee_id'] ?? $_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid employee ID.']);
    exit;
}

$sql = "DELETE FROM employees WHERE employee_id=$id";

if ($conn->query($sql)) {
    echo json_encode(['status' => 'success', 'message' => 'Employee deleted successfully!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error deleting employee: ' . $conn->error]);
}

$conn->close();
?>
