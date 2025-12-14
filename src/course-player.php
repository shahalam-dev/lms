<?php
// MOCK DATA: Simulating the current course and syllabus state
$course_title = "Learning Arabic for Beginners";
$current_lesson_id = 102; // Simulating the active lesson

$sections = [
    [
        "title" => "Week 1: The Basics",
        "items" => [
            ["id" => 101, "type" => "video", "title" => "Welcome to the Course", "duration" => "02:30", "status" => "completed"],
            ["id" => 102, "type" => "video", "title" => "The Letter Alif", "duration" => "10:15", "status" => "current"],
            ["id" => 103, "type" => "file",  "title" => "Download Workbook (PDF)", "duration" => "2.5 MB", "status" => "locked"],
        ]
    ],
    [
        "title" => "Week 2: Vowels",
        "items" => [
            ["id" => 104, "type" => "video", "title" => "Short Vowels (Harakat)", "duration" => "15:00", "status" => "locked"],
            ["id" => 105, "type" => "quiz",  "title" => "Quiz: Match the Sounds", "duration" => "10 Qs", "status" => "locked"],
        ]
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Player - Hikmah</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-green: #198754;
            --dark-navy: #1B263B;
            --sidebar-width: 350px;
            --header-height: 70px;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fa;
            overflow: hidden; /* Prevent body scroll, handle inside containers */
        }

        /* --- Header --- */
        .player-header {
            height: var(--header-height);
            background-color: var(--dark-navy);
            color: white;
            display: flex;
            align-items: center;
            padding: 0 20px;
            justify-content: space-between;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1030;
        }
        .back-link {
            color: #ccc;
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.2s;
        }
        .back-link:hover { color: white; }
        
        .progress-circle {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--primary-green);
            font-size: 0.75rem;
            font-weight: bold;
        }

        /* --- Layout Grid --- */
        .player-wrapper {
            display: flex;
            margin-top: var(--header-height);
            height: calc(100vh - var(--header-height));
        }

        /* --- Left Sidebar (Syllabus) --- */
        .course-sidebar {
            width: var(--sidebar-width);
            background: white;
            border-right: 1px solid #e0e0e0;
            overflow-y: auto;
            flex-shrink: 0;
        }

        .accordion-button {
            background-color: #f8f9fa;
            color: var(--dark-navy);
            font-weight: 700;
            font-size: 0.95rem;
            box-shadow: none !important;
        }
        .accordion-button:not(.collapsed) {
            background-color: #f0f0f0;
            color: var(--primary-green);
        }

        .lesson-item {
            display: flex;
            align-items: flex-start; /* Align to top for multiline titles */
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
            color: #333;
        }
        .lesson-item:hover { background-color: #f9f9f9; }
        
        .lesson-item.active {
            background-color: #e8f5e9; /* Light green tint */
            border-left: 4px solid var(--primary-green);
        }

        .lesson-check {
            margin-right: 12px;
            margin-top: 3px;
            color: #ccc;
        }
        .lesson-item.completed .lesson-check { color: var(--primary-green); }
        
        .lesson-meta {
            font-size: 0.75rem;
            color: #888;
            margin-top: 3px;
            display: block;
        }

        /* --- Main Content (Video) --- */
        .course-content {
            flex-grow: 1;
            overflow-y: auto;
            background-color: #fff;
            display: flex;
            flex-direction: column;
        }

        .video-container {
            background: black;
            width: 100%;
        }

        .content-body {
            padding: 30px;
            max-width: 900px;
            margin: 0 auto;
            width: 100%;
        }

        /* Navigation Buttons */
        .nav-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .btn-complete {
            background-color: var(--primary-green);
            color: white;
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 700;
            border: none;
            transition: 0.3s;
        }
        .btn-complete:hover {
            background-color: #146c43;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(25, 135, 84, 0.3);
        }

        /* Tabs */
        .nav-tabs .nav-link {
            color: #666;
            border: none;
            font-weight: 600;
            padding-bottom: 10px;
        }
        .nav-tabs .nav-link.active {
            color: var(--primary-green);
            border-bottom: 2px solid var(--primary-green);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .player-wrapper { flex-direction: column; }
            .course-sidebar { 
                width: 100%; 
                height: auto; 
                max-height: 300px; 
                order: 2; /* Move below video on mobile */
            }
            .course-content { order: 1; height: auto; }
            body { overflow: auto; }
            .player-header { position: relative; }
            .player-wrapper { margin-top: 0; height: auto; }
        }
    </style>
</head>
<body>

    <header class="player-header">
        <div class="d-flex align-items-center">
            <a href="student-dashboard.php" class="back-link me-3">
                <i class="fas fa-chevron-left"></i> Back
            </a>
            <div class="border-start border-secondary ps-3 ms-2 d-none d-md-block">
                <h6 class="mb-0 fw-bold"><?php echo $course_title; ?></h6>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center d-none d-sm-flex">
                <span class="small text-white-50 me-2">Your Progress</span>
                <div class="progress-circle">15%</div>
            </div>
            <a href="#" class="text-white text-decoration-none"><i class="fas fa-user-circle fa-lg"></i></a>
        </div>
    </header>

    <div class="player-wrapper">
        
        <aside class="course-sidebar">
            <div class="accordion accordion-flush" id="syllabusAccordion">
                
                <?php foreach($sections as $index => $section): ?>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button <?php echo ($index !== 0) ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#section-<?php echo $index; ?>">
                            <?php echo $section['title']; ?>
                        </button>
                    </h2>
                    <div id="section-<?php echo $index; ?>" class="accordion-collapse collapse <?php echo ($index === 0) ? 'show' : ''; ?>" data-bs-parent="#syllabusAccordion">
                        <div class="accordion-body p-0">
                            
                            <?php foreach($section['items'] as $item): ?>
                            <a href="#" class="lesson-item <?php echo ($item['status'] == 'current') ? 'active' : ''; ?> <?php echo ($item['status'] == 'completed') ? 'completed' : ''; ?>">
                                
                                <div class="lesson-check">
                                    <?php if($item['status'] == 'completed'): ?>
                                        <i class="fas fa-check-circle"></i>
                                    <?php elseif($item['status'] == 'current'): ?>
                                        <i class="far fa-circle"></i>
                                    <?php else: ?>
                                        <i class="fas fa-lock small text-muted"></i>
                                    <?php endif; ?>
                                </div>

                                <div>
                                    <span class="d-block small fw-bold"><?php echo $item['title']; ?></span>
                                    <span class="lesson-meta">
                                        <i class="<?php echo ($item['type'] == 'video') ? 'far fa-play-circle' : 'far fa-file-alt'; ?> me-1"></i> 
                                        <?php echo $item['duration']; ?>
                                    </span>
                                </div>
                            </a>
                            <?php endforeach; ?>

                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

            </div>
        </aside>

        <main class="course-content">
            
            <div class="video-container">
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/S2C1tQ9wXbQ?rel=0&modestbranding=1" title="YouTube video" allowfullscreen></iframe>
                </div>
            </div>

            <div class="content-body">
                <h3 class="fw-bold mb-3">1.2 The Letter Alif</h3>
                
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <button class="btn btn-outline-secondary btn-sm"><i class="fas fa-thumbs-up me-1"></i> Like</button>
                    <button class="btn btn-complete">Mark as Complete <i class="fas fa-check ms-2"></i></button>
                </div>

                <ul class="nav nav-tabs mb-4" id="lessonTab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#overview">Overview</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#resources">Resources</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#qa">Q&A</button>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane fade show active" id="overview">
                        <h5 class="fw-bold">About this lesson</h5>
                        <p class="text-muted lh-lg">
                            In this lesson, we will learn the very first letter of the Arabic Alphabet: Alif. 
                            We will discuss its shape, how it is written, and the sound it makes when accompanied by different vowels.
                        </p>
                        <div class="alert alert-info border-0 d-flex align-items-center">
                            <i class="fas fa-lightbulb fa-2x me-3 text-primary"></i>
                            <div>
                                <strong>Pro Tip:</strong> Practice writing the letter Alif 10 times in your workbook before moving to the next video.
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="resources">
                        <div class="list-group">
                            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-file-pdf text-danger me-2"></i> Writing Practice Sheet.pdf</div>
                                <i class="fas fa-download text-muted"></i>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                <div><i class="fas fa-file-audio text-warning me-2"></i> Alif Audio Pronunciation.mp3</div>
                                <i class="fas fa-download text-muted"></i>
                            </a>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="qa">
                        <div class="mb-4">
                            <textarea class="form-control" rows="2" placeholder="Ask a question about this lesson..."></textarea>
                            <button class="btn btn-primary btn-sm mt-2">Post Question</button>
                        </div>
                        <div class="d-flex mb-3">
                            <img src="https://ui-avatars.com/api/?name=Ali+H" class="rounded-circle me-2" width="40">
                            <div>
                                <h6 class="fw-bold mb-0 small">Ali H.</h6>
                                <p class="small text-muted mb-0">Does Alif always make the 'aa' sound?</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="nav-controls">
                    <button class="btn btn-outline-dark"><i class="fas fa-arrow-left me-2"></i> Previous Lesson</button>
                    <button class="btn btn-outline-dark">Next Lesson <i class="fas fa-arrow-right ms-2"></i></button>
                </div>

            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>