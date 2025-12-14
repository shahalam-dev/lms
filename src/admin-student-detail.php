<?php
// MOCK DATA: Specific Student Details
$student = [
    "id" => 1,
    "name" => "Fatima Al-Zahra",
    "email" => "fatima.z@example.com",
    "phone" => "+1 (555) 123-4567",
    "country" => "United Kingdom",
    "join_date" => "Sep 15, 2023",
    "avatar" => "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=300",
    "status" => "Active",
    "total_spent" => 150.00,
    
    // Nested data for Courses
    "enrolled_courses" => [
        [
            "title" => "Learning Arabic for Beginners",
            "progress" => 85, // Percent
            "last_access" => "2 hours ago",
            "status" => "In Progress"
        ],
        [
            "title" => "Islamic History: The Golden Age",
            "progress" => 10,
            "last_access" => "5 days ago",
            "status" => "Started"
        ],
        [
            "title" => "Drawing for Children",
            "progress" => 100,
            "last_access" => "1 month ago",
            "status" => "Completed"
        ]
    ],

    // Nested data for Orders
    "orders" => [
        ["id" => "#ORD-992", "date" => "Oct 20, 2023", "amount" => 50.00, "item" => "Learning Arabic", "status" => "Paid"],
        ["id" => "#ORD-850", "date" => "Sep 15, 2023", "amount" => 100.00, "item" => "Bundle Pack", "status" => "Paid"],
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile - Hikmah Admin</title>
    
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

        /* --- Profile Specific Styles --- */
        .profile-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
            padding: 30px 20px;
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #f8f9fa;
            margin-bottom: 15px;
        }
        .info-list {
            text-align: left;
            margin-top: 20px;
        }
        .info-list li {
            border-bottom: 1px solid #f0f0f0;
            padding: 12px 0;
            font-size: 0.95rem;
            color: #555;
            display: flex;
            justify-content: space-between;
        }
        .info-list li:last-child { border-bottom: none; }
        .info-list i { width: 25px; color: #aaa; }

        /* Tabs & Right Content */
        .nav-tabs .nav-link {
            border: none;
            color: #666;
            font-weight: 600;
            padding: 15px 20px;
            background: transparent;
        }
        .nav-tabs .nav-link.active {
            color: var(--primary-green);
            border-bottom: 3px solid var(--primary-green);
        }
        .tab-content {
            background: white;
            padding: 30px;
            border-radius: 0 12px 12px 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            min-height: 400px;
        }

        /* Course Progress Row */
        .course-row {
            padding: 15px;
            border: 1px solid #eee;
            border-radius: 8px;
            margin-bottom: 15px;
            transition: 0.2s;
        }
        .course-row:hover { background-color: #fafafa; }
        .progress { height: 8px; border-radius: 10px; background-color: #e9ecef; }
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
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small text-muted mb-1">
                        <li class="breadcrumb-item"><a href="admin-students.php" class="text-decoration-none text-muted">Students</a></li>
                        <li class="breadcrumb-item active">Profile Detail</li>
                    </ol>
                </nav>
                <h4 class="fw-bold mb-0">Student Profile</h4>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-dark fw-bold">
                    <i class="fas fa-key me-2"></i> Reset Password
                </button>
                <button class="btn btn-outline-danger fw-bold" onclick="confirm('Block this user?')">
                    <i class="fas fa-ban me-2"></i> Block User
                </button>
            </div>
        </div>

        <div class="row g-4">
            
            <div class="col-lg-4">
                <div class="profile-card">
                    <img src="<?php echo $student['avatar']; ?>" class="profile-avatar shadow-sm" alt="Profile">
                    <h5 class="fw-bold text-dark mb-1"><?php echo $student['name']; ?></h5>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 mb-3">Active Student</span>
                    
                    <ul class="list-unstyled info-list">
                        <li>
                            <span><i class="fas fa-envelope"></i> Email</span>
                            <span class="text-dark fw-bold text-end small"><?php echo $student['email']; ?></span>
                        </li>
                        <li>
                            <span><i class="fas fa-phone"></i> Phone</span>
                            <span class="text-dark fw-bold"><?php echo $student['phone']; ?></span>
                        </li>
                        <li>
                            <span><i class="fas fa-map-marker-alt"></i> Country</span>
                            <span class="text-dark fw-bold"><?php echo $student['country']; ?></span>
                        </li>
                        <li>
                            <span><i class="fas fa-calendar-alt"></i> Joined</span>
                            <span class="text-dark fw-bold"><?php echo $student['join_date']; ?></span>
                        </li>
                    </ul>

                    <div class="row mt-4 pt-3 border-top g-2">
                        <div class="col-6 border-end">
                            <h5 class="fw-bold mb-0 text-success"><?php echo count($student['enrolled_courses']); ?></h5>
                            <small class="text-muted">Courses</small>
                        </div>
                        <div class="col-6">
                            <h5 class="fw-bold mb-0 text-dark">$<?php echo $student['total_spent']; ?></h5>
                            <small class="text-muted">Spent</small>
                        </div>
                    </div>
                    
                    <div class="d-grid mt-4">
                        <button class="btn btn-primary"><i class="fas fa-paper-plane me-2"></i> Send Message</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                
                <ul class="nav nav-tabs border-bottom-0 ms-2" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="courses-tab" data-bs-toggle="tab" data-bs-target="#courses" type="button">Enrolled Courses</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button">Purchase History</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button">Edit Details</button>
                    </li>
                </ul>

                <div class="tab-content" id="myTabContent">
                    
                    <div class="tab-pane fade show active" id="courses">
                        <h6 class="fw-bold mb-4 text-muted">Course Progress</h6>
                        
                        <?php foreach($student['enrolled_courses'] as $course): ?>
                        <div class="course-row">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-dark"><?php echo $course['title']; ?></span>
                                <?php if($course['progress'] == 100): ?>
                                    <span class="badge bg-success"><i class="fas fa-check me-1"></i> Completed</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-dark border"><?php echo $course['status']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="progress flex-grow-1">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $course['progress']; ?>%"></div>
                                </div>
                                <span class="small fw-bold text-muted" style="width: 40px;"><?php echo $course['progress']; ?>%</span>
                            </div>
                            <div class="d-flex justify-content-between mt-2 small">
                                <span class="text-muted">Last access: <?php echo $course['last_access']; ?></span>
                                <?php if($course['progress'] == 100): ?>
                                    <a href="#" class="text-success text-decoration-none"><i class="fas fa-certificate"></i> Download Certificate</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="tab-pane fade" id="orders">
                        <h6 class="fw-bold mb-3 text-muted">Transactions</h6>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Date</th>
                                        <th>Item</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Invoice</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($student['orders'] as $order): ?>
                                    <tr>
                                        <td class="fw-bold text-primary"><?php echo $order['id']; ?></td>
                                        <td><?php echo $order['date']; ?></td>
                                        <td><?php echo $order['item']; ?></td>
                                        <td class="fw-bold">$<?php echo $order['amount']; ?></td>
                                        <td><span class="badge bg-success bg-opacity-10 text-success">Paid</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-light border"><i class="fas fa-download text-muted"></i></button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="settings">
                        <h6 class="fw-bold mb-4 text-muted">Update Personal Information</h6>
                        <form>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Full Name</label>
                                    <input type="text" class="form-control" value="<?php echo $student['name']; ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Phone Number</label>
                                    <input type="text" class="form-control" value="<?php echo $student['phone']; ?>">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold">Email Address</label>
                                    <input type="email" class="form-control" value="<?php echo $student['email']; ?>">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold">Country</label>
                                    <select class="form-select">
                                        <option selected>United Kingdom</option>
                                        <option>United States</option>
                                        <option>Canada</option>
                                    </select>
                                </div>
                                <div class="col-12 mt-4">
                                    <button class="btn btn-success fw-bold">Save Changes</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>