<?php
session_start();
require_once 'db.php';

// Ensure admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-login.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $short_desc = trim($_POST['short_description']);
    $description = trim($_POST['description']);
    $thumbnail = trim($_POST['thumbnail_url']);
    $status = $_POST['status'];
    $category = $_POST['category'];
    $level = $_POST['level'];
    
    // We assume the current logged in admin is the instructor for now, 
    // or we could add an instructor selection field if needed. 
    // For now, let's use the session user_id.
    $instructor_id = $_SESSION['user_id'];

    if (empty($title)) {
        $error = "Course title is required.";
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Insert Course
            $stmt = $pdo->prepare("INSERT INTO courses (title, short_description, description, thumbnail_url, status, category, level, instructor_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $short_desc, $description, $thumbnail, $status, $category, $level, $instructor_id]);
            $course_id = $pdo->lastInsertId();

            // 2. Insert Sections & Lessons
            if (isset($_POST['sections']) && is_array($_POST['sections'])) {
                $secOrder = 0;
                foreach ($_POST['sections'] as $sectionData) {
                    $secTitle = $sectionData['title'];
                    
                    // Insert Section
                    $stmtSec = $pdo->prepare("INSERT INTO course_sections (course_id, title, order_index) VALUES (?, ?, ?)");
                    $stmtSec->execute([$course_id, $secTitle, $secOrder++]);
                    $section_id = $pdo->lastInsertId();

                    // Insert Lessons
                    if (isset($sectionData['lessons']) && is_array($sectionData['lessons'])) {
                        $lessOrder = 0;
                        foreach ($sectionData['lessons'] as $lessonData) {
                            $lessTitle = $lessonData['title'];
                            $lessUrl = $lessonData['url'];

                            $stmtLess = $pdo->prepare("INSERT INTO course_lessons (section_id, title, video_url, order_index) VALUES (?, ?, ?, ?)");
                            $stmtLess->execute([$section_id, $lessTitle, $lessUrl, $lessOrder++]);
                        }
                    }
                }
            }

            $pdo->commit();
            header("Location: admin-courses.php?success=created");
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Error creating course: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Course - Hikmah Admin</title>
    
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
        .main-content { margin-left: var(--sidebar-width); padding: 20px; }

        /* --- Custom Form Styles --- */
        .card-header { background-color: white; border-bottom: 1px solid #f0f0f0; font-weight: 700; padding: 15px 20px; }
        
        /* Fake WYSIWYG Editor Toolbar */
        .editor-toolbar {
            border: 1px solid #ced4da;
            border-bottom: none;
            background: #f8f9fa;
            padding: 8px;
            border-radius: 5px 5px 0 0;
        }
        .editor-textarea {
            border-radius: 0 0 5px 5px;
            display: none; /* Hide the actual textarea */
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

        /* Image Upload Preview */
        .image-preview-box {
            width: 100%;
            height: 200px;
            border: 2px dashed #ddd;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #aaa;
            background-size: cover;
            background-position: center;
            margin-bottom: 15px;
            position: relative;
            overflow: hidden;
        }
        .image-preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        /* Curriculum Builder */
        .syllabus-item {
            background: #fff;
            border: 1px solid #eee;
            margin-bottom: 10px;
            border-radius: 6px;
        }
        .syllabus-header {
            padding: 10px 15px;
            background: #fcfcfc;
            cursor: move;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
        <form action="#" method="POST" enctype="multipart/form-data">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Add New Course</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb small text-muted mb-0">
                            <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="admin-courses.php" class="text-decoration-none text-muted">Courses</a></li>
                            <li class="breadcrumb-item active">Add New</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <a href="admin-courses.php" class="btn btn-outline-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-success fw-bold px-4"><i class="fas fa-save me-2"></i> Save Course</button>
                </div>
            </div>

            <div class="row g-4">
                
                <div class="col-lg-8">
                    
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">Basic Information</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Course Title</label>
                                <input type="text" name="title" class="form-control form-control-lg" placeholder="e.g. Learning Arabic for Kids" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Short Description</label>
                                <textarea name="short_description" class="form-control" rows="2" placeholder="A brief summary for the course card..."></textarea>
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
                            <div class="editor-content" id="editor-visual" contenteditable="true"></div>
                            <!-- Hidden Input for Form Submission -->
                            <textarea name="description" class="form-control editor-textarea" rows="8" id="course-description"></textarea>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>Course Curriculum</span>
                            <button type="button" class="btn btn-sm btn-outline-success" id="btn-add-section"><i class="fas fa-plus me-1"></i> Add Section</button>
                        </div>
                        <div class="card-body bg-light" id="curriculum-container">
                            
                            <div class="syllabus-item">
                                <div class="syllabus-header">
                                    <div class="d-flex align-items-center flex-grow-1">
                                        <i class="fas fa-grip-lines text-muted me-2"></i>
                                        <input type="text" name="sections[0][title]" class="form-control form-control-sm fw-bold border-0 bg-transparent shadow-none p-0" value="Introduction" placeholder="Section Name">
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-sm text-danger" onclick="removeSection(this)"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                                <div class="p-3 bg-white border-top lessons-container">
                                    <div class="d-flex align-items-center mb-2 lesson-item">
                                        <i class="fas fa-play-circle text-muted me-2"></i>
                                        <input type="text" name="sections[0][lessons][0][title]" class="form-control form-control-sm me-2" value="Alphabet Basics" placeholder="Lesson Title">
                                        <input type="text" name="sections[0][lessons][0][url]" class="form-control form-control-sm flex-grow-1" placeholder="Video URL (e.g. YouTube, Vimeo)">
                                        <button type="button" class="btn btn-sm text-danger ms-2" onclick="removeLesson(this)"><i class="fas fa-trash"></i></button>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-link text-decoration-none text-success p-0 mt-1" onclick="addLesson(this)">+ Add Lesson</button>
                                </div>
                            </div>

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
                                    <option value="draft">Draft</option>
                                    <option value="active" selected>Active</option>
                                    <option value="private">Private</option>
                                </select>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Save & Preview</button>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">Course Media</div>
                        <div class="card-body text-center">
                            <label class="form-label small text-muted w-100 text-start">Thumbnail Image</label>
                            
                            <div class="image-preview-box" id="imagePreview">
                                <span class="text-muted small"><i class="fas fa-image fa-2x mb-2 d-block"></i> Paste Image URL</span>
                                <img src="" alt="Preview">
                            </div>

                            <input type="text" name="thumbnail_url" class="form-control form-control-sm" id="imageUpload" placeholder="https://example.com/image.jpg">
                            <div class="form-text small">Rec. size: 1200x800 px</div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">Settings</div>
                        <div class="card-body">

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Category</label>
                                <input type="text" name="category" class="form-control" placeholder="e.g. Languages, Science, etc." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Level</label>
                                <select name="level" class="form-select">
                                    <option value="Beginner">Beginner</option>
                                    <option value="Intermediate">Intermediate</option>
                                    <option value="Advanced">Advanced</option>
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
        document.getElementById('imageUpload').addEventListener('input', function(event) {
            const url = event.target.value;
            const previewBox = document.getElementById('imagePreview');
            const img = previewBox.querySelector('img');
            const span = previewBox.querySelector('span');
            
            if (url) {
                img.src = url;
                img.style.display = 'block';
                span.style.display = 'none';
            } else {
                img.style.display = 'none';
                span.style.display = 'block';
            }
        });

        // Curriculum Builder Logic
        const container = document.getElementById('curriculum-container');
        const btnAddSection = document.getElementById('btn-add-section');

        btnAddSection.addEventListener('click', function() {
            const sectionId = Date.now(); // Simple unique ID
            const sectionHTML = `
                <div class="syllabus-item" data-id="${sectionId}">
                    <div class="syllabus-header">
                        <div class="d-flex align-items-center flex-grow-1">
                            <i class="fas fa-grip-lines text-muted me-2"></i>
                            <input type="text" name="sections[${sectionId}][title]" class="form-control form-control-sm fw-bold border-0 bg-transparent shadow-none p-0" placeholder="Section Name">
                        </div>
                        <div>
                            <button type="button" class="btn btn-sm text-danger" onclick="removeSection(this)"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="p-3 bg-white border-top lessons-container">
                        <div class="d-flex align-items-center mb-2 lesson-item">
                            <i class="fas fa-play-circle text-muted me-2"></i>
                            <input type="text" name="sections[${sectionId}][lessons][0][title]" class="form-control form-control-sm me-2" placeholder="Lesson Title">
                            <input type="text" name="sections[${sectionId}][lessons][0][url]" class="form-control form-control-sm flex-grow-1" placeholder="Video URL (e.g. YouTube, Vimeo)">
                            <button type="button" class="btn btn-sm text-danger ms-2" onclick="removeLesson(this)"><i class="fas fa-trash"></i></button>
                        </div>
                        <button type="button" class="btn btn-sm btn-link text-decoration-none text-success p-0 mt-1" onclick="addLesson(this)">+ Add Lesson</button>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', sectionHTML);
        });

        function removeSection(btn) {
            if(confirm('Are you sure you want to delete this section?')) {
                btn.closest('.syllabus-item').remove();
            }
        }

        function addLesson(btn) {
            const lessonsContainer = btn.closest('.lessons-container');
            // Try to find the section ID from the parent syllabus-item
            const sectionItem = btn.closest('.syllabus-item');
            
            // If not found (static), use 0
            const sectionId = sectionItem.getAttribute('data-id') || 0;
            const lessonId = Date.now();

            const lessonHTML = `
                <div class="d-flex align-items-center mb-2 lesson-item">
                    <i class="fas fa-play-circle text-muted me-2"></i>
                    <input type="text" name="sections[${sectionId}][lessons][${lessonId}][title]" class="form-control form-control-sm me-2" placeholder="Lesson Title">
                    <input type="text" name="sections[${sectionId}][lessons][${lessonId}][url]" class="form-control form-control-sm flex-grow-1" placeholder="Video URL (e.g. YouTube, Vimeo)">
                    <button type="button" class="btn btn-sm text-danger ms-2" onclick="removeLesson(this)"><i class="fas fa-trash"></i></button>
                </div>
            `;
            btn.insertAdjacentHTML('beforebegin', lessonHTML);
        }

        function removeLesson(btn) {
            btn.closest('.lesson-item').remove();
        }

        // Rich Text Editor Logic
        const editorVisual = document.getElementById('editor-visual');
        const textarea = document.getElementById('course-description');
        
        // Sync visual editor content to hidden textarea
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

        // Prevent buttons from taking focus (so selection persists)
        const buttons = document.querySelectorAll('.editor-toolbar button');
        buttons.forEach(btn => {
            btn.addEventListener('mousedown', (e) => {
                e.preventDefault();
            });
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