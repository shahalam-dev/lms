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
        .main-content { margin-left: var(--sidebar-width); padding: 30px; }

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
                                <input type="text" class="form-control form-control-lg" placeholder="e.g. Learning Arabic for Kids" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Short Description</label>
                                <textarea class="form-control" rows="2" placeholder="A brief summary for the course card..."></textarea>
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
                            <textarea class="form-control editor-textarea" rows="8" placeholder="Write the full course description here..."></textarea>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span>Course Curriculum</span>
                            <button type="button" class="btn btn-sm btn-outline-success"><i class="fas fa-plus me-1"></i> Add Section</button>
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
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-play-circle text-muted me-2"></i>
                                        <input type="text" class="form-control form-control-sm me-2" value="Alphabet Basics">
                                        <input type="text" class="form-control form-control-sm" style="width: 80px;" placeholder="10:00">
                                    </div>
                                    <button type="button" class="btn btn-sm btn-link text-decoration-none text-success p-0 mt-1">+ Add Lesson</button>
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
                                <span class="text-muted small"><i class="fas fa-image fa-2x mb-2 d-block"></i> Upload Image</span>
                                <img src="" alt="Preview">
                            </div>

                            <input type="file" class="form-control form-control-sm" id="imageUpload" accept="image/*">
                            <div class="form-text small">Rec. size: 1200x800 px</div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header">Settings</div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Price ($)</label>
                                <input type="number" class="form-control" placeholder="0.00">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Category</label>
                                <select class="form-select">
                                    <option>Select...</option>
                                    <option>Languages</option>
                                    <option>History</option>
                                    <option>Quran</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Level</label>
                                <select class="form-select">
                                    <option>Beginner</option>
                                    <option>Intermediate</option>
                                    <option>Advanced</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Instructor</label>
                                <select class="form-select">
                                    <option>Sheikh Ahmed</option>
                                    <option>Dr. Sarah</option>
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
        document.getElementById('imageUpload').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const previewBox = document.getElementById('imagePreview');
                    const img = previewBox.querySelector('img');
                    const span = previewBox.querySelector('span');
                    
                    img.src = e.target.result;
                    img.style.display = 'block';
                    span.style.display = 'none';
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>