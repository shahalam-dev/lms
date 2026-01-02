<?php
session_start();
require_once 'db.php';

// Ensure admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT c.*, u.first_name, u.last_name 
        FROM courses c 
        LEFT JOIN users u ON c.instructor_id = u.id 
        ORDER BY c.created_at DESC
    ");
    $stmt->execute();
    $raw_courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $courses = [];
    foreach ($raw_courses as $row) {
        $courses[] = [
            "id" => $row['id'],
            "title" => $row['title'],
            "category" => $row['category'] ?? 'General',
            "image" => $row['thumbnail_url'] ?? 'https://via.placeholder.com/100x100?text=No+Image',
            "sales" => 0, // Mocked for now
            "status" => ucfirst($row['status']),
            "instructor" => $row['first_name'] . ' ' . $row['last_name']
        ];
    }

} catch (PDOException $e) {
    die("Error fetching courses: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses - Hikmah Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-green: #198754;
            --dark-navy: #1B263B;
            --sidebar-width: 250px;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f4f6f9;
        }

        /* --- Reuse Sidebar Styles --- */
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
            border-left-color: var(--primary-green);
        }

        /* --- Main Content --- */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
        }

        /* --- Course Table Specifics --- */
        .course-thumb {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 10px;
        }
        .table th {
            font-size: 0.85rem;
            text-transform: uppercase;
            color: #6c757d;
            font-weight: 700;
            background-color: #f8f9fa;
        }
        .table td {
            vertical-align: middle;
            font-size: 0.95rem;
        }
        
        /* Status Badges */
        .badge-active { background-color: #d1e7dd; color: #0f5132; }
        .badge-draft { background-color: #e2e3e5; color: #41464b; }
        .badge-private { background-color: #fff3cd; color: #664d03; }

        /* Action Buttons */
        .btn-icon {
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            transition: 0.2s;
        }
        .btn-icon:hover { background-color: #eee; }

        /* Search & Filter Bar */
        .filter-bar {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        @media (max-width: 768px) {
            .sidebar { margin-left: -250px; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="index.php" class="sidebar-brand"><i class="fas fa-h-square me-2"></i>Hikmah Admin</a>
        <!-- <a href="admin-dashboard.php"><i class="fas fa-th-large me-2"></i> Dashboard</a> -->
        <a href="admin-courses.php" class="active"><i class="fas fa-book me-2"></i> Courses</a>
        <a href="admin-students.php"><i class="fas fa-users me-2"></i> Students</a>
        <a href="logout.php" class="mt-5 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <div class="main-content">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Course Management</h4>
                <p class="text-muted small mb-0">Manage your catalog, and content.</p>
            </div>
            <a href="admin-course-add.php" class="btn btn-success fw-bold">
                <i class="fas fa-plus me-2"></i> Add New Course
            </a>
        </div>

        <div class="filter-bar d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <div class="d-flex gap-3 flex-grow-1">
                <div class="input-group" style="max-width: 300px;">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" id="search-input" class="form-control border-start-0" placeholder="Search courses...">
                </div>
                <select id="category-filter" class="form-select w-auto">
                    <option>All Categories</option>
                    <option>Languages</option>
                    <option>History</option>
                    <option>Quran</option>
                </select>
                <select id="status-filter" class="form-select w-auto">
                    <option>All Status</option>
                    <option>Active</option>
                    <option>Draft</option>
                    <option>Private</option>
                </select>
            </div>
            <div class="text-muted small">
                Showing <strong id="total-courses-count">0</strong> courses
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Course Info</th>
                            <th>Instructor</th>
                            <th>Enrolled</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="courses-table-body">
                        <!-- Data loaded via AJAX -->
                    </tbody>
                </table>
            </div>
            
            <div class="card-footer bg-white py-3">
                <nav>
                    <ul class="pagination justify-content-end mb-0" id="pagination-container">
                        <!-- Pagination loaded via AJAX -->
                    </ul>
                </nav>
            </div>
        </div>

    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger">Delete Course?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="mb-0 text-muted">Are you sure you want to delete this course?<br>This action cannot be undone.</p>
                </div>
                <div class="modal-footer border-0 justify-content-center pt-0">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger px-4" id="confirm-delete-btn">Yes, Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let courseToDeleteId = null;
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

        // Initial fetch
        document.addEventListener('DOMContentLoaded', () => fetchCourses());

        // Event Listeners for Filters
        const searchInput = document.getElementById('search-input');
        const categoryFilter = document.getElementById('category-filter');
        const statusFilter = document.getElementById('status-filter');

        // Debounce search
        let timeout = null;
        searchInput.addEventListener('input', () => {
            clearTimeout(timeout);
            timeout = setTimeout(() => fetchCourses(1), 300);
        });

        categoryFilter.addEventListener('change', () => fetchCourses(1));
        statusFilter.addEventListener('change', () => fetchCourses(1));

        function fetchCourses(page = 1) {
            const search = searchInput.value;
            const category = categoryFilter.value;
            const status = statusFilter.value;

            const url = `fetch_courses.php?page=${page}&search=${encodeURIComponent(search)}&category=${encodeURIComponent(category)}&status=${encodeURIComponent(status)}`;

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }
                    renderTable(data.courses);
                    renderPagination(data.total_pages, data.current_page);
                    document.getElementById('total-courses-count').textContent = data.total_courses;
                })
                .catch(error => console.error('Error:', error));
        }

        function renderTable(courses) {
            const tbody = document.getElementById('courses-table-body');
            tbody.innerHTML = '';

            if (courses.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">No courses found.</td></tr>';
                return;
            }

            courses.forEach(course => {
                let badgeClass = 'badge-draft';
                if (course.status === 'Active') badgeClass = 'badge-active';
                else if (course.status === 'Private') badgeClass = 'badge-private';

                const row = `
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <img src="${course.image}" class="course-thumb shadow-sm" alt="img">
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark">${course.title}</h6>
                                    <small class="text-muted">${course.category}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold me-2" style="width:30px; height:30px; font-size: 0.8rem;">
                                    ${course.instructor.charAt(0)}
                                </div>
                                <span class="small">${course.instructor}</span>
                            </div>
                        </td>
                        <td>
                            <span class="fw-bold text-dark">${course.sales}</span>
                            <span class="text-muted small">students</span>
                        </td>
                        <td>
                            <span class="badge ${badgeClass} rounded-pill px-3">${course.status}</span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="admin-course-edit.php?id=${course.id}" class="btn btn-icon text-primary" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <a href="admin-course-view.php?id=${course.id}" class="btn btn-icon text-dark" title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn btn-icon text-danger" title="Delete" onclick="openDeleteModal(${course.id})">
                                <i class="fas fa-trash-alt"></i>
                            </button>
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
                    <a class="page-link" href="#" onclick="fetchCourses(${currentPage - 1}); return false;">Previous</a>
                </li>
            `);

            // Pages
            for (let i = 1; i <= totalPages; i++) {
                const active = i === currentPage ? 'active' : '';
                const activeClass = i === currentPage ? 'bg-success border-success' : 'text-success';
                
                container.insertAdjacentHTML('beforeend', `
                    <li class="page-item ${active}">
                        <a class="page-link ${activeClass}" href="#" onclick="fetchCourses(${i}); return false;">${i}</a>
                    </li>
                `);
            }

            // Next
            const nextDisabled = currentPage === totalPages ? 'disabled' : '';
            container.insertAdjacentHTML('beforeend', `
                <li class="page-item ${nextDisabled}">
                    <a class="page-link text-success" href="#" onclick="fetchCourses(${currentPage + 1}); return false;">Next</a>
                </li>
            `);
        }

        function openDeleteModal(id) {
            courseToDeleteId = id;
            deleteModal.show();
        }

        document.getElementById('confirm-delete-btn').addEventListener('click', function() {
            if (!courseToDeleteId) return;

            fetch('delete_course.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: courseToDeleteId })
            })
            .then(response => response.json())
            .then(data => {
                deleteModal.hide();
                if (data.success) {
                    fetchCourses(); // Reload table
                } else {
                    alert('Error deleting course: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                deleteModal.hide();
                console.error('Error:', error);
                alert('An error occurred.');
            });
        });
    </script>
</body>
</html>