<?php
// MOCK DATA: Simulating Student Database
$students = [
    [
        "id" => 1,
        "name" => "Fatima Al-Zahra",
        "email" => "fatima.z@example.com",
        "avatar" => "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=100",
        "courses_count" => 3,
        "last_active" => "2 mins ago",
        "total_spent" => 150.00,
        "status" => "Active"
    ],
    [
        "id" => 2,
        "name" => "Omar Khalid",
        "email" => "omar.k99@example.com",
        "avatar" => "https://ui-avatars.com/api/?name=Omar+Khalid&background=random", // Fallback avatar
        "courses_count" => 1,
        "last_active" => "2 days ago",
        "total_spent" => 50.00,
        "status" => "Active"
    ],
    [
        "id" => 3,
        "name" => "Aisha Siddiqa",
        "email" => "aisha.sid@example.com",
        "avatar" => "https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=100",
        "courses_count" => 0,
        "last_active" => "1 month ago",
        "total_spent" => 0.00,
        "status" => "Inactive"
    ],
    [
        "id" => 4,
        "name" => "Zaid Ali",
        "email" => "zaid.ali@example.com",
        "avatar" => "https://ui-avatars.com/api/?name=Zaid+Ali&background=0D8ABC&color=fff",
        "courses_count" => 5,
        "last_active" => "5 hours ago",
        "total_spent" => 280.00,
        "status" => "Banned"
    ],
];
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
        <a href="admin-dashboard.php"><i class="fas fa-th-large me-2"></i> Dashboard</a>
        <a href="admin-courses.php"><i class="fas fa-book me-2"></i> Courses</a>
        <a href="admin-students.php" class="active"><i class="fas fa-users me-2"></i> Students</a>
        <a href="admin-orders.php"><i class="fas fa-shopping-cart me-2"></i> Orders</a>
        <a href="admin-logout.php" class="mt-5 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <div class="main-content">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Student Management</h4>
                <p class="text-muted small mb-0">View and manage your registered students.</p>
            </div>
            <button class="btn btn-outline-primary fw-bold">
                <i class="fas fa-file-export me-2"></i> Export List
            </button>
        </div>

        <div class="filter-card d-flex flex-wrap gap-3 align-items-center justify-content-between">
            <div class="d-flex gap-2 flex-grow-1">
                <div class="input-group" style="max-width: 350px;">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0" placeholder="Search by name or email...">
                </div>
                <select class="form-select w-auto">
                    <option>Status: All</option>
                    <option>Active</option>
                    <option>Inactive</option>
                    <option>Banned</option>
                </select>
                <select class="form-select w-auto">
                    <option>Sort By: Newest</option>
                    <option>Sort By: Top Spenders</option>
                </select>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Student Name</th>
                            <th>Engagement</th>
                            <th>Total Spent</th>
                            <th>Status</th>
                            <th>Last Active</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($students as $student): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="<?php echo $student['avatar']; ?>" class="avatar-md me-3 shadow-sm" alt="Avatar">
                                    <div>
                                        <h6 class="mb-0 fw-bold text-dark"><?php echo $student['name']; ?></h6>
                                        <small class="text-muted" style="font-size: 0.8rem;"><?php echo $student['email']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 text-success rounded px-2 py-1 small fw-bold">
                                        <?php echo $student['courses_count']; ?> Courses
                                    </div>
                                </div>
                            </td>
                            <td class="fw-bold text-dark">
                                $<?php echo number_format($student['total_spent'], 2); ?>
                            </td>
                            <td>
                                <?php if($student['status'] == 'Active'): ?>
                                    <span class="status-badge status-active">Active</span>
                                <?php elseif($student['status'] == 'Inactive'): ?>
                                    <span class="status-badge status-inactive">Inactive</span>
                                <?php else: ?>
                                    <span class="status-badge status-banned">Banned</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small">
                                <i class="far fa-clock me-1"></i> <?php echo $student['last_active']; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h text-muted"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                        <li><a class="dropdown-item" href="admin-student-detail.php?id=<?php echo $student['id']; ?>"><i class="fas fa-eye me-2 text-primary"></i> View Profile</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-envelope me-2 text-secondary"></i> Send Email</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-ban me-2"></i> Ban User</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="card-footer bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">Showing 4 of 128 students</small>
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item disabled"><a class="page-link" href="#">Prev</a></li>
                            <li class="page-item active"><a class="page-link bg-success border-success" href="#">1</a></li>
                            <li class="page-item"><a class="page-link text-success" href="#">2</a></li>
                            <li class="page-item"><a class="page-link text-success" href="#">Next</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>