<?php
// MOCK DATA: Simulating fetching the specific course ID=101 from Database
$course = [
    'id' => 101,
    'title' => 'Learning Arabic for Beginners',
    'short_desc' => 'Familiarize children with the Quran through selected verses, stories, and lessons.',
    'description' => "This is a comprehensive course designed for children aged 5-10.\n\nIt covers the basics of the Arabic alphabet, simple vocabulary, and introduction to Tajweed rules.",
    'price' => 50.00,
    'category' => 'Languages',
    'level' => 'Beginner',
    'status' => 'active',
    'instructor_id' => 1, // Sheikh Ahmed
    'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&q=80&w=600',
    'syllabus' => [
        ['title' => 'Introduction to Alif', 'time' => '10:00'],
        ['title' => 'The Letter Baa', 'time' => '12:30'],
        ['title' => 'The Letter Taa', 'time' => '15:00']
    ]
];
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

        /* --- Form Styles --- */
        .card-header { background-color: white; border-bottom: 1px solid #f0f0f0; font-weight: 700; padding: 15px 20px; }
        
        /* Fake Toolbar */
        .editor-toolbar {
            border: 1px solid #ced4da;
            border-bottom: none;
            background: #f8f9fa;
            padding: 8px;
            border-radius: 5px 5px 0 0;
        }
        .editor-textarea { border-radius: 0 0 5px 5px; }

        /* Image Preview */
        .image-preview-box {
            width: 100%;
            height: 200px;
            border: 2px dashed #ddd;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            background: #f8f9fa;
        }
        .image-preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Syllabus Item */
        .syllabus-item {
            background: #fff;
            border: 1px solid #eee;
            margin-bottom: 10px;
            border-radius: 6px;
        }
        .syllabus-header {
            padding: 10px 15px;
            background: #fcfcfc;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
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
        <form action="#" method="POST" enctype="multipart/form-data">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Edit Course</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb small text-muted mb-0">
                            <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="admin-courses.php" class="text-decoration-none text-muted">Courses</a></li>
                            <li class="breadcrumb-item active"><?php echo $course['title']; ?></li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2">
                    <a href="course-detail.php?id=<?php echo $course['id']; ?>" target="_blank" class="btn btn-outline-primary fw-bold">
                        <i class="fas fa-external-link-alt me-2"></i> View Live
                    </a>
                    <button type="submit" class="btn btn-success fw-bold px-4">
                        <i class="fas fa-check-circle me-2"></i> Update Course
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
                                <input type="text" class="form-control form-control-lg" value="<?php echo $course['title']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Short Description</label>
                                <textarea class="form-control" rows="2"><?php echo $course['short_desc']; ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">Course Details</div>
                        <div class="card-body">
                            <label class="form-label fw-bold">About Course</label>
                            <div class="editor-toolbar">
                                <button type="button" class="btn btn-sm btn-light border"><i class="fas fa-bold"></i></button>
                                <button type="button" class="btn btn-sm btn-light border"><i class="fas fa-italic"></i></button>
                                <button type="button" class="btn btn-sm btn-light border"><i class="fas fa-list-ul"></i></button>
                                <button type="button" class="btn btn-sm btn-light border"><i class="fas fa-link"></i></button>
                            </div>
                            <textarea class="form-control editor-textarea" rows="8"><?php echo $course['description']; ?></textarea>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>Course Curriculum</span>
                            <button type="button" class="btn btn-sm btn-outline-success"><i class="fas fa-plus me-1"></i> Add Week</button>
                        </div>
                        <div class="card-body bg-light">
                            
                            <div class="syllabus-item">
                                <div class="syllabus-header">
                                    <span class="fw-bold"><i class="fas fa-grip-lines text-muted me-2"></i> Week 1: Introduction</span>
                                    <div>
                                        <button type="button" class="btn btn-sm text-primary"><i class="fas fa-pen"></i></button>
                                        <button type="button" class="btn btn-sm text-danger"><i class="fas fa-trash"></i></button>
                                    </div>
                                </div>
                                <div class="p-3 bg-white border-top">
                                    
                                    <?php foreach($course['syllabus'] as $lesson): ?>
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-play-circle text-muted me-2"></i>
                                        <input type="text" class="form-control form-control-sm me-2" value="<?php echo $lesson['title']; ?>">
                                        <input type="text" class="form-control form-control-sm" style="width: 80px;" value="<?php echo $lesson['time']; ?>">
                                        <button type="button" class="btn btn-sm text-danger ms-2"><i class="fas fa-times"></i></button>
                                    </div>
                                    <?php endforeach; ?>

                                    <button type="button" class="btn btn-sm btn-link text-decoration-none text-success p-0 mt-2">+ Add Lesson</button>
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
                                <select class="form-select">
                                    <option value="draft" <?php echo ($course['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                    <option value="active" <?php echo ($course['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="private" <?php echo ($course['status'] == 'private') ? 'selected' : ''; ?>>Private</option>
                                </select>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">Course Media</div>
                        <div class="card-body text-center">
                            <div class="image-preview-box mb-3" id="imagePreview">
                                <img src="<?php echo $course['image']; ?>" alt="Preview">
                            </div>
                            <input type="file" class="form-control form-control-sm" id="imageUpload" accept="image/*">
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">Settings</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Price ($)</label>
                                <input type="number" class="form-control" value="<?php echo $course['price']; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Category</label>
                                <select class="form-select">
                                    <option>Select...</option>
                                    <option <?php echo ($course['category'] == 'Languages') ? 'selected' : ''; ?>>Languages</option>
                                    <option <?php echo ($course['category'] == 'History') ? 'selected' : ''; ?>>History</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Level</label>
                                <select class="form-select">
                                    <option <?php echo ($course['level'] == 'Beginner') ? 'selected' : ''; ?>>Beginner</option>
                                    <option <?php echo ($course['level'] == 'Intermediate') ? 'selected' : ''; ?>>Intermediate</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Instructor</label>
                                <select class="form-select">
                                    <option value="1" <?php echo ($course['instructor_id'] == 1) ? 'selected' : ''; ?>>Sheikh Ahmed</option>
                                    <option value="2">Dr. Sarah</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="card border-danger shadow-sm mb-4">
                        <div class="card-header bg-danger text-white">Danger Zone</div>
                        <div class="card-body">
                            <p class="small text-muted mb-2">Once you delete a course, there is no going back. Please be certain.</p>
                            <button type="button" class="btn btn-outline-danger w-100 btn-sm fw-bold">
                                <i class="fas fa-trash-alt me-1"></i> Delete Course
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('imageUpload').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewBox = document.getElementById('imagePreview');
                    // Find or create img tag
                    let img = previewBox.querySelector('img');
                    if (!img) {
                        img = document.createElement('img');
                        previewBox.appendChild(img);
                    }
                    img.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>