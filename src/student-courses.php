<?php
session_start();
require_once 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Fetch enrolled courses with progress stats
    $stmt = $pdo->prepare("
        SELECT 
            c.*, 
            e.id as enrollment_id,
            e.enrolled_at,
            (SELECT COUNT(*) FROM course_lessons cl 
             JOIN course_sections cs ON cl.section_id = cs.id 
             WHERE cs.course_id = c.id) as total_lessons,
            (SELECT COUNT(*) FROM course_progress cp 
             WHERE cp.enrollment_id = e.id) as completed_lessons
        FROM courses c 
        JOIN enrollments e ON c.id = e.course_id 
        WHERE e.student_id = ? 
        ORDER BY e.enrolled_at DESC
    ");
    $stmt->execute([$user_id]);
    $my_courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error loading your courses: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - Hikmah</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-green: #198754;
            --dark-navy: #1B263B;
            --bg-cream: #FFF9F5;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fa;
        }

        /* Navbar Reused */
        .navbar-brand { font-weight: 800; color: var(--primary-green) !important; font-size: 1.5rem; }
        .btn-create-account { background-color: var(--primary-green); color: white; border-radius: 50px; padding: 8px 25px; font-weight: 600; }

        /* Course Card */
        .course-card {
            border: 1px solid #eee;
            border-radius: 12px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: white;
            height: 100%;
            overflow: hidden;
        }
        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        .card-img-top-wrapper {
            position: relative;
            height: 180px;
            overflow: hidden;
        }
        .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .card-body h5 { font-weight: 700; font-size: 1.1rem; }
        .progress { height: 8px; border-radius: 4px; }
        
        .btn-continue {
            background-color: var(--primary-green);
            color: white;
            border: none;
            width: 100%;
            border-radius: 8px;
            padding: 10px;
            font-weight: 600;
        }
        .btn-continue:hover {
            background-color: #146c43;
            color: white;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-h-square me-2"></i>Hikmah</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="d-flex align-items-center ms-auto">
                    <a href="index.php" class="text-dark me-4 text-decoration-none fw-bold">
                        <i class="fas fa-home me-2"></i> Home
                    </a>
                    <a href="logout.php" class="btn btn-outline-danger fw-bold">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="fw-bold mb-4">My Enrolled Courses</h2>

        <div class="row g-4">
            <?php if (count($my_courses) > 0): ?>
                <?php foreach($my_courses as $course): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="course-card">
                        <div class="card-img-top-wrapper">
                            <?php 
                                $img = $course['thumbnail_url'] ? htmlspecialchars($course['thumbnail_url']) : 'https://via.placeholder.com/400x250?text=No+Image';
                            ?>
                            <img src="<?php echo $img; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($course['title']); ?>">
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title mb-2"><?php echo htmlspecialchars($course['title']); ?></h5>
                            <p class="text-muted small mb-3">
                                Enrolled on: <?php echo date('M d, Y', strtotime($course['enrolled_at'])); ?>
                            </p>
                            
                            <?php 
                                $total = $course['total_lessons'];
                                $completed = $course['completed_lessons'];
                                $percent = ($total > 0) ? round(($completed / $total) * 100) : 0;
                            ?>
                            
                            <!-- Real Progress Bar -->
                            <div class="d-flex justify-content-between small text-muted mb-1">
                                <span>Progress</span>
                                <span><?php echo $percent; ?>%</span>
                            </div>
                            <div class="progress mb-4">
                                <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $percent; ?>%"></div>
                            </div>
                            
                            <a href="course-player.php?course_id=<?php echo $course['id']; ?>" class="btn btn-continue text-decoration-none">
                                <i class="fas fa-play me-2"></i> Continue Learning
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="display-1 text-muted mb-3"><i class="fas fa-book-open"></i></div>
                    <h4 class="text-muted">You haven't enrolled in any courses yet.</h4>
                    <p class="mb-4">Explore our catalog to start learning!</p>
                    <a href="index.php" class="btn btn-success px-4 py-2">Browse Courses</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
