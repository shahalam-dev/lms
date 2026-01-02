<?php
session_start();
require_once 'db.php';

$error = '';
$success = '';

if (isset($_GET['success']) && $_GET['success'] == 'created') {
    $success = "Account created successfully! Please log in.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login Success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                $_SESSION['admin_logged_in'] = true;
                header("Location: admin-courses.php");
            } else {
                header("Location: student-courses.php");
            }
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KidLearn</title>
    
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
            background-color: var(--bg-cream);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: white;
            width: 1000px;
            max-width: 95%;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            display: flex;
            min-height: 600px;
        }

        /* Left Side - Image */
        .login-image {
            flex: 1;
            background: url('https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&q=80&w=1000') center/cover no-repeat;
            position: relative;
            display: none; /* Hidden on mobile */
        }
        .image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
            padding: 40px;
            color: white;
        }

        /* Right Side - Form */
        .login-form-section {
            flex: 1;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-logo {
            color: var(--primary-green);
            font-size: 1.8rem;
            font-weight: 800;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 10px;
        }



        .form-control {
            padding: 12px;
            border-radius: 8px;
            background-color: #fcfcfc;
            border: 1px solid #eee;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: var(--primary-green);
            background-color: white;
        }

        .btn-login {
            background-color: var(--primary-green);
            color: white;
            padding: 12px;
            border-radius: 50px;
            font-weight: 700;
            border: none;
            width: 100%;
            transition: 0.3s;
        }
        .btn-login:hover {
            background-color: #146c43;
            transform: translateY(-2px);
        }

        @media (min-width: 992px) {
            .login-image { display: block; }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-image">
            <div class="image-overlay">
                <h3 class="fw-bold">Welcome Back!</h3>
                <p class="mb-0 text-white-50">Continue your learning journey with our interactive courses.</p>
            </div>
        </div>

        <div class="login-form-section">
            <div class="mb-4">
                <a href="index.php" class="brand-logo"><i class="fas fa-h-square me-2"></i>Hikmah</a>
                <h2 class="fw-bold text-dark">Log In</h2>
                <p class="text-muted">Don't have an account? <a href="signup.php" class="text-success fw-bold text-decoration-none">Sign Up</a></p>
                <?php if ($error): ?>
                    <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success py-2 small"><?php echo $success; ?></div>
                <?php endif; ?>
            </div>

            <form action="login.php" method="POST"> <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="kid@example.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label small fw-bold text-muted">Password</label>
                        <a href="#" class="small text-success text-decoration-none">Forgot?</a>
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" class="form-control" id="password" placeholder="Min. 8 characters" required style="border-right: none;">
                        <span class="input-group-text bg-white border-start-0" style="border-color: #eee;">
                            <i class="far fa-eye text-muted cursor-pointer" id="togglePassword" style="cursor: pointer;"></i>
                        </span>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="remember">
                    <label class="form-check-label small text-muted" for="remember">
                        Keep me logged in
                    </label>
                </div>

                <button type="submit" class="btn btn-login">Log In</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password Toggle Script
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>