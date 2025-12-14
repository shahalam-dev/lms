<?php
// MOCK DATA: A complex nested array representing the Course Structure
$course_title = "Learning Arabic for Beginners";
$sections = [
    [
        "id" => 1,
        "title" => "Week 1: The Basics",
        "items" => [
            ["type" => "video", "title" => "Introduction to the Course", "duration" => "05:30", "status" => "published"],
            ["type" => "file", "title" => "Download Alphabet Chart", "size" => "2.4 MB", "status" => "published"],
        ]
    ],
    [
        "id" => 2,
        "title" => "Week 2: Vowels and Pronunciation",
        "items" => [
            ["type" => "video", "title" => "Understanding Fatha, Kasra, Damma", "duration" => "12:15", "status" => "published"],
            ["type" => "quiz", "title" => "Quiz: Identify the Sounds", "questions" => "10 Qs", "status" => "draft"],
        ]
    ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Syllabus - Hikmah Admin</title>
    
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

        /* --- Syllabus Styles --- */
        .section-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background: #fff;
            margin-bottom: 20px;
            overflow: hidden;
        }
        
        .section-header {
            background-color: #f8f9fa;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e0e0e0;
            cursor: move; /* Suggests drag capability */
        }
        
        /* Lesson Items */
        .lesson-list { padding: 0; margin: 0; list-style: none; }
        
        .lesson-item {
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
            transition: background 0.2s;
        }
        .lesson-item:last-child { border-bottom: none; }
        .lesson-item:hover { background-color: #fcfcfc; }

        .drag-handle { color: #ccc; margin-right: 15px; cursor: grab; }
        .drag-handle:hover { color: #888; }

        /* Icon Types */
        .type-icon {
            width: 35px;
            height: 35px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 0.9rem;
        }
        .icon-video { background: #e3f2fd; color: #0d6efd; }
        .icon-file { background: #e9ecef; color: #495057; }
        .icon-quiz { background: #fff3cd; color: #ffc107; }

        /* Status Badge */
        .status-dot {
            height: 10px;
            width: 10px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 5px;
        }
        .status-published { background-color: var(--primary-green); }
        .status-draft { background-color: #aaa; }

        /* Modal Styles */
        .nav-pills .nav-link.active {
            background-color: var(--primary-green);
        }
        .nav-pills .nav-link { color: #555; }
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
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small text-muted mb-1">
                        <li class="breadcrumb-item"><a href="admin-courses.php" class="text-decoration-none text-muted">Courses</a></li>
                        <li class="breadcrumb-item active">Syllabus</li>
                    </ol>
                </nav>
                <h4 class="fw-bold mb-0">Content: <?php echo $course_title; ?></h4>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#addSectionModal">
                    <i class="fas fa-folder-plus me-2"></i> New Section
                </button>
                <button class="btn btn-success fw-bold">
                    <i class="fas fa-save me-2"></i> Save Changes
                </button>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-light border shadow-sm d-flex align-items-center justify-content-between">
                    <div class="d-flex gap-4">
                        <span><i class="fas fa-layer-group text-primary me-2"></i> <strong>2</strong> Sections</span>
                        <span><i class="fas fa-video text-success me-2"></i> <strong>2</strong> Videos</span>
                        <span><i class="fas fa-question-circle text-warning me-2"></i> <strong>1</strong> Quiz</span>
                    </div>
                    <div>
                        <span class="text-muted small me-2">Total Duration:</span>
                        <strong>17 mins</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="syllabus-container">
            
            <?php foreach($sections as $section): ?>
            <div class="section-card shadow-sm">
                <div class="section-header">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-grip-lines me-3 text-muted" style="cursor: move;"></i>
                        <span class="fw-bold text-dark"><?php echo $section['title']; ?></span>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-secondary" title="Edit Section"><i class="fas fa-pen"></i></button>
                        <button class="btn btn-sm btn-outline-danger" title="Delete Section"><i class="fas fa-trash-alt"></i></button>
                        <button class="btn btn-sm btn-outline-success fw-bold" data-bs-toggle="modal" data-bs-target="#addLessonModal">
                            <i class="fas fa-plus me-1"></i> Add Content
                        </button>
                    </div>
                </div>

                <ul class="lesson-list">
                    <?php foreach($section['items'] as $item): ?>
                    <li class="lesson-item">
                        <i class="fas fa-grip-vertical drag-handle"></i>
                        
                        <?php if($item['type'] == 'video'): ?>
                            <div class="type-icon icon-video"><i class="fas fa-play"></i></div>
                        <?php elseif($item['type'] == 'quiz'): ?>
                            <div class="type-icon icon-quiz"><i class="fas fa-question"></i></div>
                        <?php else: ?>
                            <div class="type-icon icon-file"><i class="fas fa-file-alt"></i></div>
                        <?php endif; ?>

                        <div class="flex-grow-1">
                            <div class="fw-bold text-dark"><?php echo $item['title']; ?></div>
                            <small class="text-muted">
                                <?php 
                                    if(isset($item['duration'])) echo $item['duration'];
                                    if(isset($item['size'])) echo $item['size'];
                                    if(isset($item['questions'])) echo $item['questions'];
                                ?>
                            </small>
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <div class="small text-muted">
                                <?php if($item['status'] == 'published'): ?>
                                    <span class="status-dot status-published"></span> Published
                                <?php else: ?>
                                    <span class="status-dot status-draft"></span> Draft
                                <?php endif; ?>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v text-muted"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="#">Edit</a></li>
                                    <li><a class="dropdown-item" href="#">Preview</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="#">Delete</a></li>
                                </ul>
                            </div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>

        </div>
        </div>

    <div class="modal fade" id="addLessonModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Add New Content</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    
                    <ul class="nav nav-pills mb-3 justify-content-center bg-light p-2 rounded" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active rounded-pill px-4" id="pills-video-tab" data-bs-toggle="pill" data-bs-target="#pills-video" type="button">Video</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-pill px-4" id="pills-quiz-tab" data-bs-toggle="pill" data-bs-target="#pills-quiz" type="button">Quiz</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-pill px-4" id="pills-file-tab" data-bs-toggle="pill" data-bs-target="#pills-file" type="button">File / PDF</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="pills-tabContent">
                        
                        <div class="tab-pane fade show active" id="pills-video">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Lesson Title</label>
                                <input type="text" class="form-control" placeholder="e.g. Introduction to Alif">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Video Source</label>
                                <select class="form-select mb-2">
                                    <option>Upload Video (MP4)</option>
                                    <option>YouTube / Vimeo Link</option>
                                    <option>Vimeo</option>
                                </select>
                                <input type="text" class="form-control" placeholder="Paste URL here...">
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Duration</label>
                                    <input type="text" class="form-control" placeholder="00:00">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Preview</label>
                                    <div class="form-check form-switch mt-2">
                                        <input class="form-check-input" type="checkbox" id="freePreview">
                                        <label class="form-check-label" for="freePreview">Free for guests</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="pills-quiz">
                            <div class="text-center py-5 border dashed rounded">
                                <i class="fas fa-tools fa-2x text-muted mb-3"></i>
                                <p>Quiz Builder would load here.</p>
                                <button class="btn btn-outline-primary btn-sm">Launch Quiz Builder</button>
                            </div>
                        </div>
                        
                        <div class="tab-pane fade" id="pills-file">
                             <div class="mb-3">
                                <label class="form-label fw-bold">File Title</label>
                                <input type="text" class="form-control" placeholder="e.g. Course Workbook">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Upload File</label>
                                <input type="file" class="form-control">
                                <div class="form-text">PDF, DOCX, ZIP supported. Max 50MB.</div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success fw-bold">Add to Syllabus</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>