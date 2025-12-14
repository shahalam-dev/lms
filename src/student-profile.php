<?php
// MOCK DATA: Current User Info
$user = [
    "first_name" => "Ahmed",
    "last_name" => "Ali",
    "email" => "parent@example.com",
    "phone" => "+1 555 019 2834",
    "bio" => "Learning about Islamic history and Arabic language.",
    "avatar" => "https://ui-avatars.com/api/?name=Ahmed+Ali&background=198754&color=fff&size=150"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Hikmah</title>
    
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

        /* --- Navbar Reuse --- */
        .navbar-brand { font-weight: 800; color: var(--primary-green) !important; font-size: 1.5rem; }
        .nav-link { font-weight: 600; color: #555; }
        .nav-link.active { color: var(--primary-green); }

        /* --- Profile Page Layout --- */
        .settings-container {
            max-width: 1100px;
            margin: 40px auto;
        }

        /* Left Sidebar Nav */
        .settings-nav {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .settings-nav .nav-link {
            color: #555;
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
            border-radius: 0;
            display: flex;
            align-items: center;
            transition: 0.2s;
        }
        .settings-nav .nav-link:hover { background-color: #f9f9f9; }
        .settings-nav .nav-link.active {
            background-color: #e8f5e9;
            color: var(--primary-green);
            border-left: 4px solid var(--primary-green);
            font-weight: 700;
        }
        .settings-nav i { width: 25px; text-align: center; margin-right: 10px; }

        /* Right Content Card */
        .settings-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .avatar-upload {
            position: relative;
            width: 120px;
            height: 120px;
            margin-bottom: 20px;
        }
        .avatar-preview {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .avatar-edit-icon {
            position: absolute;
            bottom: 5px;
            right: 5px;
            width: 35px;
            height: 35px;
            background: var(--primary-green);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid white;
            transition: 0.2s;
        }
        .avatar-edit-icon:hover { background: #146c43; transform: scale(1.1); }
        .avatar-input { display: none; }

        .form-label { font-size: 0.9rem; font-weight: 700; color: #555; }
        .form-control:focus { border-color: var(--primary-green); box-shadow: 0 0 0 0.2rem rgba(25,135,84,0.15); }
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
                    <li class="nav-item"><a class="nav-link" href="student-wishlist.php">Wishlist</a></li>
                </ul>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" id="userMenu" data-bs-toggle="dropdown">
                        <img src="<?php echo $user['avatar']; ?>" class="rounded-circle me-2" width="35">
                        <span class="text-dark fw-bold small"><?php echo $user['first_name']; ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><a class="dropdown-item active" href="student-profile.php">My Profile</a></li>
                        <li><a class="dropdown-item" href="student-billing.php">Billing</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="index.php">Log Out</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container settings-container">
        <div class="row g-4">
            
            <div class="col-lg-3">
                <div class="nav flex-column nav-pills settings-nav" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link active" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button">
                        <i class="fas fa-user-circle"></i> Public Profile
                    </button>
                    <button class="nav-link" id="v-pills-security-tab" data-bs-toggle="pill" data-bs-target="#v-pills-security" type="button">
                        <i class="fas fa-lock"></i> Password & Security
                    </button>
                    <button class="nav-link" id="v-pills-notify-tab" data-bs-toggle="pill" data-bs-target="#v-pills-notify" type="button">
                        <i class="fas fa-bell"></i> Notifications
                    </button>
                    <button class="nav-link text-danger" id="v-pills-delete-tab" data-bs-toggle="pill" data-bs-target="#v-pills-delete" type="button">
                        <i class="fas fa-trash-alt"></i> Delete Account
                    </button>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="tab-content" id="v-pills-tabContent">
                    
                    <div class="tab-pane fade show active" id="v-pills-profile">
                        <div class="settings-card">
                            <h4 class="fw-bold mb-4">Edit Profile</h4>
                            
                            <div class="d-flex align-items-center mb-5">
                                <div class="avatar-upload me-4">
                                    <img src="<?php echo $user['avatar']; ?>" class="avatar-preview" id="avatarPreview">
                                    <label for="imageUpload" class="avatar-edit-icon">
                                        <i class="fas fa-camera small"></i>
                                    </label>
                                    <input type="file" id="imageUpload" class="avatar-input" accept="image/*">
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Profile Picture</h6>
                                    <p class="text-muted small mb-0">PNG, JPG no bigger than 2MB.</p>
                                </div>
                            </div>

                            <form>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">First Name</label>
                                        <input type="text" class="form-control" value="<?php echo $user['first_name']; ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" class="form-control" value="<?php echo $user['last_name']; ?>">
                                    </div>
                                </div>
                                
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" class="form-control bg-light" value="<?php echo $user['email']; ?>" readonly>
                                        <div class="form-text">Email cannot be changed via profile settings.</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone Number</label>
                                        <input type="text" class="form-control" value="<?php echo $user['phone']; ?>">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Bio / Headline</label>
                                    <textarea class="form-control" rows="3"><?php echo $user['bio']; ?></textarea>
                                </div>

                                <button type="submit" class="btn btn-success fw-bold px-4">Save Changes</button>
                            </form>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="v-pills-security">
                        <div class="settings-card">
                            <h4 class="fw-bold mb-4">Change Password</h4>
                            <form>
                                <div class="mb-3">
                                    <label class="form-label">Current Password</label>
                                    <input type="password" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" class="form-control">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Confirm New Password</label>
                                    <input type="password" class="form-control">
                                </div>
                                <button type="submit" class="btn btn-success fw-bold px-4">Update Password</button>
                            </form>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="v-pills-notify">
                        <div class="settings-card">
                            <h4 class="fw-bold mb-4">Notification Preferences</h4>
                            
                            <div class="list-group list-group-flush">
                                <div class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                                    <div>
                                        <h6 class="mb-1 fw-bold">Email Notifications</h6>
                                        <p class="text-muted small mb-0">Receive emails about new course announcements.</p>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" checked>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-bottom">
                                    <div>
                                        <h6 class="mb-1 fw-bold">Quiz Reminders</h6>
                                        <p class="text-muted small mb-0">Get reminded if you miss a deadline.</p>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" checked>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center py-3 px-0">
                                    <div>
                                        <h6 class="mb-1 fw-bold">Marketing & Offers</h6>
                                        <p class="text-muted small mb-0">Receive coupons and special discount offers.</p>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <button class="btn btn-success fw-bold px-4">Save Preferences</button>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="v-pills-delete">
                        <div class="settings-card border border-danger bg-danger bg-opacity-10">
                            <h4 class="fw-bold text-danger mb-3">Delete Account</h4>
                            <p class="text-dark">Once you delete your account, there is no going back. Please be certain.</p>
                            <ul>
                                <li>You will lose access to all enrolled courses.</li>
                                <li>All certificates and progress will be permanently deleted.</li>
                            </ul>
                            <div class="mt-4">
                                <button class="btn btn-danger fw-bold" onclick="confirm('Are you absolutely sure?')">I understand, delete my account</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('imageUpload').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('avatarPreview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>