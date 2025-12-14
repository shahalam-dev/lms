<?php
// MOCK DATA: Courses saved in the wishlist
$wishlist_items = [
    [
        "id" => 105,
        "title" => "Islamic Science for Kids",
        "image" => "https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&q=80&w=400",
        "price" => 50.00,
        "rating" => 4.9,
        "reviews" => 85,
        "instructor" => "Dr. Sarah",
        "category" => "Science"
    ],
    [
        "id" => 106,
        "title" => "Prophet Stories: Nuh (AS)",
        "image" => "https://images.unsplash.com/photo-1519817650390-64a93db51149?auto=format&fit=crop&q=80&w=400",
        "price" => 25.00,
        "rating" => 5.0,
        "reviews" => 42,
        "instructor" => "Sheikh Ahmed",
        "category" => "History"
    ],
    [
        "id" => 107,
        "title" => "Arabic Calligraphy Basics",
        "image" => "https://images.unsplash.com/photo-1507914372915-492546993ca7?auto=format&fit=crop&q=80&w=400",
        "price" => 90.00,
        "rating" => 4.7,
        "reviews" => 120,
        "instructor" => "Ustadh Ali",
        "category" => "Arts"
    ],
    [
        "id" => 108,
        "title" => "Memorizing Juz Amma",
        "image" => "https://images.unsplash.com/photo-1609599006353-e629aaabfeae?auto=format&fit=crop&q=80&w=400",
        "price" => 45.00,
        "rating" => 4.8,
        "reviews" => 200,
        "instructor" => "Sheikh Ahmed",
        "category" => "Quran"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - Hikmah</title>
    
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

        /* Navbar Reuse */
        .navbar-brand { font-weight: 800; color: var(--primary-green) !important; font-size: 1.5rem; }
        .nav-link { font-weight: 600; color: #555; }
        .nav-link.active { color: var(--primary-green); }

        /* Page Title */
        .page-header {
            background: white;
            padding: 40px 0;
            border-bottom: 1px solid #eee;
        }

        /* Wishlist Card */
        .wishlist-card {
            border: 1px solid #eee;
            border-radius: 12px;
            background: white;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
            height: 100%;
        }
        .wishlist-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }

        .card-img-top {
            height: 180px;
            object-fit: cover;
        }
        
        .btn-remove {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: rgba(255,255,255,0.9);
            color: #dc3545;
            border: 1px solid #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
            cursor: pointer;
            z-index: 10;
        }
        .btn-remove:hover {
            background: #dc3545;
            color: white;
        }

        .category-badge {
            font-size: 0.75rem;
            color: #888;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .price-tag {
            font-weight: 800;
            color: var(--primary-green);
            font-size: 1.2rem;
        }

        .btn-add-cart {
            width: 100%;
            border: 1px solid var(--primary-green);
            color: var(--primary-green);
            background: white;
            font-weight: 700;
            padding: 8px;
            border-radius: 6px;
            transition: 0.3s;
        }
        .btn-add-cart:hover {
            background: var(--primary-green);
            color: white;
        }

        /* Empty State Styles */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }
        .empty-icon {
            font-size: 5rem;
            color: #dee2e6;
            margin-bottom: 20px;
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
                    <li class="nav-item"><a class="nav-link" href="student-dashboard.php">My Learning</a></li>
                    <li class="nav-item"><a class="nav-link active" href="student-wishlist.php">Wishlist</a></li>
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

    <div class="page-header">
        <div class="container">
            <h2 class="fw-bold mb-0">My Wishlist</h2>
            <p class="text-muted mb-0"><?php echo count($wishlist_items); ?> items saved for later</p>
        </div>
    </div>

    <div class="container py-5">
        
        <?php if (!empty($wishlist_items)): ?>
            
            <div class="row g-4">
                <?php foreach($wishlist_items as $item): ?>
                <div class="col-md-6 col-lg-3">
                    <div class="wishlist-card d-flex flex-column">
                        
                        <button class="btn-remove" title="Remove from wishlist" onclick="confirm('Remove this course from wishlist?')">
                            <i class="fas fa-times"></i>
                        </button>

                        <a href="course-detail.php?id=<?php echo $item['id']; ?>">
                            <img src="<?php echo $item['image']; ?>" class="card-img-top" alt="Course">
                        </a>

                        <div class="p-3 flex-grow-1 d-flex flex-column">
                            <span class="category-badge mb-1"><?php echo $item['category']; ?></span>
                            <h6 class="fw-bold mb-2 text-dark">
                                <a href="course-detail.php" class="text-decoration-none text-dark"><?php echo $item['title']; ?></a>
                            </h6>
                            <small class="text-muted mb-2">By <?php echo $item['instructor']; ?></small>
                            
                            <div class="mb-3">
                                <span class="text-warning small"><i class="fas fa-star"></i> <?php echo $item['rating']; ?></span>
                                <span class="text-muted small ms-1">(<?php echo $item['reviews']; ?>)</span>
                            </div>

                            <div class="mt-auto d-flex align-items-center justify-content-between">
                                <span class="price-tag">$<?php echo number_format($item['price'], 2); ?></span>
                            </div>
                            
                            <div class="mt-3">
                                <button class="btn-add-cart">
                                    <i class="fas fa-shopping-cart me-1"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        <?php else: ?>

            <div class="empty-state">
                <i class="far fa-heart empty-icon"></i>
                <h4 class="fw-bold text-dark">Your wishlist is empty</h4>
                <p class="text-muted mb-4">You haven't saved any courses yet. Explore our catalog to find something you like!</p>
                <a href="index.php" class="btn btn-success fw-bold px-4 py-2 rounded-pill">
                    Browse Courses
                </a>
            </div>

        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>