<?php
// MOCK DATA: Courses the student has bought
$my_courses = [
    [
        "id" => 101,
        "title" => "Learning Arabic for Beginners",
        "thumbnail" => "https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&q=80&w=400",
        "total_lessons" => 24,
        "completed_lessons" => 12,
        "progress" => 50, // 50%
        "last_viewed" => "Alphabet Basics",
        "instructor" => "Sheikh Ahmed"
    ],
    [
        "id" => 104,
        "title" => "Quran Recitation Level 1",
        "thumbnail" => "https://images.unsplash.com/photo-1584819762605-0205eeeb3343?auto=format&fit=crop&q=80&w=400",
        "total_lessons" => 10,
        "completed_lessons" => 1,
        "progress" => 10,
        "last_viewed" => "Intro to Tajweed",
        "instructor" => "Sheikh Ahmed"
    ],
    [
        "id" => 102,
        "title" => "Islamic History",
        "thumbnail" => "https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&q=80&w=400",
        "total_lessons" => 15,
        "completed_lessons" => 15,
        "progress" => 100, // Completed
        "last_viewed" => "Final Exam",
        "instructor" => "Dr. Sarah"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Learning - Hikmah</title>
    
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

        /* Navbar (Simplified for Student Area) */
        .navbar-brand { font-weight: 800; color: var(--primary-green) !important; font-size: 1.5rem; }
        .nav-link { font-weight: 600; color: #555; }
        .nav-link.active { color: var(--primary-green); }

        /* Dashboard Header */
        .dashboard-header {
            background-color: var(--dark-navy);
            color: white;
            padding: 40px 0 80px 0; /* Extra padding bottom for overlap */
            margin-bottom: -50px;
        }

        /* Course Progress Card */
        .course-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            height: 100%;
        }
        .course-card:hover { transform: translateY(-5px); }
        
        .card-img-wrapper {
            position: relative;
            height: 160px;
            overflow: hidden;
        }
        .card-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .play-overlay {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: 0.3s;
        }
        .course-card:hover .play-overlay { opacity: 1; }

        .progress { height: 6px; border-radius: 10px; background-color: #e9ecef; margin-top: 15px; }
        
        .btn-start {
            border: 1px solid var(--primary-green);
            color: var(--primary-green);
            background: transparent;
            width: 100%;
            font-weight: 700;
            border-radius: 8px;
            padding: 8px;
            transition: 0.3s;
        }
        .btn-start:hover {
            background: var(--primary-green);
            color: white;
        }

        .stats-box {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-h-square me-2"></i>Hikmah</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active" href="student-dashboard.php">My Learning</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Wishlist</a></li>
                </ul>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="userMenu" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name=Kid+Student" class="rounded-circle me-2" width="35">
                        <span class="text-dark fw-bold small">Ahmed Ali</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><a class="dropdown-item" href="student-profile.php">My Profile</a></li>
                        <li><a class="dropdown-item" href="student-billing.php">Billing</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="index.php">Log Out</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="fw-bold mb-1">Welcome back, Ahmed! 👋</h2>
                    <p class="opacity-75 mb-0">You have completed <strong>12 lessons</strong> this week. Keep it up!</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <button class="btn btn-light text-primary fw-bold shadow-sm">
                        <i class="fas fa-bolt me-1"></i> Resume Learning
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-5" style="margin-top: 20px;">
        
        <div class="row g-3 mb-5 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="stats-box">
                    <h3 class="fw-bold text-success mb-0">3</h3>
                    <small class="text-muted">Courses Enrolled</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stats-box">
                    <h3 class="fw-bold text-primary mb-0">1</h3>
                    <small class="text-muted">Certificates</small>
                </div>
            </div>
        </div>

        <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active rounded-pill px-4 bg-success" data-bs-toggle="pill">All Courses</button>
            </li>
            <li class="nav-item ms-2">
                <button class="nav-link rounded-pill px-4 text-dark bg-white border" data-bs-toggle="pill">In Progress</button>
            </li>
            <li class="nav-item ms-2">
                <button class="nav-link rounded-pill px-4 text-dark bg-white border" data-bs-toggle="pill">Completed</button>
            </li>
        </ul>

        <div class="row g-4">
            <?php foreach($my_courses as $course): ?>
            <div class="col-md-6 col-lg-4">
                <div class="course-card d-flex flex-column">
                    <div class="card-img-wrapper">
                        <img src="<?php echo $course['thumbnail']; ?>" alt="Course">
                        <div class="play-overlay">
                            <a href="course-player.php?id=<?php echo $course['id']; ?>" class="btn btn-light rounded-circle shadow" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-play ms-1"></i>
                            </a>
                        </div>
                    </div>
                    <div class="p-4 flex-grow-1 d-flex flex-column">
                        <h6 class="fw-bold mb-2"><?php echo $course['title']; ?></h6>
                        <small class="text-muted d-block mb-3">By <?php echo $course['instructor']; ?></small>
                        
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-end small mb-1">
                                <span class="text-muted"><?php echo $course['progress']; ?>% Complete</span>
                                <span class="text-muted"><?php echo $course['completed_lessons']; ?>/<?php echo $course['total_lessons']; ?></span>
                            </div>
                            <div class="progress mb-3">
                                <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $course['progress']; ?>%"></div>
                            </div>
                            
                            <?php if($course['progress'] == 100): ?>
                                <button class="btn btn-outline-secondary w-100 fw-bold"><i class="fas fa-certificate me-2"></i> Get Certificate</button>
                            <?php elseif($course['progress'] > 0): ?>
                                <a href="course-player.php" class="btn btn-start d-block text-center text-decoration-none">Continue Lesson</a>
                            <?php else: ?>
                                <a href="course-player.php" class="btn btn-start d-block text-center text-decoration-none">Start Course</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>