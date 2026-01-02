<?php
require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = "Email already registered.";
        } else {
            // Insert new user
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, password, role) VALUES (?, ?, ?, ?, 'student')");
            if ($stmt->execute([$firstName, $lastName, $email, $hashedPassword])) {
                // Redirect to login page
                 header("Location: login.php?success=created");
                 exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - KidLearn</title>
    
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
            min-height: 100vh; /* Changed to min-height for scroll on mobile */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px; /* Added padding for smaller screens */
        }

        .login-container {
            background: white;
            width: 1000px;
            max-width: 100%;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            display: flex;
            min-height: 650px; /* Slightly taller for signup form */
        }

        /* Left Side - Image */
        .login-image {
            flex: 1;
            /* Different image for signup context (e.g. happy kid succeeding) */
            background: url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&q=80&w=1000') center/cover no-repeat;
            position: relative;
            display: none; /* Hidden on mobile */
        }
        .image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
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

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
            color: #999;
            font-size: 0.85rem;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #eee;
        }
        .divider span { padding: 0 10px; }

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

        .btn-signup {
            background-color: var(--primary-green);
            color: white;
            padding: 12px;
            border-radius: 50px;
            font-weight: 700;
            border: none;
            width: 100%;
            transition: 0.3s;
        }
        .btn-signup:hover {
            background-color: #146c43;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (min-width: 992px) {
            .login-image { display: block; }
        }
        @media (max-width: 576px) {
            .login-form-section { padding: 30px; }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-image">
            <div class="image-overlay">
                <h3 class="fw-bold">Start Learning Today!</h3>
                <p class="mb-0 text-white-50">Join thousands of kids exploring the world of knowledge.</p>
            </div>
        </div>

        <div class="login-form-section">
            <div class="mb-3">
                <a href="index.php" class="brand-logo"><i class="fas fa-h-square me-2"></i>Hikmah</a>
                <h2 class="fw-bold text-dark">Create Account</h2>
                <p class="text-muted">Already have an account? <a href="login.php" class="text-success fw-bold text-decoration-none">Log In</a></p>
                <?php if ($error): ?>
                    <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
                <?php endif; ?>
            </div>

            <form action="signup.php" method="POST"> <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold text-muted">First Name</label>
                        <input type="text" name="first_name" class="form-control" placeholder="Ahmed" required value="<?php echo isset($firstName) ? htmlspecialchars($firstName) : ''; ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold text-muted">Last Name</label>
                        <input type="text" name="last_name" class="form-control" placeholder="Ali" required value="<?php echo isset($lastName) ? htmlspecialchars($lastName) : ''; ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="parent@example.com" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                </div>
                
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" class="form-control" id="password" placeholder="Min. 8 characters" required style="border-right: none;">
                        <span class="input-group-text bg-white border-start-0" style="border-color: #eee;">
                            <i class="far fa-eye text-muted cursor-pointer" id="togglePassword" style="cursor: pointer;"></i>
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="terms" required>
                    <label class="form-check-label small text-muted" for="terms">
                        I agree to the <a href="#" class="text-decoration-none text-success">Terms of Service</a> & <a href="#" class="text-decoration-none text-success">Privacy Policy</a>
                    </label>
                </div>

                <button type="submit" class="btn-signup">Create Free Account</button>
            </form>

            <!-- <div class="divider"><span>OR SIGN UP WITH</span></div>

            <div class="d-flex justify-content-center gap-3">
                <button class="btn btn-outline-light border text-dark shadow-sm px-4">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg" width="20" alt="Google">
                </button>
                <button class="btn btn-outline-light border text-primary shadow-sm px-4">
                    <i class="fab fa-facebook fa-lg"></i>
                </button>
                <button class="btn btn-outline-light border text-dark shadow-sm px-4">
                    <i class="fab fa-apple fa-lg"></i>
                </button>
            </div> -->

        </div>
    </div>

    <script>
        // Password Toggle Script (Only for the first password field for simplicity)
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