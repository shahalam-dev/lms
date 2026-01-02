<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit;
}

$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$instructor_id = $_SESSION['user_id'];

if ($course_id === 0) {
    header("Location: admin-courses.php");
    exit;
}

try {
    // 1. Fetch Course Details
    $stmt = $pdo->prepare("
        SELECT * FROM courses 
        WHERE id = ? AND instructor_id = ?
    ");
    $stmt->execute([$course_id, $instructor_id]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$course) {
        die("Course not found or permission denied.");
    }

    // 2. Fetch Sections
    $stmtSec = $pdo->prepare("SELECT * FROM course_sections WHERE course_id = ? ORDER BY order_index ASC");
    $stmtSec->execute([$course_id]);
    $sections = $stmtSec->fetchAll(PDO::FETCH_ASSOC);

    // 3. Fetch Lessons for each section
    $curriculum = [];
    foreach ($sections as $section) {
        $stmtLess = $pdo->prepare("SELECT * FROM course_lessons WHERE section_id = ? ORDER BY order_index ASC");
        $stmtLess->execute([$section['id']]);
        $lessons = $stmtLess->fetchAll(PDO::FETCH_ASSOC);
        
        $section['lessons'] = $lessons;
        $curriculum[] = $section;
    }

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Details - Hikmah Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary-green: #198754; --dark-navy: #1B263B; --sidebar-width: 250px; }
        body { font-family: 'Nunito', sans-serif; background-color: #f4f6f9; }
        .sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; top: 0; left: 0; background-color: var(--dark-navy); color: white; padding-top: 20px; z-index: 1000; }
        .sidebar-brand { font-size: 1.5rem; font-weight: 800; color: var(--primary-green); text-align: center; display: block; margin-bottom: 30px; text-decoration: none; }
        .sidebar a { padding: 15px 25px; text-decoration: none; font-size: 1rem; color: #b0b0b0; display: block; border-left: 4px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background-color: rgba(255,255,255,0.05); color: white; border-left-color: var(--primary-green); }
        .main-content { margin-left: var(--sidebar-width); padding: 20px; }
        @media (max-width: 768px) { .sidebar { margin-left: -250px; } .main-content { margin-left: 0; } }
        
        .course-thumb-large { width: 100%; height: 250px; object-fit: cover; border-radius: 8px; }
        .accordion-button:not(.collapsed) { background-color: #e7f1ff; color: #0c63e4; }
        .lesson-item { padding: 8px 15px; border-bottom: 1px solid #eee; display: flex; align-items: center; }
        .lesson-item:last-child { border-bottom: none; }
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
                <h4 class="fw-bold mb-1">Course Details</h4>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small text-muted mb-0">
                        <li class="breadcrumb-item"><a href="admin-courses.php" class="text-decoration-none text-muted">Courses</a></li>
                        <li class="breadcrumb-item active"><?php echo htmlspecialchars($course['title']); ?></li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="admin-courses.php" class="btn btn-outline-secondary me-2">Back to List</a>
                <a href="admin-course-edit.php?id=<?php echo $course['id']; ?>" class="btn btn-primary"><i class="fas fa-pen me-2"></i> Edit Course</a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Column: Info & Description -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <img src="<?php echo htmlspecialchars($course['thumbnail_url']); ?>" class="course-thumb-large mb-3" alt="Thumbnail">
                        <h3 class="fw-bold"><?php echo htmlspecialchars($course['title']); ?></h3>
                        <div class="d-flex gap-3 text-muted small mb-3">
                            <span><i class="fas fa-layer-group me-1"></i> <?php echo htmlspecialchars($course['category']); ?></span>
                            <span><i class="fas fa-signal me-1"></i> <?php echo htmlspecialchars($course['level']); ?></span>
                            <span><i class="fas fa-clock me-1"></i> <?php echo date('M d, Y', strtotime($course['created_at'])); ?></span>
                        </div>
                        <div class="mb-3">
                            <span class="badge <?php echo $course['status'] == 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                <?php echo ucfirst($course['status']); ?>
                            </span>
                        </div>
                        <hr>
                        <h5 class="fw-bold">Short Description</h5>
                        <p class="text-muted"><?php echo htmlspecialchars($course['short_description']); ?></p>
                        
                        <h5 class="fw-bold mt-4">About This Course</h5>
                        <div class="course-description">
                            <?php echo $course['description']; // Allow HTML here ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Curriculum -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-bold">Curriculum / Syllabus</div>
                    <div class="card-body p-0">
                        <?php if (empty($curriculum)): ?>
                            <div class="p-3 text-muted text-center">No curriculum added yet.</div>
                        <?php else: ?>
                            <div class="accordion accordion-flush" id="curriculumAccordion">
                                <?php foreach ($curriculum as $index => $section): ?>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="flush-heading<?php echo $index; ?>">
                                            <button class="accordion-button <?php echo $index > 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapse<?php echo $index; ?>">
                                                <strong><?php echo htmlspecialchars($section['title']); ?></strong>
                                            </button>
                                        </h2>
                                        <div id="flush-collapse<?php echo $index; ?>" class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>" data-bs-parent="#curriculumAccordion">
                                            <div class="accordion-body p-0">
                                                <?php if (empty($section['lessons'])): ?>
                                                    <div class="p-3 text-muted small text-center">No lessons in this section.</div>
                                                <?php else: ?>
                                                    <?php foreach ($section['lessons'] as $lesson): ?>
                                                        <div class="lesson-item">
                                                            <i class="fas fa-play-circle text-muted me-2"></i>
                                                            <span class="small"><?php echo htmlspecialchars($lesson['title']); ?></span>
                                                            <?php if(!empty($lesson['video_url'])): ?>
                                                                <a href="<?php echo htmlspecialchars($lesson['video_url']); ?>" target="_blank" class="ms-auto text-primary small"><i class="fas fa-external-link-alt"></i></a>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
