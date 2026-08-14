<?php
header('Content-Type: application/json');
require_once '../config/config.php';

// Fetch a single employee record by ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Employee ID']);
    exit;
}

$sql = "SELECT * FROM employees WHERE employee_id = $id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo json_encode(['status' => 'success', 'data' => $result->fetch_assoc()]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Employee not found']);
}

$conn->close();
?>
