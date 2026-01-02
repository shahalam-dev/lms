<?php
session_start();
require_once 'db.php';

// Ensure admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit;
}

$admin_id = $_SESSION['user_id'];
$student_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($student_id === 0) {
    header("Location: admin-students.php");
    exit;
}

// Fetch Student Basics
try {
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, created_at FROM users WHERE id = :id AND role = 'student'");
    $stmt->execute([':id' => $student_id]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        // Student not found or not a student role
         header("Location: admin-students.php");
         exit;
    }

    // Fetch Enrolled Courses for this Instructor (Admin)
    // We also calculate progress here.
    // Total Lessons: Count of lessons in sections belonging to course
    // Completed Lessons: Count of rows in course_progress for this enrollment
    $courseSql = "
        SELECT 
            c.id as course_id, c.title, c.thumbnail_url,
            e.id as enrollment_id, e.status as enrollment_status, e.enrolled_at,
            (
                SELECT COUNT(*) 
                FROM course_lessons cl 
                JOIN course_sections cs ON cl.section_id = cs.id 
                WHERE cs.course_id = c.id
            ) as total_lessons,
            (
                SELECT COUNT(*) 
                FROM course_progress cp 
                WHERE cp.enrollment_id = e.id
            ) as completed_lessons
        FROM enrollments e
        JOIN courses c ON e.course_id = c.id
        WHERE e.student_id = :student_id 
        AND c.instructor_id = :instructor_id
        ORDER BY e.enrolled_at DESC
    ";

    $stmtCourses = $pdo->prepare($courseSql);
    $stmtCourses->execute([':student_id' => $student_id, ':instructor_id' => $admin_id]);
    $courses = $stmtCourses->fetchAll(PDO::FETCH_ASSOC);

    // Filter courses? No, query already filters by instructor.
    // However, if the query returns empty, it means this student has no courses with this instructor.
    // They might still be a valid student in the system (e.g. enrolled with others), 
    // but for this view we only show what's relevant to this admin.

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}

// Helper for avatar
$fullName = $student['first_name'] . ' ' . $student['last_name'];
$avatarUrl = "https://ui-avatars.com/api/?name=" . urlencode($fullName) . "&background=random";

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
        .content-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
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
        <!-- <a href="admin-dashboard.php"><i class="fas fa-th-large me-2"></i> Dashboard</a> -->
        <a href="admin-courses.php"><i class="fas fa-book me-2"></i> Courses</a>
        <a href="admin-students.php" class="active"><i class="fas fa-users me-2"></i> Students</a>
        <a href="logout.php" class="mt-5 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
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
                    <img src="<?php echo $avatarUrl; ?>" class="profile-avatar shadow-sm" alt="Profile">
                    <h5 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($fullName); ?></h5>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 mb-3">Student</span>
                    
                    <ul class="list-unstyled info-list">
                        <li>
                            <span><i class="fas fa-envelope"></i> Email</span>
                            <span class="text-dark fw-bold text-end small"><?php echo htmlspecialchars($student['email']); ?></span>
                        </li>
                        <!-- 
                        <li>
                            <span><i class="fas fa-phone"></i> Phone</span>
                            <span class="text-dark fw-bold">N/A</span>
                        </li>
                        <li>
                            <span><i class="fas fa-map-marker-alt"></i> Country</span>
                            <span class="text-dark fw-bold">N/A</span>
                        </li>
                        -->
                        <li>
                            <span><i class="fas fa-calendar-alt"></i> Joined</span>
                            <span class="text-dark fw-bold"><?php echo date('M d, Y', strtotime($student['created_at'])); ?></span>
                        </li>
                    </ul>

                    <div class="row mt-4 pt-3 border-top g-2">
                        <div class="col-12 text-center">
                            <h5 class="fw-bold mb-0 text-success"><?php echo count($courses); ?></h5>
                            <small class="text-muted">Enrolled Courses</small>
                        </div>
                    </div>
                    
                    <div class="d-grid mt-4">
                        <button class="btn btn-primary"><i class="fas fa-paper-plane me-2"></i> Send Message</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="content-card">
                    <h5 class="fw-bold mb-4 text-dark">Course Progress</h5>
                    
                    <?php if (empty($courses)): ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-book-open fa-3x mb-3 opacity-25"></i>
                            <p>This student is not enrolled in any of your courses.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($courses as $course): 
                            $total = $course['total_lessons'];
                            $completed = $course['completed_lessons'];
                            $percent = ($total > 0) ? round(($completed / $total) * 100) : 0;
                            
                            $statusLabel = ucfirst($course['enrollment_status']);
                            if ($percent == 100) $statusLabel = 'Completed';
                            elseif ($percent > 0 && $statusLabel == 'Active') $statusLabel = 'In Progress';
                        ?>
                        <div class="course-row">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-dark"><?php echo htmlspecialchars($course['title']); ?></span>
                                <?php if($percent == 100): ?>
                                    <span class="badge bg-success"><i class="fas fa-check me-1"></i> Completed</span>
                                <?php else: ?>
                                    <span class="badge bg-light text-dark border"><?php echo $statusLabel; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="progress flex-grow-1">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $percent; ?>%"></div>
                                </div>
                                <span class="small fw-bold text-muted" style="width: 40px;"><?php echo $percent; ?>%</span>
                            </div>
                            <div class="d-flex justify-content-between mt-2 small">
                                <span class="text-muted">Enrolled: <?php echo date('M d, Y', strtotime($course['enrolled_at'])); ?></span>
                                <?php if($percent == 100): ?>
                                    <a href="#" class="text-success text-decoration-none"><i class="fas fa-certificate"></i> Certificate</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>