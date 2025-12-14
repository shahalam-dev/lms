<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Hikmah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-green: #198754;
            --dark-navy: #1B263B;
            --sidebar-width: 250px;
        }
        body { background-color: #f4f6f9; font-family: sans-serif; }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--dark-navy);
            color: white;
            padding-top: 20px;
            transition: all 0.3s;
            z-index: 1000;
        }
        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-green);
            text-align: center;
            margin-bottom: 30px;
            display: block;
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

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
        }

        /* Cards */
        .stat-card {
            border: none;
            border-radius: 10px;
            padding: 20px;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Responsive Mobile */
        @media (max-width: 768px) {
            .sidebar { margin-left: -250px; }
            .sidebar.active { margin-left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    <div class="sidebar" id="sidebar">
        <a href="#" class="sidebar-brand"><i class="fas fa-h-square me-2"></i>Hikmah Admin</a>
        
        <a href="admin-dashboard.php" class="active"><i class="fas fa-th-large me-2"></i> Dashboard</a>
        <a href="admin-courses.php"><i class="fas fa-book me-2"></i> Courses</a>
        <a href="admin-students.php"><i class="fas fa-users me-2"></i> Students</a>
        <a href="admin-orders.php"><i class="fas fa-shopping-cart me-2"></i> Orders</a>
        <a href="#"><i class="fas fa-cog me-2"></i> Settings</a>
        <a href="admin-logout.php" class="mt-5 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
    </div>

    <div class="main-content">
        <nav class="navbar navbar-light bg-white shadow-sm rounded mb-4 px-3">
            <button class="btn btn-outline-secondary d-md-none" id="sidebarToggle"><i class="fas fa-bars"></i></button>
            <h5 class="m-0 d-none d-md-block">Dashboard Overview</h5>
            <div class="ms-auto d-flex align-items-center">
                <span class="me-3 small text-muted">Welcome, Admin</span>
                <img src="https://ui-avatars.com/api/?name=Admin+User" class="rounded-circle" width="35">
            </div>
        </nav>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div>
                        <h6 class="text-muted mb-1">Total Revenue</h6>
                        <h3 class="fw-bold mb-0">$12,450</h3>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="fas fa-dollar-sign"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div>
                        <h6 class="text-muted mb-1">Total Students</h6>
                        <h3 class="fw-bold mb-0">845</h3>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-user-graduate"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div>
                        <h6 class="text-muted mb-1">Active Courses</h6>
                        <h3 class="fw-bold mb-0">15</h3>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="fas fa-book-open"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div>
                        <h6 class="text-muted mb-1">Pending Orders</h6>
                        <h3 class="fw-bold mb-0">3</h3>
                    </div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="fas fa-shopping-bag"></i></div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Recent Enrollments</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Order ID</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="ps-4">#ORD-001</td>
                                <td><img src="https://ui-avatars.com/api/?name=John+Doe" class="rounded-circle me-2" width="25"> John Doe</td>
                                <td>Learning Arabic</td>
                                <td>$50.00</td>
                                <td><span class="badge bg-success">Completed</span></td>
                                <td><button class="btn btn-sm btn-outline-primary">View</button></td>
                            </tr>
                            <tr>
                                <td class="ps-4">#ORD-002</td>
                                <td><img src="https://ui-avatars.com/api/?name=Sarah+Smith" class="rounded-circle me-2" width="25"> Sarah Smith</td>
                                <td>Islamic History</td>
                                <td>$60.00</td>
                                <td><span class="badge bg-warning text-dark">Pending</span></td>
                                <td><button class="btn btn-sm btn-outline-primary">View</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>