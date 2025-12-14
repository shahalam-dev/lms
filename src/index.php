<?php
// MOCK DATA: Simulating a database of courses
$courses = [
    [
        "title" => "Learning Arabic",
        "image" => "https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&q=80&w=400",
        "price" => 50,
        "desc" => "Familiarize children with the Quran through selected verses, stories, and lessons about...",
        "color" => "success" // Used for button variation if needed
    ],
    [
        "title" => "Drawing for Children",
        "image" => "https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&q=80&w=400",
        "price" => 80,
        "desc" => "Familiarize children with art through selected paintings, drawing, and lessons about...",
        "color" => "success"
    ],
    [
        "title" => "Quran Recitation",
        "image" => "https://images.unsplash.com/photo-1584819762605-0205eeeb3343?auto=format&fit=crop&q=80&w=400",
        "price" => 50,
        "desc" => "Familiarize children with the Quran through selected verses, stories, and lessons about...",
        "color" => "success"
    ],
    [
        "title" => "Arabic Letter Writing",
        "image" => "https://images.unsplash.com/photo-1507914372915-492546993ca7?auto=format&fit=crop&q=80&w=400",
        "price" => 90,
        "desc" => "Familiarize children with the Quran through selected verses, stories, and lessons about...",
        "color" => "success"
    ],
    [
        "title" => "Islamic History",
        "image" => "https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&q=80&w=400",
        "price" => 60,
        "desc" => "Familiarize children with history through selected verses, stories, and lessons about...",
        "color" => "success"
    ],
    [
        "title" => "Islamic Science",
        "image" => "https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&q=80&w=400",
        "price" => 50,
        "desc" => "Familiarize children with science through selected verses, stories, and lessons about...",
        "color" => "success"
    ],
];
// Duplicate array to fill the grid like the screenshot
$all_courses = array_merge($courses, $courses); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hikmah - Our Courses</title>
    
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
            background-color: #fff;
        }

        /* Navbar */
        .navbar-brand {
            font-weight: 800;
            color: var(--primary-green) !important;
            font-size: 1.5rem;
        }
        .nav-link {
            font-weight: 600;
            color: #333;
        }
        .btn-create-account {
            background-color: var(--primary-green);
            color: white;
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 600;
        }

        /* Hero Section */
        .hero-section {
            background-color: var(--bg-cream);
            padding: 60px 0 30px 0;
            position: relative;
        }
        .filter-btn {
            border: 1px solid #ddd;
            background: white;
            color: #555;
            border-radius: 5px;
            margin: 5px;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        .filter-btn.active, .filter-btn:hover {
            background-color: var(--primary-green);
            color: white;
            border-color: var(--primary-green);
        }
        .deco-icon {
            position: absolute;
            opacity: 0.8;
        }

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
            height: 200px;
            overflow: hidden;
        }
        .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .price-badge {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background-color: var(--primary-green);
            color: white;
            padding: 5px 12px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 0.9rem;
        }
        .card-body h5 {
            font-weight: 700;
            font-size: 1.1rem;
        }
        .card-desc {
            font-size: 0.85rem;
            color: #666;
            line-height: 1.5;
        }
        .meta-info {
            font-size: 0.75rem;
            color: #555;
            font-weight: 700;
        }
        .meta-label {
            display: block;
            font-weight: 400;
            color: #888;
            font-size: 0.7rem;
            margin-bottom: 2px;
        }
        .btn-purchase {
            border: 1px solid #ddd;
            color: #333;
            width: 100%;
            border-radius: 8px;
            padding: 8px;
            font-weight: 600;
            background: transparent;
            transition: all 0.3s;
        }
        .course-card:hover .btn-purchase {
            background-color: var(--primary-green);
            color: white;
            border-color: var(--primary-green);
        }

        /* Pagination */
        .pagination-area .btn-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid #ddd;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #555;
            margin: 0 5px;
        }
        .pagination-area .btn-circle.active {
            background-color: var(--primary-green);
            color: white;
            border-color: var(--primary-green);
        }

        /* Footer */
        footer {
            background-color: var(--dark-navy);
            color: #aaa;
            padding-top: 60px;
            padding-bottom: 20px;
            margin-top: 60px;
        }
        footer h5 {
            color: white;
            font-weight: 700;
            margin-bottom: 20px;
        }
        footer ul {
            padding-left: 0;
            list-style: none;
        }
        footer ul li {
            margin-bottom: 10px;
        }
        footer a {
            color: #aaa;
            text-decoration: none;
            font-size: 0.9rem;
        }
        footer a:hover {
            color: white;
        }
        .footer-brand {
            color: var(--primary-green);
            font-weight: 800;
            font-size: 1.5rem;
            display: block;
            margin-bottom: 15px;
        }
        .subscribe-form .form-control {
            background: rgba(255,255,255,0.1);
            border: none;
            color: white;
        }
        .subscribe-form .btn {
            background: var(--primary-green);
            color: white;
        }
        .social-icons a {
            width: 35px;
            height: 35px;
            background: rgba(255,255,255,0.1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-right: 5px;
            transition: 0.3s;
        }
        .social-icons a:hover {
            background: var(--primary-green);
            color: white;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-h-square me-2"></i>Hikmah</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Courses <i class="fas fa-chevron-down ms-1" style="font-size:10px;"></i></a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Store</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Components</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <a href="#" class="text-dark me-4 position-relative">
                        <i class="fas fa-shopping-cart fa-lg"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success" style="font-size: 0.6rem;">0</span>
                    </a>
                    <a href="#" class="btn btn-create-account">Create an account</a>
                </div>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <i class="fas fa-star text-warning fa-2x"></i>
                <i class="fas fa-heart text-danger fa-2x"></i>
                <i class="fas fa-cloud text-info fa-2x"></i>
            </div>

            <h2 class="fw-bold mb-2">Our Courses</h2>
            <p class="text-muted mb-4">You can start learning these courses and get certified within a days.</p>

            <div class="d-flex flex-wrap gap-2 mb-4">
                <button class="filter-btn active px-3 py-2">All Courses</button>
                <button class="filter-btn px-3 py-2">Learning Arabic</button>
                <button class="filter-btn px-3 py-2">Islamic Science</button>
                <button class="filter-btn px-3 py-2">Quranic Adventures</button>
                <button class="filter-btn px-3 py-2">Life of Prophets</button>
                <button class="filter-btn px-3 py-2">Islamic History</button>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <?php foreach($all_courses as $index => $course): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="course-card">
                        <div class="card-img-top-wrapper">
                            <img src="<?php echo $course['image']; ?>" class="card-img-top" alt="<?php echo $course['title']; ?>">
                            <span class="price-badge">$<?php echo $course['price']; ?></span>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title mb-2"><?php echo $course['title']; ?></h5>
                            <p class="card-desc mb-4"><?php echo $course['desc']; ?></p>
                            
                            <div class="row mb-4">
                                <div class="col-4 border-end">
                                    <span class="meta-label">Age</span>
                                    <span class="meta-info">3-5 Years</span>
                                </div>
                                <div class="col-4 border-end text-center">
                                    <span class="meta-label">Time</span>
                                    <span class="meta-info">8-10 PM</span>
                                </div>
                                <div class="col-4 text-end">
                                    <span class="meta-label">Capacity</span>
                                    <span class="meta-info">30 Kids</span>
                                </div>
                            </div>
                            
                            <hr class="text-muted opacity-25">
                            
                            <button class="btn btn-purchase">
                                <i class="fas fa-shopping-cart me-2"></i> Purchase Course
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="pagination-area text-center mt-5">
                <a href="#" class="btn btn-circle"><i class="fas fa-arrow-left"></i></a>
                <span class="mx-3 fw-bold text-muted">1 / 15</span>
                <a href="#" class="btn btn-circle active"><i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <span class="footer-brand">Kid Learn</span>
                    <p class="small">KidLearn is an innovative and engaging educational platform designed to make learning fun and accessible for children.</p>
                    <div class="social-icons mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5>Useful Links</h5>
                    <ul>
                        <li><a href="#">Kids School</a></li>
                        <li><a href="#">About Kidz School</a></li>
                        <li><a href="#">Kids Store</a></li>
                        <li><a href="#">Kidz Daycare</a></li>
                        <li><a href="#">Photo Gallery</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5>Our Company</h5>
                    <ul>
                        <li><a href="#">About us</a></li>
                        <li><a href="#">Media</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Contact us</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5>Subscribe News</h5>
                    <form class="subscribe-form mt-3 position-relative">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Email address">
                            <button class="btn" type="button"><i class="fas fa-paper-plane"></i></button>
                        </div>
                    </form>
                    <div class="mt-4">
                        <p class="mb-1"><i class="fas fa-envelope me-2 text-success"></i> kidlearn@gmail.com</p>
                        <p><i class="fas fa-phone me-2 text-success"></i> +123 4567 890</p>
                    </div>
                </div>
            </div>
            <hr class="border-secondary mt-5">
            <div class="d-flex justify-content-between text-muted small flex-wrap">
                <span>© 2024 KidLearn | Powered by ArtBits</span>
                <div>
                    <a href="#" class="me-3">Privacy</a>
                    <a href="#">Terms & Conditions</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>