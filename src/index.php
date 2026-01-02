<?php
session_start();
require_once 'db.php';

// Pagination Config
$limit = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Filter Config
$categoryFilter = isset($_GET['category']) ? trim($_GET['category']) : '';

// Fetch User's Enrollments
$enrolled_course_ids = [];
if (isset($_SESSION['user_id'])) {
    $stmtEnroll = $pdo->prepare("SELECT course_id FROM enrollments WHERE student_id = ?");
    $stmtEnroll->execute([$_SESSION['user_id']]);
    $enrolled_course_ids = $stmtEnroll->fetchAll(PDO::FETCH_COLUMN);
}

try {
    // 0. Fetch Categories
    $stmtCats = $pdo->prepare("SELECT DISTINCT category FROM courses WHERE status = 'active' AND category IS NOT NULL AND category != '' ORDER BY category ASC");
    $stmtCats->execute();
    $categories = $stmtCats->fetchAll(PDO::FETCH_COLUMN);

    // 1. Get Total Active Courses (with Filter)
    $countSql = "SELECT COUNT(*) FROM courses WHERE status = 'active'";
    $countParams = [];
    
    if ($categoryFilter) {
        $countSql .= " AND category = ?";
        $countParams[] = $categoryFilter;
    }
    
    $stmtCount = $pdo->prepare($countSql);
    $stmtCount->execute($countParams);
    $total_courses = $stmtCount->fetchColumn();
    $total_pages = ceil($total_courses / $limit);

    // 2. Fetch Requests Courses (with Filter)
    $sql = "SELECT * FROM courses WHERE status = 'active'";
    if ($categoryFilter) {
        $sql .= " AND category = :category";
    }
    $sql .= " ORDER BY created_at DESC LIMIT :limit OFFSET :offset";

    $stmt = $pdo->prepare($sql);
    
    if ($categoryFilter) {
        $stmt->bindValue(':category', $categoryFilter);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error loading courses: " . $e->getMessage());
}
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
        /* Price badge removed as per request/removal of price field */
        
        .card-body h5 {
            font-weight: 700;
            font-size: 1.1rem;
        }
        .card-desc {
            font-size: 0.85rem;
            color: #666;
            line-height: 1.5;
            height: 4.5em; /* Limit to ~3 lines visually */
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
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
            text-decoration: none;
            transition: 0.2s;
        }
        .pagination-area .btn-circle:hover {
            background-color: #eee;
            color: #333;
        }
        .pagination-area .btn-circle.active {
            background-color: var(--primary-green);
            color: white;
            border-color: var(--primary-green);
        }
        .pagination-area .btn-circle.disabled {
            opacity: 0.5;
            pointer-events: none;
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
                <!-- Navigation Links Removed as per request -->
                <div class="d-flex align-items-center ms-auto">
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="admin-courses.php" class="text-dark me-4 text-decoration-none" title="Dashboard">
                            <i class="fas fa-th-large fa-lg"></i>
                        </a>
                    <?php else: ?>
                        <a href="student-courses.php" class="text-dark me-4 text-decoration-none" title="My Courses">
                            <i class="fas fa-book-reader fa-lg"></i>
                        </a>
                    <?php endif; ?>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="logout.php" class="btn btn-outline-danger fw-bold">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-create-account">Login / Sign Up</a>
                    <?php endif; ?>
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
            <p class="text-muted mb-4">You can start learning these courses and get certified.</p>

            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="index.php" class="text-decoration-none">
                    <button class="filter-btn px-3 py-2 <?php echo empty($categoryFilter) ? 'active' : ''; ?>">All Courses</button>
                </a>
                
                <?php foreach($categories as $cat): ?>
                    <?php 
                        $isActive = ($categoryFilter === $cat) ? 'active' : ''; 
                        $url = "index.php?category=" . urlencode($cat);
                    ?>
                    <a href="<?php echo $url; ?>" class="text-decoration-none">
                        <button class="filter-btn px-3 py-2 <?php echo $isActive; ?>"><?php echo htmlspecialchars($cat); ?></button>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                
                <?php if (count($courses) > 0): ?>
                    <?php foreach($courses as $course): ?>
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
                                <p class="card-desc mb-4"><?php echo htmlspecialchars($course['short_description']); ?></p>
                                
                                <div class="row mb-4">
                                    <div class="col-4 border-end">
                                        <span class="meta-label">Level</span>
                                        <span class="meta-info"><?php echo htmlspecialchars($course['level']); ?></span>
                                    </div>
                                    <div class="col-4 border-end text-center">
                                        <span class="meta-label">Category</span>
                                        <span class="meta-info"><?php echo htmlspecialchars($course['category']); ?></span>
                                    </div>
                                    <div class="col-4 text-end">
                                        <span class="meta-label">Status</span>
                                        <span class="meta-info text-success">Active</span>
                                    </div>
                                </div>
                                
                                <hr class="text-muted opacity-25">
                                
                                <?php if (in_array($course['id'], $enrolled_course_ids)): ?>
                                    <button class="btn btn-secondary d-block w-100 text-center text-white cursor-default" disabled style="opacity: 0.8;">
                                        <i class="fas fa-check-circle me-2"></i> Enrolled
                                    </button>
                                <?php else: ?>
                                    <a href="enroll.php?id=<?php echo $course['id']; ?>" class="btn btn-purchase d-block text-center text-decoration-none">
                                        <i class="fas fa-user-plus me-2"></i> Enroll Now
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <h4 class="text-muted">No active courses found.</h4>
                        <p>Please come back later!</p>
                    </div>
                <?php endif; ?>

            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <div class="pagination-area text-center mt-5">
                
                <?php 
                    $catParam = $categoryFilter ? '&category=' . urlencode($categoryFilter) : '';
                ?>

                <!-- Prev -->
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?><?php echo $catParam; ?>" class="btn btn-circle"><i class="fas fa-arrow-left"></i></a>
                <?php else: ?>
                    <a href="#" class="btn btn-circle disabled"><i class="fas fa-arrow-left"></i></a>
                <?php endif; ?>

                <!-- Page Numbers -->
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?><?php echo $catParam; ?>" class="btn btn-circle <?php echo ($i == $page) ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>

                <!-- Next -->
                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo $page + 1; ?><?php echo $catParam; ?>" class="btn btn-circle"><i class="fas fa-arrow-right"></i></a>
                <?php else: ?>
                    <a href="#" class="btn btn-circle disabled"><i class="fas fa-arrow-right"></i></a>
                <?php endif; ?>

            </div>
            <?php endif; ?>

        </div>
    </section>

    <footer>
        <div class="container">
            <!-- <div class="row g-4">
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
            </div> -->
            <!-- <hr class="border-secondary mt-5"> -->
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