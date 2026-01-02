<?php
session_start();
// Ensure admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - Hikmah Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-green: #198754;
            --dark-navy: #1B263B;
            --sidebar-width: 250px;
        }

        body { font-family: 'Nunito', sans-serif; background-color: #f4f6f9; }

        /* --- Sidebar Reuse --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--dark-navy);
            color: white;
            padding-top: 20px;
            z-index: 1000;
        }
        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary-green);
            text-align: center;
            display: block;
            margin-bottom: 30px;
            text-decoration: none;
        }
        .sidebar a {
            padding: 15px 25px;
            text-decoration: none;
            font-size: 1rem;
            color: #b0b0b0;
            display: block;
            border-left: 4px solid transparent;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: rgba(255,255,255,0.05);
            color: white;
            border-left-color: var(--primary-green);
        }

        /* --- Main Content --- */
        .main-content { margin-left: var(--sidebar-width); padding: 30px; }

        /* --- Student Specific Styles --- */
        .avatar-md {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .filter-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .status-badge {
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 50px;
            font-weight: 600;
        }
        .status-active { background-color: #d1e7dd; color: #0f5132; }
        .status-inactive { background-color: #f8f9fa; color: #6c757d; border: 1px solid #dee2e6; }
        .status-banned { background-color: #f8d7da; color: #842029; }

        .table th {
            font-size: 0.85rem;
            text-transform: uppercase;
            color: #888;
            font-weight: 700;
            border-bottom-width: 1px;
        }
        .table td { vertical-align: middle; }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="index.php" class="sidebar-brand"><i class="fas fa-h-square me-2"></i>Hikmah Admin</a>
        <!-- <a href="admin-dashboard.php"><i class="fas fa-th-large me-2"></i> Dashboard</a> -->
        <a href="admin-courses.php"><i class="fas fa-book me-2"></i> Courses</a>
        <a href="admin-students.php" class="active"><i class="fas fa-users me-2"></i> Students</a>
        <a href="logout.php" class="mt-5 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <div class="main-content">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Student Management</h4>
                <p class="text-muted small mb-0">View and manage your registered students.</p>
            </div>
            <!-- Export removed or kept as is, user didn't explicitly ask to remove but focused on table -->
            <button class="btn btn-outline-primary fw-bold">
                <i class="fas fa-file-export me-2"></i> Export List
            </button>
        </div>

        <div class="filter-card d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <div class="d-flex gap-2 flex-grow-1">
                <div class="input-group" style="max-width: 350px;">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" id="search-input" class="form-control border-start-0" placeholder="Search by name or email...">
                </div>
                <select id="status-filter" class="form-select w-auto">
                    <option>Status: All</option>
                    <option>Active</option>
                    <option>Inactive</option>
                    <// option>Banned</option> <!-- Removed Banned as it's not easily supported by current schema logic unless we add it -->
                </select>
                <!-- Removed Sort By as it wasn't crucial and adds complexity, can re-add if needed -->
            </div>
            <div class="text-muted small">
                Showing <strong id="total-students-count">0</strong> students
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Student Name</th>
                            <th>Engagement</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="students-table-body">
                        <!-- Data loaded via AJAX -->
                    </tbody>
                </table>
            </div>
            
            <div class="card-footer bg-white py-3">
                <nav>
                    <ul class="pagination pagination-sm justify-content-end mb-0" id="pagination-container">
                        <!-- Pagination loaded via AJAX -->
                    </ul>
                </nav>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initial fetch
        document.addEventListener('DOMContentLoaded', () => fetchStudents());

        // Event Listeners for Filters
        const searchInput = document.getElementById('search-input');
        const statusFilter = document.getElementById('status-filter');

        // Debounce search
        let timeout = null;
        searchInput.addEventListener('input', () => {
            clearTimeout(timeout);
            timeout = setTimeout(() => fetchStudents(1), 300);
        });

        statusFilter.addEventListener('change', () => fetchStudents(1));

        function fetchStudents(page = 1) {
            const search = searchInput.value;
            const status = statusFilter.value.replace('Status: ', '');

            const url = `fetch_students.php?page=${page}&search=${encodeURIComponent(search)}&status=${encodeURIComponent(status)}`;

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        console.error(data.error);
                        return;
                    }
                    renderTable(data.students);
                    renderPagination(data.total_pages, data.current_page);
                    document.getElementById('total-students-count').textContent = data.total_students;
                })
                .catch(error => console.error('Error:', error));
        }

        function renderTable(students) {
            const tbody = document.getElementById('students-table-body');
            tbody.innerHTML = '';

            if (students.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">No students found.</td></tr>';
                return;
            }

            students.forEach(student => {
                let badgeClass = 'status-inactive';
                if (student.status === 'Active') badgeClass = 'status-active';
                // else if (student.status === 'Banned') badgeClass = 'status-banned';

                const row = `
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <img src="${student.avatar}" class="avatar-md me-3 shadow-sm" alt="Avatar">
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark">${student.name}</h6>
                                    <small class="text-muted" style="font-size: 0.8rem;">${student.email}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-10 text-success rounded px-2 py-1 small fw-bold">
                                    ${student.courses_count} Courses
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge ${badgeClass}">${student.status}</span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="admin-student-detail.php?id=${student.id}" class="btn btn-sm btn-light border text-primary" title="View Profile">
                                <i class="fas fa-eye me-1"></i> View
                            </a>
                        </td>
                    </tr>
                `;
                tbody.insertAdjacentHTML('beforeend', row);
            });
        }

        function renderPagination(totalPages, currentPage) {
            const container = document.getElementById('pagination-container');
            container.innerHTML = '';
            
            if (totalPages <= 1) return;

            // Previous
            const prevDisabled = currentPage === 1 ? 'disabled' : '';
            container.insertAdjacentHTML('beforeend', `
                <li class="page-item ${prevDisabled}">
                    <a class="page-link" href="#" onclick="fetchStudents(${currentPage - 1}); return false;">Prev</a>
                </li>
            `);

            // Pages
            for (let i = 1; i <= totalPages; i++) {
                const active = i === currentPage ? 'active' : '';
                const activeClass = i === currentPage ? 'bg-success border-success' : 'text-success';
                
                container.insertAdjacentHTML('beforeend', `
                    <li class="page-item ${active}">
                        <a class="page-link ${activeClass}" href="#" onclick="fetchStudents(${i}); return false;">${i}</a>
                    </li>
                `);
            }

            // Next
            const nextDisabled = currentPage === totalPages ? 'disabled' : '';
            container.insertAdjacentHTML('beforeend', `
                <li class="page-item ${nextDisabled}">
                    <a class="page-link text-success" href="#" onclick="fetchStudents(${currentPage + 1}); return false;">Next</a>
                </li>
            `);
        }
    </script>
</body>
</html>