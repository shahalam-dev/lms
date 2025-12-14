<?php
// MOCK DATA: Simulating fetching ONE course from the database
$course = [
    "title" => "Learning Arabic for Beginners",
    "category" => "Languages",
    "image" => "https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&q=80&w=1200", // Larger image
    "price" => 50.00,
    "old_price" => 120.00,
    "rating" => 4.8,
    "reviews" => 124,
    "desc" => "Familiarize children with the Quran through selected verses, stories, and lessons. This course is designed to build a strong foundation in the Arabic language.",
    "instructor" => "Sheikh Ahmed Al-Farsi",
    "instructor_img" => "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=100",
    "features" => [
        "age" => "3-5 Years",
        "time" => "8-10 PM",
        "seat" => "30 Kids",
        "lessons" => "24 Lessons",
        "duration" => "8 Weeks"
    ]
];

// Mock data for "Related Courses" (Reuse a slice of previous data)
$related_courses = [
    ["title" => "Islamic History", "price" => 60, "image" => "https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&q=80&w=400"],
    ["title" => "Drawing for Children", "price" => 80, "image" => "https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&q=80&w=400"],
    ["title" => "Quran Recitation", "price" => 50, "image" => "https://images.unsplash.com/photo-1584819762605-0205eeeb3343?auto=format&fit=crop&q=80&w=400"],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $course['title']; ?> - Hikmah</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-green: #198754;
            --dark-navy: #1B263B;
            --bg-cream: #FFF9F5;
            --text-grey: #6c757d;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: #fff;
            color: #333;
        }

        /* --- Reuse: Navbar --- */
        .navbar-brand { font-weight: 800; color: var(--primary-green) !important; font-size: 1.5rem; }
        .nav-link { font-weight: 600; color: #333; }
        .btn-create-account { background-color: var(--primary-green); color: white; border-radius: 50px; padding: 8px 25px; font-weight: 600; }

        /* --- Page Header --- */
        .page-header {
            background-color: var(--bg-cream);
            padding: 40px 0;
            margin-bottom: 40px;
        }
        .breadcrumb-item a { color: var(--primary-green); text-decoration: none; }
        .breadcrumb-item.active { color: var(--text-grey); }

        /* --- Main Content --- */
        .course-img-main {
            border-radius: 15px;
            width: 100%;
            height: 400px;
            object-fit: cover;
            margin-bottom: 30px;
        }

        .instructor-box {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        .instructor-box img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* Tabs custom style */
        .nav-tabs .nav-link {
            color: #555;
            font-weight: 700;
            border: none;
            border-bottom: 3px solid transparent;
        }
        .nav-tabs .nav-link.active {
            color: var(--primary-green);
            border-bottom: 3px solid var(--primary-green);
            background: none;
        }

        /* Syllabus Accordion */
        .accordion-button:not(.collapsed) {
            background-color: #e8f5e9; /* Light green tint */
            color: var(--primary-green);
        }
        .accordion-button:focus {
            box-shadow: none;
            border-color: rgba(25, 135, 84, 0.25);
        }

        /* --- Sidebar (Sticky) --- */
        .sidebar-card {
            border: 1px solid #eee;
            border-radius: 15px;
            padding: 30px;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            position: sticky;
            top: 100px; /* Sticks when scrolling */
        }
        .price-tag {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary-green);
        }
        .old-price {
            text-decoration: line-through;
            color: #999;
            font-size: 1.1rem;
        }
        .feature-list li {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: #555;
            font-size: 0.95rem;
        }
        .feature-list i {
            color: var(--primary-green);
            width: 25px;
        }
        .btn-buy-now {
            width: 100%;
            background-color: var(--primary-green);
            color: white;
            padding: 12px;
            border-radius: 50px;
            font-weight: 700;
            border: none;
            transition: 0.3s;
        }
        .btn-buy-now:hover {
            background-color: #146c43;
            transform: translateY(-2px);
        }

        /* --- Related Course Card (Mini Version) --- */
        .mini-card {
            border: 1px solid #eee;
            border-radius: 10px;
            overflow: hidden;
            transition: 0.3s;
        }
        .mini-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .mini-card img { height: 180px; width: 100%; object-fit: cover; }
        
        /* --- Footer (Reuse) --- */
        footer { background-color: var(--dark-navy); color: #aaa; padding-top: 60px; padding-bottom: 20px; margin-top: 80px; }
        footer h5 { color: white; }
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
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Store</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <a href="#" class="text-dark me-4"><i class="fas fa-shopping-cart fa-lg"></i></a>
                    <a href="#" class="btn btn-create-account">Create an account</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Courses</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $course['title']; ?></li>
                </ol>
            </nav>
            <h1 class="fw-bold display-5"><?php echo $course['title']; ?></h1>
            
            <div class="d-flex align-items-center gap-4 mt-3 text-muted">
                <div class="instructor-box mb-0">
                    <img src="<?php echo $course['instructor_img']; ?>" alt="Instructor">
                    <span>By <strong class="text-dark"><?php echo $course['instructor']; ?></strong></span>
                </div>
                <div><i class="fas fa-star text-warning"></i> <?php echo $course['rating']; ?> (<?php echo $course['reviews']; ?> Reviews)</div>
                <div><i class="fas fa-globe"></i> English</div>
            </div>
        </div>
    </div>

    <section class="container pb-5">
        <div class="row">
            
            <div class="col-lg-8">
                <img src="<?php echo $course['image']; ?>" class="course-img-main shadow-sm" alt="Course Image">

                <ul class="nav nav-tabs mb-4" id="courseTab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview">Overview</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="curriculum-tab" data-bs-toggle="tab" data-bs-target="#curriculum">Curriculum</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews">Reviews</button>
                    </li>
                </ul>

                <div class="tab-content" id="courseTabContent">
                    <div class="tab-pane fade show active" id="overview">
                        <h4 class="fw-bold mb-3">Course Description</h4>
                        <p class="text-secondary lh-lg mb-4"><?php echo $course['desc']; ?></p>
                        <p class="text-secondary lh-lg">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
                            Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                        </p>
                        
                        <h5 class="fw-bold mt-4 mb-3">What you'll learn</h5>
                        <div class="row g-3">
                            <div class="col-md-6"><i class="fas fa-check-circle text-success me-2"></i> Arabic Alphabet mastery</div>
                            <div class="col-md-6"><i class="fas fa-check-circle text-success me-2"></i> Basic Quranic vocabulary</div>
                            <div class="col-md-6"><i class="fas fa-check-circle text-success me-2"></i> Proper pronunciation (Tajweed)</div>
                            <div class="col-md-6"><i class="fas fa-check-circle text-success me-2"></i> Writing basic sentences</div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="curriculum">
                        <div class="accordion" id="accordionSyllabus">
                            <div class="accordion-item border-0 mb-2 shadow-sm rounded overflow-hidden">
                                <h2 class="accordion-header">
                                    <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#week1">
                                        Week 1: Introduction to Letters
                                    </button>
                                </h2>
                                <div id="week1" class="accordion-collapse collapse show" data-bs-parent="#accordionSyllabus">
                                    <div class="accordion-body">
                                        <ul class="list-unstyled mb-0">
                                            <li class="py-2 border-bottom"><i class="far fa-play-circle me-2 text-muted"></i> Lesson 1.1: Alif to Tha <span class="float-end badge bg-light text-dark">10 min</span></li>
                                            <li class="py-2"><i class="far fa-play-circle me-2 text-muted"></i> Lesson 1.2: Jim to Kha <span class="float-end badge bg-light text-dark">15 min</span></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item border-0 mb-2 shadow-sm rounded overflow-hidden">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#week2">
                                        Week 2: Vowels and Sounds
                                    </button>
                                </h2>
                                <div id="week2" class="accordion-collapse collapse" data-bs-parent="#accordionSyllabus">
                                    <div class="accordion-body">
                                        <ul class="list-unstyled mb-0">
                                            <li class="py-2"><i class="far fa-play-circle me-2 text-muted"></i> Lesson 2.1: Short Vowels <span class="float-end badge bg-light text-dark">20 min</span></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="reviews">
                        <div class="d-flex mb-4">
                            <div class="bg-light p-4 rounded text-center me-4">
                                <h1 class="fw-bold text-success mb-0">4.8</h1>
                                <small class="text-warning"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></small>
                                <div class="small text-muted mt-1">Course Rating</div>
                            </div>
                            <div>
                                <h5 class="fw-bold">Reviews</h5>
                                <div class="mb-2">
                                    <div class="d-flex justify-content-between">
                                        <strong class="small">Ahmed K.</strong>
                                        <small class="text-muted">2 days ago</small>
                                    </div>
                                    <p class="small text-muted">Great course for my kids! They loved the colors and the teacher.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sidebar-card">
                    <div class="d-flex align-items-end mb-3">
                        <span class="price-tag">$<?php echo $course['price']; ?></span>
                        <span class="old-price ms-3">$<?php echo $course['old_price']; ?></span>
                        <span class="badge bg-danger ms-auto mb-2">58% OFF</span>
                    </div>

                    <ul class="list-unstyled feature-list mt-4">
                        <li><span><i class="fas fa-user-friends"></i> Age Group</span> <strong><?php echo $course['features']['age']; ?></strong></li>
                        <li><span><i class="far fa-clock"></i> Time</span> <strong><?php echo $course['features']['time']; ?></strong></li>
                        <li><span><i class="fas fa-chair"></i> Capacity</span> <strong><?php echo $course['features']['seat']; ?></strong></li>
                        <li><span><i class="fas fa-book-open"></i> Lessons</span> <strong><?php echo $course['features']['lessons']; ?></strong></li>
                        <li><span><i class="fas fa-calendar-alt"></i> Duration</span> <strong><?php echo $course['features']['duration']; ?></strong></li>
                        <li><span><i class="fas fa-certificate"></i> Certificate</span> <strong>Yes</strong></li>
                    </ul>

                    <button class="btn btn-buy-now mb-3">Purchase Course</button>
                    <button class="btn btn-outline-dark w-100 rounded-pill fw-bold">Add to Wishlist</button>
                    
                    <div class="text-center mt-4">
                        <small class="text-muted d-block mb-2">Share this course:</small>
                        <a href="#" class="text-secondary mx-2"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-secondary mx-2"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-secondary mx-2"><i class="fab fa-whatsapp fa-lg"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-5 pt-5 border-top">
            <h3 class="fw-bold mb-4">Related Courses</h3>
            <div class="row g-4">
                <?php foreach($related_courses as $rc): ?>
                <div class="col-md-4">
                    <div class="mini-card bg-white">
                        <img src="<?php echo $rc['image']; ?>" alt="Related">
                        <div class="p-3">
                            <h6 class="fw-bold"><?php echo $rc['title']; ?></h6>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="text-success fw-bold">$<?php echo $rc['price']; ?></span>
                                <a href="#" class="text-dark small text-decoration-underline">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container text-center">
            <h4 class="fw-bold text-white mb-3">Kid Learn</h4>
            <p class="small">© 2024 Hikmah Education. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>