<?php
session_start();
require_once 'db.php';

// Ensure admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit;
}

$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$instructor_id = $_SESSION['user_id'];
$success = "";
$error = "";

if ($course_id === 0) {
    header("Location: admin-courses.php");
    exit;
}

// 1. Fetch Course Data
try {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ? AND instructor_id = ?");
    $stmt->execute([$course_id, $instructor_id]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$course) {
        die("Course not found or permission denied.");
    }

    // Fetch Sections & Lessons
    $stmtSec = $pdo->prepare("SELECT * FROM course_sections WHERE course_id = ? ORDER BY order_index ASC");
    $stmtSec->execute([$course_id]);
    $sections = $stmtSec->fetchAll(PDO::FETCH_ASSOC);

    $curriculum = [];
    foreach ($sections as $section) {
        $stmtLess = $pdo->prepare("SELECT * FROM course_lessons WHERE section_id = ? ORDER BY order_index ASC");
        $stmtLess->execute([$section['id']]);
        $lessons = $stmtLess->fetchAll(PDO::FETCH_ASSOC);
        $section['lessons'] = $lessons;
        $curriculum[] = $section;
    }

} catch (PDOException $e) {
    die("Error fetching data: " . $e->getMessage());
}

// 2. Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = htmlspecialchars($_POST['title']);
    $short_description = htmlspecialchars($_POST['short_description']);
    $description = $_POST['description']; // Allow HTML
    $category = $_POST['category'];
    $level = $_POST['level'];
    $status = $_POST['status'];
    
    // Default image if not updated
    $thumbnail_url = $course['thumbnail_url']; 
    if (isset($_POST['thumbnail_url']) && !empty($_POST['thumbnail_url'])) {
        $thumbnail_url = htmlspecialchars($_POST['thumbnail_url']);
    }

    try {
        $pdo->beginTransaction();

        // Update Course Info
        $stmt = $pdo->prepare("UPDATE courses SET title = ?, short_description = ?, description = ?, thumbnail_url = ?, status = ?, category = ?, level = ? WHERE id = ?");
        $stmt->execute([$title, $short_description, $description, $thumbnail_url, $status, $category, $level, $course_id]);

        // Rewrite Curriculum (Delete All & Re-insert)
        // This is a simple strategy to handle reordering, deletions, and additions robustly.
        $pdo->prepare("DELETE FROM course_sections WHERE course_id = ?")->execute([$course_id]);

        if (isset($_POST['sections']) && is_array($_POST['sections'])) {
            $secOrder = 0;
            foreach ($_POST['sections'] as $sectionData) {
                // Insert Section
                $stmtSec = $pdo->prepare("INSERT INTO course_sections (course_id, title, order_index) VALUES (?, ?, ?)");
                $stmtSec->execute([$course_id, $sectionData['title'], $secOrder++]);
                $section_id = $pdo->lastInsertId();

                // Insert Lessons
                if (isset($sectionData['lessons']) && is_array($sectionData['lessons'])) {
                    $lessOrder = 0;
                    foreach ($sectionData['lessons'] as $lessonData) {
                        $stmtLess = $pdo->prepare("INSERT INTO course_lessons (section_id, title, video_url, order_index) VALUES (?, ?, ?, ?)");
                        $stmtLess->execute([$section_id, $lessonData['title'], $lessonData['url'], $lessOrder++]);
                    }
                }
            }
        }

        $pdo->commit();
        
        // Refresh Data
        header("Location: admin-course-edit.php?id=" . $course_id . "&success=updated");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Error updating course: " . $e->getMessage();
    }
}

if (isset($_GET['success'])) {
    $success = "Course updated successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - Hikmah Admin</title>
    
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
        /* --- Main Content --- */
        .main-content { margin-left: var(--sidebar-width); padding: 20px; }

        /* --- Custom Form Styles --- */
        .card-header { background-color: white; border-bottom: 1px solid #f0f0f0; font-weight: 700; padding: 15px 20px; }
        
        /* Editor Styles */
        .editor-toolbar {
            border: 1px solid #ced4da;
            border-bottom: none;
            background: #f8f9fa;
            padding: 8px;
            border-radius: 5px 5px 0 0;
        }
        .editor-textarea {
            border-radius: 0 0 5px 5px;
            display: none;
        }
        .editor-content {
            min-height: 200px;
            max-height: 400px;
            overflow-y: auto;
            background: white;
            border: 1px solid #ced4da;
            border-top: none;
            border-radius: 0 0 5px 5px;
            padding: 15px;
            outline: none;
        }
        .editor-content:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        .image-preview-box { width: 100%; height: 200px; border: 2px dashed #ddd; border-radius: 8px; display: flex; align-items: center; justify-content: center; overflow: hidden; position: relative; background: #f8f9fa; }
        .image-preview-box img { width: 100%; height: 100%; object-fit: cover; }
        
        /* Curriculum Styles */
        .syllabus-item { background: #fff; border: 1px solid #eee; margin-bottom: 10px; border-radius: 6px; }
        .syllabus-header { padding: 10px 15px; background: #fcfcfc; cursor: move; display: flex; justify-content: space-between; align-items: center; }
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
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="#" method="POST" enctype="multipart/form-data">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Edit Course</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb small text-muted mb-0">
                            <li class="breadcrumb-item"><a href="admin-courses.php" class="text-decoration-none text-muted">Courses</a></li>
                            <li class="breadcrumb-item active">Edit: <?php echo htmlspecialchars($course['title']); ?></li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2">
                    <a href="admin-course-view.php?id=<?php echo $course['id']; ?>" class="btn btn-outline-secondary fw-bold">
                        <i class="fas fa-eye me-2"></i> View Details
                    </a>
                    <button type="submit" class="btn btn-success fw-bold px-4">
                        <i class="fas fa-save me-2"></i> Save Changes
                    </button>
                </div>
            </div>

            <div class="row g-4">
                
                <div class="col-lg-8">
                    
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">Basic Information</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Course Title</label>
                                <input type="text" name="title" class="form-control form-control-lg" value="<?php echo htmlspecialchars($course['title']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Short Description</label>
                                <textarea name="short_description" class="form-control" rows="2"><?php echo htmlspecialchars($course['short_description']); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">Course Details</div>
                        <div class="card-body">
                            <label class="form-label fw-bold">About Course</label>
                            <div class="editor-toolbar">
                                <button type="button" class="btn btn-sm btn-light border" id="btn-bold"><i class="fas fa-bold"></i></button>
                                <button type="button" class="btn btn-sm btn-light border" id="btn-italic"><i class="fas fa-italic"></i></button>
                                <button type="button" class="btn btn-sm btn-light border" id="btn-list"><i class="fas fa-list-ul"></i></button>
                                <button type="button" class="btn btn-sm btn-light border" id="btn-link"><i class="fas fa-link"></i></button>
                            </div>
                            <!-- Visual Editor -->
                            <div class="editor-content" id="editor-visual" contenteditable="true"><?php echo $course['description']; ?></div>
                            <!-- Hidden Input for Form Submission -->
                            <textarea name="description" class="form-control editor-textarea" rows="8" id="course-description"><?php echo htmlspecialchars($course['description']); ?></textarea>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>Course Curriculum</span>
                            <button type="button" class="btn btn-sm btn-outline-success" onclick="addSection()"><i class="fas fa-plus me-1"></i> Add Section</button>
                        </div>
                        <div class="card-body bg-light" id="syllabus-container">
                            
                            <?php foreach($curriculum as $secIndex => $section): ?>
                            <div class="syllabus-item" data-id="<?php echo $section['id']; ?>">
                                <div class="syllabus-header">
                                    <div class="d-flex align-items-center flex-grow-1">
                                        <i class="fas fa-grip-lines text-muted me-2"></i>
                                        <input type="text" name="sections[<?php echo $section['id']; ?>][title]" class="form-control form-control-sm fw-bold border-0 bg-transparent" value="<?php echo htmlspecialchars($section['title']); ?>" placeholder="Section Title">
                                    </div>
                                    <div class="ms-2">
                                        <button type="button" class="btn btn-sm text-danger" onclick="removeSection(this)"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                                <div class="p-3 bg-white border-top lessons-container">
                                    
                                    <?php foreach($section['lessons'] as $lessIndex => $lesson): ?>
                                    <div class="d-flex align-items-center mb-2 lesson-item">
                                        <i class="fas fa-play-circle text-muted me-2"></i>
                                        <input type="text" name="sections[<?php echo $section['id']; ?>][lessons][<?php echo $lesson['id']; ?>][title]" class="form-control form-control-sm me-2" value="<?php echo htmlspecialchars($lesson['title']); ?>" placeholder="Lesson Title">
                                        <input type="text" name="sections[<?php echo $section['id']; ?>][lessons][<?php echo $lesson['id']; ?>][url]" class="form-control form-control-sm flex-grow-1" value="<?php echo htmlspecialchars($lesson['video_url']); ?>" placeholder="Video URL">
                                        <button type="button" class="btn btn-sm text-danger ms-2" onclick="removeLesson(this)"><i class="fas fa-trash"></i></button>
                                    </div>
                                    <?php endforeach; ?>

                                    <button type="button" class="btn btn-sm btn-link text-decoration-none text-success p-0 mt-2" onclick="addLesson(this)">+ Add Lesson</button>
                                </div>
                            </div>
                            <?php endforeach; ?>

                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">Publish</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label small text-muted">Status</label>
                                <select name="status" class="form-select">
                                    <option value="draft" <?php echo ($course['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                    <option value="active" <?php echo ($course['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="private" <?php echo ($course['status'] == 'private') ? 'selected' : ''; ?>>Private</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">Course Media</div>
                        <div class="card-body text-center">
                            <div class="image-preview-box mb-3" id="imagePreview">
                                <img src="<?php echo htmlspecialchars($course['thumbnail_url']); ?>" alt="Preview">
                            </div>
                            <label class="form-label small text-muted text-start w-100">Thumbnail URL</label>
                            <input type="text" name="thumbnail_url" class="form-control form-control-sm mb-2" id="imageUrlInput" value="<?php echo htmlspecialchars($course['thumbnail_url']); ?>" placeholder="https://...">
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">Settings</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Category</label>
                                <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($course['category']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Level</label>
                                <select name="level" class="form-select">
                                    <option <?php echo ($course['level'] == 'Beginner') ? 'selected' : ''; ?>>Beginner</option>
                                    <option <?php echo ($course['level'] == 'Intermediate') ? 'selected' : ''; ?>>Intermediate</option>
                                    <option <?php echo ($course['level'] == 'Advanced') ? 'selected' : ''; ?>>Advanced</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Image Preview Logic
        document.getElementById('imageUrlInput').addEventListener('input', function(e) {
            const url = e.target.value;
            const previewBox = document.getElementById('imagePreview');
            let img = previewBox.querySelector('img');
            if (!img) {
                img = document.createElement('img');
                previewBox.appendChild(img);
            }
            img.src = url || 'https://via.placeholder.com/300x200?text=Preview';
        });

        // Dynamic Curriculum Logic
        function addSection() {
            const container = document.getElementById('syllabus-container');
            const sectionId = Date.now();
            
            const sectionHTML = `
                <div class="syllabus-item" data-id="${sectionId}">
                    <div class="syllabus-header">
                        <div class="d-flex align-items-center flex-grow-1">
                            <i class="fas fa-grip-lines text-muted me-2"></i>
                            <input type="text" name="sections[${sectionId}][title]" class="form-control form-control-sm fw-bold border-0 bg-transparent" placeholder="New Section Title">
                        </div>
                        <div class="ms-2">
                            <button type="button" class="btn btn-sm text-danger" onclick="removeSection(this)"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="p-3 bg-white border-top lessons-container">
                        <button type="button" class="btn btn-sm btn-link text-decoration-none text-success p-0 mt-2" onclick="addLesson(this)">+ Add Lesson</button>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', sectionHTML);
        }

        function removeSection(btn) {
            if(confirm('Delete this section?')) {
                btn.closest('.syllabus-item').remove();
            }
        }

        function addLesson(btn) {
            const lessonsContainer = btn.closest('.lessons-container');
            const sectionItem = btn.closest('.syllabus-item');
            const sectionId = sectionItem.getAttribute('data-id') || 0;
            const lessonId = Date.now();

            const lessonHTML = `
                <div class="d-flex align-items-center mb-2 lesson-item">
                    <i class="fas fa-play-circle text-muted me-2"></i>
                    <input type="text" name="sections[${sectionId}][lessons][${lessonId}][title]" class="form-control form-control-sm me-2" placeholder="Lesson Title">
                    <input type="text" name="sections[${sectionId}][lessons][${lessonId}][url]" class="form-control form-control-sm flex-grow-1" placeholder="Video URL">
                    <button type="button" class="btn btn-sm text-danger ms-2" onclick="removeLesson(this)"><i class="fas fa-trash"></i></button>
                </div>
            `;
            btn.insertAdjacentHTML('beforebegin', lessonHTML);
        }

        function removeLesson(btn) {
            btn.closest('.lesson-item').remove();
        }

        // WYSIWYG Editor Logic
        const editorVisual = document.getElementById('editor-visual');
        const textarea = document.getElementById('course-description');
        
        editorVisual.addEventListener('input', function() {
            textarea.value = editorVisual.innerHTML;
        });

        function formatDoc(cmd, value = null) {
            if (value) {
                document.execCommand(cmd, false, value);
            } else {
                document.execCommand(cmd);
            }
            editorVisual.focus();
        }

        const buttons = document.querySelectorAll('.editor-toolbar button');
        buttons.forEach(btn => {
            btn.addEventListener('mousedown', (e) => { e.preventDefault(); });
        });

        document.getElementById('btn-bold').addEventListener('click', () => formatDoc('bold'));
        document.getElementById('btn-italic').addEventListener('click', () => formatDoc('italic'));
        document.getElementById('btn-list').addEventListener('click', () => formatDoc('insertUnorderedList'));
        document.getElementById('btn-link').addEventListener('click', () => {
            const url = prompt('Enter URL:');
            if(url) formatDoc('createLink', url);
        });
    </script>
</body>
</html>