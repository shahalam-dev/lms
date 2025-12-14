<?php
// MOCK DATA: Simulating database records
$courses = [
    [
        "id" => 101,
        "title" => "Learning Arabic for Beginners",
        "category" => "Languages",
        "image" => "https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&q=80&w=100",
        "price" => 50.00,
        "sales" => 142,
        "revenue" => 7100.00,
        "status" => "Active",
        "instructor" => "Sheikh Ahmed"
    ],
    [
        "id" => 102,
        "title" => "Islamic History: The Golden Age",
        "category" => "History",
        "image" => "https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&q=80&w=100",
        "price" => 60.00,
        "sales" => 85,
        "revenue" => 5100.00,
        "status" => "Active",
        "instructor" => "Dr. Sarah Khan"
    ],
    [
        "id" => 103,
        "title" => "Drawing for Children",
        "category" => "Arts",
        "image" => "https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&q=80&w=100",
        "price" => 80.00,
        "sales" => 0,
        "revenue" => 0.00,
        "status" => "Draft", // Not published yet
        "instructor" => "Fatima Ali"
    ],
    [
        "id" => 104,
        "title" => "Quran Recitation Level 1",
        "category" => "Quran",
        "image" => "https://images.unsplash.com/photo-1584819762605-0205eeeb3343?auto=format&fit=crop&q=80&w=100",
        "price" => 50.00,
        "sales" => 320,
        "revenue" => 16000.00,
        "status" => "Active",
        "instructor" => "Sheikh Ahmed"
    ],
];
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
        <a href="admin-dashboard.php"><i class="fas fa-th-large me-2"></i> Dashboard</a>
        <a href="admin-courses.php" class="active"><i class="fas fa-book me-2"></i> Courses</a>
        <a href="admin-students.php"><i class="fas fa-users me-2"></i> Students</a>
        <a href="admin-orders.php"><i class="fas fa-shopping-cart me-2"></i> Orders</a>
        <a href="admin-logout.php" class="mt-5 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <div class="main-content">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Course Management</h4>
                <p class="text-muted small mb-0">Manage your catalog, prices, and content.</p>
            </div>
            <a href="admin-course-add.php" class="btn btn-success fw-bold">
                <i class="fas fa-plus me-2"></i> Add New Course
            </a>
        </div>

        <div class="filter-bar d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <div class="d-flex gap-3 flex-grow-1">
                <div class="input-group" style="max-width: 300px;">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0" placeholder="Search courses...">
                </div>
                <select class="form-select w-auto">
                    <option>All Categories</option>
                    <option>Languages</option>
                    <option>History</option>
                </select>
                <select class="form-select w-auto">
                    <option>All Status</option>
                    <option>Active</option>
                    <option>Draft</option>
                </select>
            </div>
            <div class="text-muted small">
                Showing <strong>4</strong> courses
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Course Info</th>
                            <th>Instructor</th>
                            <th>Price / Rev</th>
                            <th>Enrolled</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($courses as $course): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="<?php echo $course['image']; ?>" class="course-thumb shadow-sm" alt="img">
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark"><?php echo $course['title']; ?></h6>
                                        <small class="text-muted"><?php echo $course['category']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold me-2" style="width:30px; height:30px; font-size: 0.8rem;">
                                        <?php echo substr($course['instructor'], 0, 1); ?>
                                    </div>
                                    <span class="small"><?php echo $course['instructor']; ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold">$<?php echo $course['price']; ?></div>
                                <small class="text-muted" style="font-size: 0.75rem;">Total: $<?php echo number_format($course['revenue']); ?></small>
                            </td>
                            <td>
                                <span class="fw-bold text-dark"><?php echo $course['sales']; ?></span>
                                <span class="text-muted small">students</span>
                            </td>
                            <td>
                                <?php if($course['status'] == 'Active'): ?>
                                    <span class="badge badge-active rounded-pill px-3">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-draft rounded-pill px-3">Draft</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <a href="#" class="btn btn-icon text-primary" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <a href="#" class="btn btn-icon text-dark" title="Syllabus">
                                    <i class="fas fa-list-ul"></i>
                                </a>
                                <button class="btn btn-icon text-danger" title="Delete" onclick="confirm('Are you sure you want to delete this course?')">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="card-footer bg-white py-3">
                <nav>
                    <ul class="pagination justify-content-end mb-0">
                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item active"><a class="page-link bg-success border-success" href="#">1</a></li>
                        <li class="page-item"><a class="page-link text-success" href="#">2</a></li>
                        <li class="page-item"><a class="page-link text-success" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>