<?php
session_start();
require_once 'db.php';

// 1. Auth Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$course_id = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$current_lesson_id = isset($_GET['lesson_id']) ? (int)$_GET['lesson_id'] : 0;

if ($course_id === 0) {
    header("Location: student-courses.php");
    exit;
}

try {
    // 2. Verify Enrollment
    $stmtEnroll = $pdo->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
    $stmtEnroll->execute([$user_id, $course_id]);
    $enrollment = $stmtEnroll->fetch();

    if (!$enrollment) {
        die("You are not enrolled in this course.");
    }
    $enrollment_id = $enrollment['id'];

    // --- HANDLE POST: Mark as Complete ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_complete_lesson_id'])) {
        $mark_id = (int)$_POST['mark_complete_lesson_id'];
        
        // Insert ignore to prevent duplicate errors (or check existence)
        // Using INSERT IGNORE or ON DUPLICATE KEY UPDATE is one way, 
        // but standard SQL 'INSERT INTO ...' will fail with specific error if unique constraint is hit.
        // We'll check existence first for cleaner logic.
        $stmtCheck = $pdo->prepare("SELECT id FROM course_progress WHERE enrollment_id = ? AND lesson_id = ?");
        $stmtCheck->execute([$enrollment_id, $mark_id]);
        if (!$stmtCheck->fetch()) {
            $stmtInsert = $pdo->prepare("INSERT INTO course_progress (enrollment_id, lesson_id) VALUES (?, ?)");
            $stmtInsert->execute([$enrollment_id, $mark_id]);
        }
        
        // Refresh page to show updated status
        header("Location: course-player.php?course_id=$course_id&lesson_id=$mark_id");
        exit;
    }

    // 3. Fetch Course Info
    $stmtCourse = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
    $stmtCourse->execute([$course_id]);
    $course = $stmtCourse->fetch();

    // 4. Fetch Syllabus (Sections & Lessons)
    $stmtSections = $pdo->prepare("SELECT * FROM course_sections WHERE course_id = ? ORDER BY order_index ASC");
    $stmtSections->execute([$course_id]);
    $dbSections = $stmtSections->fetchAll(PDO::FETCH_ASSOC);

    $sections = [];
    foreach ($dbSections as $sec) {
        $sections[$sec['id']] = [
            'title' => $sec['title'],
            'lessons' => []
        ];
    }

    $stmtLessons = $pdo->prepare("
        SELECT l.*, s.id as section_id 
        FROM course_lessons l 
        JOIN course_sections s ON l.section_id = s.id 
        WHERE s.course_id = ? 
        ORDER BY l.order_index ASC
    ");
    $stmtLessons->execute([$course_id]);
    $allLessons = $stmtLessons->fetchAll(PDO::FETCH_ASSOC);

    foreach ($allLessons as $less) {
        if (isset($sections[$less['section_id']])) {
            $sections[$less['section_id']]['lessons'][] = $less;
        }
    }

    // 5. Determine Current Lesson
    $current_lesson = null;
    if ($current_lesson_id > 0) {
        foreach ($allLessons as $l) {
            if ($l['id'] == $current_lesson_id) {
                $current_lesson = $l;
                break;
            }
        }
    } 
    
    if (!$current_lesson && count($allLessons) > 0) {
        $current_lesson = $allLessons[0];
        $current_lesson_id = $current_lesson['id'];
    }

    // 6. Calculate Progress
    $stmtProgress = $pdo->prepare("SELECT lesson_id FROM course_progress WHERE enrollment_id = ?");
    $stmtProgress->execute([$enrollment_id]);
    $completedLessonIds = $stmtProgress->fetchAll(PDO::FETCH_COLUMN);

    $totalLessons = count($allLessons);
    $completedCount = count($completedLessonIds);
    $progressPercent = ($totalLessons > 0) ? round(($completedCount / $totalLessons) * 100) : 0;

} catch (PDOException $e) {
    die("Error loading course player: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Playing: <?php echo htmlspecialchars($course['title']); ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Nunito', sans-serif; overflow-x: hidden; }
        
        /* Navbar */
        .player-nav {
            height: 60px;
            background: #1B263B;
            color: white;
            display: flex;
            align-items: center;
            padding: 0 20px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }
        .back-btn { color: #aaa; text-decoration: none; margin-right: 20px; transition: 0.3s; }
        .back-btn:hover { color: white; }
        .course-title { font-weight: 700; font-size: 1.1rem; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }

        /* Main Layout */
        .player-wrapper {
            display: flex;
            margin-top: 60px;
            height: calc(100vh - 60px);
        }

        /* Left: Video Area */
        .video-container {
            flex: 1;
            background: black;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow-y: auto;
        }
        
        /* Responsive Embed */
        .embed-responsive {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
            background: #000;
        }
        .embed-responsive iframe, .embed-responsive video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* Right: Sidebar */
        .course-sidebar {
            width: 400px;
            background: #fff;
            border-left: 1px solid #ddd;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
        }
        
        /* Accordion Customization */
        .accordion-item { border: none; border-bottom: 1px solid #eee; }
        .accordion-button { padding: 15px 20px; background: #f8f9fa; font-weight: 700; font-size: 0.95rem; color: #333; box-shadow: none !important; }
        .accordion-button:not(.collapsed) { background: #e9ecef; color: #198754; }
        
        .lesson-item {
            display: flex;
            align-items: center;
            padding: 12px 20px 12px 30px; /* Indent lessons */
            border-bottom: 1px solid #f1f1f1;
            color: #555;
            text-decoration: none;
            transition: 0.2s;
            font-size: 0.9rem;
            cursor: pointer;
        }
        .lesson-item:hover { background-color: #f8f9fa; color: #333; }
        .lesson-item.active {
            background-color: #e6f4ea; /* Light green */
            color: #157347; /* Dark grren */
            border-left: 4px solid #198754;
            padding-left: 26px; /* Adjust for border */
            font-weight: 600;
        }
        .lesson-icon { width: 24px; text-align: center; margin-right: 10px; font-size: 0.8rem; }

        .btn-mark-complete {
            border-radius: 20px;
            padding: 6px 20px;
            font-weight: 600;
        }
        
        /* Mobile */
        @media (max-width: 992px) {
            .player-wrapper { flex-direction: column; }
            .course-sidebar { width: 100%; height: auto; max-height: 50vh; order: 2; }
            .video-container { height: auto; min-height: 300px; order: 1; }
        }
    </style>
</head>
<body>

    <!-- Top Bar -->
    <div class="player-nav">
        <a href="student-courses.php" class="back-btn"><i class="fas fa-arrow-left"></i> My Courses</a>
        <div class="vr mx-3 bg-secondary" style="height: 20px; opacity: 0.5;"></div>
        <span class="course-title"><?php echo htmlspecialchars($course['title']); ?></span>
    </div>

    <!-- Main Content -->
    <div class="player-wrapper">
        
        <!-- Left: Video Player -->
        <div class="video-container">
            <?php if ($current_lesson): ?>
                <div class="w-100 bg-black">
                    <div class="embed-responsive">
                        <?php 
                            $videoUrl = $current_lesson['video_url'];
                            // Basic YouTube Embed Handler (improves UX)
                            if (strpos($videoUrl, 'youtube.com') !== false || strpos($videoUrl, 'youtu.be') !== false) {
                                $videoUrl = str_replace("watch?v=", "embed/", $videoUrl);
                            }
                        ?>
                        <iframe src="<?php echo htmlspecialchars($videoUrl); ?>" allowfullscreen allow="autoplay"></iframe>
                    </div>
                </div>
                
                <!-- Lesson Info & Actions -->
                <div class="p-4 text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><?php echo htmlspecialchars($current_lesson['title']); ?></h4>
                        
                        <form method="POST">
                            <input type="hidden" name="mark_complete_lesson_id" value="<?php echo $current_lesson['id']; ?>">
                            <?php if(in_array($current_lesson['id'], $completedLessonIds)): ?>
                                <button type="button" class="btn btn-success btn-mark-complete" disabled>
                                    <i class="fas fa-check me-2"></i> Completed
                                </button>
                            <?php else: ?>
                                <button type="submit" class="btn btn-outline-success btn-mark-complete">
                                    <i class="fas fa-check me-2"></i> Mark as Complete
                                </button>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

            <?php else: ?>
                <div class="d-flex align-items-center justify-content-center h-100 text-white">
                    <div class="text-center">
                        <i class="fas fa-exclamation-circle fa-3x mb-3 text-muted"></i>
                        <h5>No content available</h5>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right: Syllabus Sidebar -->
        <div class="course-sidebar">
            <div class="sidebar-header">
                <small class="text-muted fw-bold text-uppercase d-block mb-2">Course Progress</small>
                <div class="d-flex justify-content-between align-items-end mb-1">
                    <span class="fs-4 fw-bold text-dark"><?php echo $progressPercent; ?>%</span>
                    <span class="small text-muted fw-bold"><?php echo $completedCount; ?>/<?php echo $totalLessons; ?> Lessons</span>
                </div>
                <div class="progress" style="height: 6px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $progressPercent; ?>%"></div>
                </div>
            </div>
            
            <div class="accordion" id="courseAccordion">
                <?php foreach ($sections as $sectionId => $section): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading<?php echo $sectionId; ?>">
                            <button class="accordion-button <?php echo ($current_lesson && $current_lesson['section_id'] == $sectionId) ? '' : 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $sectionId; ?>" aria-expanded="true">
                                <?php echo htmlspecialchars($section['title']); ?>
                            </button>
                        </h2>
                        <div id="collapse<?php echo $sectionId; ?>" class="accordion-collapse collapse <?php echo ($current_lesson && $current_lesson['section_id'] == $sectionId) ? 'show' : ''; ?>" data-bs-parent="#courseAccordion">
                            <div class="accordion-body p-0">
                                <?php foreach ($section['lessons'] as $lesson): ?>
                                    <?php 
                                        $isCompleted = in_array($lesson['id'], $completedLessonIds);
                                        $isActive = ($current_lesson_id == $lesson['id']);
                                    ?>
                                    <a href="course-player.php?course_id=<?php echo $course_id; ?>&lesson_id=<?php echo $lesson['id']; ?>" 
                                       class="lesson-item <?php echo $isActive ? 'active' : ''; ?>">
                                        <div class="lesson-icon">
                                            <?php if ($isActive): ?>
                                                <i class="fas fa-play-circle show-on-active"></i>
                                            <?php elseif ($isCompleted): ?>
                                                <i class="fas fa-check-circle text-success"></i>
                                            <?php else: ?>
                                                <i class="far fa-circle text-muted"></i>
                                            <?php endif; ?>
                                        </div>
                                        <span><?php echo htmlspecialchars($lesson['title']); ?></span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>