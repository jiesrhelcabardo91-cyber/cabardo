<?php
require_once 'config/config.php';
// Note: No direct SQL queries placed in this file per Step 1 instructions!
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee JS CRUD - Payroll Portal</title>
    <!-- Bootstrap 5 loaded via custom style.css -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

<!-- Navigation Menu -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container-xl">
        <a class="navbar-brand fw-bold fs-4 text-primary" href="dashboard.php">💼 Employee JS Portal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto fs-6">
                <li class="nav-item">
                    <a class="nav-link px-3" href="dashboard.php">📊 Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3" href="index.php">➕ Add Employee</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 text-warning" href="task5.php">🎓 Student Preview</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active fw-bold text-info border-bottom border-info border-2 px-3" href="employees-js.php">⚡ Employee JS CRUD</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-xl py-3">

    <!-- Header Action Banner -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 bg-white p-4 rounded-4 shadow-sm">
        <div>
            <h1 class="h2 text-primary mb-1 fw-bold">⚡ Employee Management (JS CRUD)</h1>
            <p class="text-muted mb-0 fs-6">Manage employee records asynchronously via Client-Side JavaScript & Bootstrap Modals without page reloads.</p>
        </div>
        <div>
            <!-- Add Employee Button (Triggers Bootstrap Modal) -->
            <button type="button" class="btn btn-primary btn-lg shadow-sm fw-bold px-4 py-2" onclick="openAddEmployeeModal()">
                ➕ Add New Employee
            </button>
        </div>
    </div>

    <!-- Alert Banner Container for Dynamic JS Notifications -->
    <div id="alertContainer"></div>

    <!-- Records Table Container -->
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4 bg-white">
        <div class="card-header bg-dark text-white py-3 px-4 d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0 fs-5 fw-bold">📋 Employee Directory</h3>
            <span id="employeeCountBadge" class="badge bg-info text-dark fs-6 px-3 py-2">Loading records...</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0 fs-6" id="employeesTable">
                    <thead class="table-dark fs-6">
                        <tr>
                            <th class="py-3 px-3">ID</th>
                            <th class="py-3 px-3">Employee Name</th>
                            <th class="py-3 px-3">Email Address</th>
                            <th class="py-3 px-3">Hire Date</th>
                            <th class="py-3 px-3">Department</th>
                            <th class="py-3 px-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="employeesTableBody">
                        <!-- JavaScript will dynamically render employee rows here via fetch / AJAX -->
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted fs-5">
                                🔄 Fetching employee records via JavaScript...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Bootstrap Modal for Add / Edit Employee Form -->
<div class="modal fade" id="employeeModal" tabindex="-1" aria-labelledby="employeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            
            <div class="modal-header bg-primary text-white py-3 px-4">
                <h5 class="modal-title fw-bold fs-4" id="employeeModalLabel">➕ Add New Employee</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 p-md-5">
                <form id="employeeForm" onsubmit="event.preventDefault();">
                    
                    <!-- Hidden field to store Employee ID for Edit Mode -->
                    <input type="hidden" id="employeeId" value="">

                    <!-- First Name Field -->
                    <div class="mb-4">
                        <label for="firstName" class="form-label fw-bold fs-6">First Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg" id="firstName" placeholder="e.g. Juan" required>
                    </div>

                    <!-- Last Name Field -->
                    <div class="mb-4">
                        <label for="lastName" class="form-label fw-bold fs-6">Last Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg" id="lastName" placeholder="e.g. Dela Cruz" required>
                    </div>

                    <!-- Email Address Field -->
                    <div class="mb-4">
                        <label for="employeeEmail" class="form-label fw-bold fs-6">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control form-control-lg" id="employeeEmail" placeholder="juan@example.com" required>
                    </div>

                    <!-- Hire Date Field -->
                    <div class="mb-4">
                        <label for="hireDate" class="form-label fw-bold fs-6">Hire Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control form-control-lg" id="hireDate" required>
                    </div>

                    <!-- Department Field -->
                    <div class="mb-4">
                        <label for="employeeDepartment" class="form-label fw-bold fs-6">Department <span class="text-danger">*</span></label>
                        <select class="form-select form-select-lg" id="employeeDepartment" required>
                            <option value="">-- Select Department --</option>
                            <option value="Engineering">Engineering</option>
                            <option value="IT Department">IT Department</option>
                            <option value="Marketing">Marketing</option>
                            <option value="HR">HR</option>
                            <option value="Finance">Finance</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-secondary btn-lg px-4 py-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" onclick="saveEmployeeData()" class="btn btn-primary btn-lg px-4 py-2 fw-bold" id="saveEmployeeBtn">
                            💾 Save Employee
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</div>

<!-- Local Bootstrap 5 JS Bundle -->
<script src="assets/js/bootstrap.bundle.min.js"></script>

<!-- External JavaScript File Link for Employee Client-Side CRUD Logic -->
<script src="assets/js/employees.js"></script>

</body>
</html>
