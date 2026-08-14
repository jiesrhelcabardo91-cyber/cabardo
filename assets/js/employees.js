// ============================================================
// Employee JS CRUD - Client-Side JavaScript Logic
// Connects to individual Step 2 API endpoints in api/
// ============================================================

let employeeModalInstance = null;

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap Modal instance
    const modalEl = document.getElementById('employeeModal');
    if (modalEl) {
        employeeModalInstance = new bootstrap.Modal(modalEl);
    }

    // Load initial employee records via JavaScript
    fetchEmployees();
});

// 1. READ ALL: Fetch Employees List from api/get_employees.php
function fetchEmployees() {
    const tableBody = document.getElementById('employeesTableBody');
    const badge = document.getElementById('employeeCountBadge');

    fetch('api/get_employees.php')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success' && data.data.length > 0) {
                renderEmployeeTable(data.data);
                if (badge) badge.textContent = `Showing ${data.data.length} Records`;
            } else {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5 fs-5">
                            📭 No employee records found. Click "+ Add New Employee" to get started!
                        </td>
                    </tr>`;
                if (badge) badge.textContent = '0 Records';
            }
        })
        .catch(error => {
            console.error('Error fetching employees:', error);
            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-danger py-4 fs-6">
                        ⚠️ Unable to load employee data from API.
                    </td>
                </tr>`;
        });
}

// 2. Render Employee Table Rows Dynamically
function renderEmployeeTable(employees) {
    const tableBody = document.getElementById('employeesTableBody');
    let html = '';

    employees.forEach(emp => {
        const fullName = `${emp.first_name} ${emp.last_name}`;
        html += `
            <tr>
                <td class="py-3 px-3"><span class="fw-bold text-secondary">#${emp.employee_id}</span></td>
                <td class="py-3 px-3 fw-bold text-dark fs-6">${escapeHtml(fullName)}</td>
                <td class="py-3 px-3 text-muted">${escapeHtml(emp.email)}</td>
                <td class="py-3 px-3">${escapeHtml(emp.hire_date || 'N/A')}</td>
                <td class="py-3 px-3">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-6 px-3 py-2">
                        ${escapeHtml(emp.department)}
                    </span>
                </td>
                <td class="py-3 px-3 text-center">
                    <div class="d-inline-flex gap-1">
                        <button type="button" class="btn btn-sm btn-warning px-3 py-2 fw-semibold" onclick="openEditEmployeeModal(${emp.employee_id})">
                            ✏️ Edit
                        </button>
                        <button type="button" class="btn btn-sm btn-danger px-3 py-2 fw-semibold" onclick="deleteEmployee(${emp.employee_id}, '${escapeJs(fullName)}')">
                            🗑️ Delete
                        </button>
                    </div>
                </td>
            </tr>`;
    });

    tableBody.innerHTML = html;
}

// 3. Open Modal for Adding an Employee
function openAddEmployeeModal() {
    document.getElementById('employeeForm').reset();
    document.getElementById('employeeId').value = '';
    document.getElementById('employeeModalLabel').textContent = '➕ Add New Employee';
    document.getElementById('saveEmployeeBtn').textContent = '💾 Save Employee';

    if (employeeModalInstance) {
        employeeModalInstance.show();
    }
}

// 4. READ SINGLE & EDIT: Open Modal for Editing (Fetches via api/get_employee.php?id=X)
function openEditEmployeeModal(id) {
    fetch(`api/get_employee.php?id=${id}`)
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                const emp = data.data;
                document.getElementById('employeeId').value = emp.employee_id;
                document.getElementById('firstName').value = emp.first_name;
                document.getElementById('lastName').value = emp.last_name;
                document.getElementById('employeeEmail').value = emp.email;
                document.getElementById('hireDate').value = emp.hire_date;
                document.getElementById('employeeDepartment').value = emp.department;

                document.getElementById('employeeModalLabel').textContent = '✏️ Edit Employee Record';
                document.getElementById('saveEmployeeBtn').textContent = '💾 Update Employee';

                if (employeeModalInstance) {
                    employeeModalInstance.show();
                }
            } else {
                showAlert(data.message || 'Unable to fetch employee details.', 'danger');
            }
        })
        .catch(err => {
            console.error(err);
            showAlert('Error fetching employee details.', 'danger');
        });
}

// 5. CREATE & UPDATE: Save or Update Employee (api/add_employee.php or api/update_employee.php)
function saveEmployeeData() {
    const id = document.getElementById('employeeId').value;
    const firstName = document.getElementById('firstName').value.trim();
    const lastName = document.getElementById('lastName').value.trim();
    const email = document.getElementById('employeeEmail').value.trim();
    const hireDate = document.getElementById('hireDate').value.trim();
    const department = document.getElementById('employeeDepartment').value.trim();

    // Client-Side Validation
    if (!firstName || !lastName || !email || !hireDate || !department) {
        showAlert('Please fill in all required fields.', 'danger');
        return;
    }

    const payload = {
        employee_id: id,
        first_name: firstName,
        last_name: lastName,
        email: email,
        hire_date: hireDate,
        department: department
    };

    // Determine target Step 2 API endpoint based on action
    const targetEndpoint = id ? 'api/update_employee.php' : 'api/add_employee.php';

    fetch(targetEndpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            showAlert(data.message, 'success');
            if (employeeModalInstance) employeeModalInstance.hide();
            fetchEmployees(); // Refresh table dynamically
        } else {
            showAlert(data.message || 'Failed to save employee.', 'danger');
        }
    })
    .catch(err => {
        console.error(err);
        showAlert('An error occurred while connecting to the server.', 'danger');
    });
}

// 6. DELETE: Delete Employee via api/delete_employee.php
function deleteEmployee(id, name) {
    if (!confirm(`Are you sure you want to delete employee ${name}?`)) return;

    fetch('api/delete_employee.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ employee_id: id })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            showAlert(data.message, 'success');
            fetchEmployees(); // Refresh table dynamically
        } else {
            showAlert(data.message || 'Failed to delete employee.', 'danger');
        }
    });
}

// Helper Functions
function showAlert(message, type) {
    const alertContainer = document.getElementById('alertContainer');
    if (!alertContainer) return;

    alertContainer.innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show shadow-sm rounded-3 mb-4" role="alert">
            <strong>${type === 'success' ? '✅ Success:' : '⚠️ Alert:'}</strong> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>`;
}

function escapeHtml(str) {
    if (!str) return '';
    return str.replace(/[&<>"']/g, function(m) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
    });
}

function escapeJs(str) {
    if (!str) return '';
    return str.replace(/'/g, "\\'");
}
