<?php
header('Content-Type: application/json');
require_once '../config/config.php';

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true);

if (!$action && isset($input['action'])) {
    $action = $input['action'];
}

switch ($action) {
    case 'read':
        $sql = "SELECT * FROM employees ORDER BY employee_id DESC";
        $result = $conn->query($sql);
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        echo json_encode(['status' => 'success', 'data' => $data]);
        break;

    case 'create':
        $firstName = $conn->real_escape_string($input['first_name'] ?? '');
        $lastName = $conn->real_escape_string($input['last_name'] ?? '');
        $email = $conn->real_escape_string($input['email'] ?? '');
        $hireDate = $conn->real_escape_string($input['hire_date'] ?? '');
        $department = $conn->real_escape_string($input['department'] ?? '');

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
        break;

    case 'update':
        $id = intval($input['employee_id'] ?? 0);
        $firstName = $conn->real_escape_string($input['first_name'] ?? '');
        $lastName = $conn->real_escape_string($input['last_name'] ?? '');
        $email = $conn->real_escape_string($input['email'] ?? '');
        $hireDate = $conn->real_escape_string($input['hire_date'] ?? '');
        $department = $conn->real_escape_string($input['department'] ?? '');

        if ($id <= 0 || !$firstName || !$lastName || !$email || !$hireDate || !$department) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid employee data.']);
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
        break;

    case 'delete':
        $id = intval($input['employee_id'] ?? 0);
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
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Invalid API action.']);
        break;
}

$conn->close();
?>
