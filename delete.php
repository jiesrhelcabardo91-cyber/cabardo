<?php
require_once 'config/config.php';

// Suriin kung may 'id' na pinasa sa URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $employee_id = intval($_GET['id']);

    // Burahin ang employee (Dahil naka ON DELETE CASCADE ang Foreign Key natin, madadamay na ring mabura ang salary nito)
    $sql = "DELETE FROM employees WHERE employee_id = $employee_id";

    if ($conn->query($sql) === TRUE) {
        // Kapag nabura na, ibalik sa dashboard
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    header("Location: dashboard.php");
    exit();
}

$conn->close();
?>