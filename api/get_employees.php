<?php
header('Content-Type: application/json');
require_once '../config/config.php';

// Fetch all employee records
$sql = "SELECT * FROM employees ORDER BY employee_id DESC";
$result = $conn->query($sql);

$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
}

echo json_encode(['status' => 'success', 'data' => $data]);
$conn->close();
?>
