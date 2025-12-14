<?php
// MOCK LOGIC: Simulate sending the email
$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    // In a real app, you would check DB and send email here
    $message = "We have sent a password reset link to <strong>" . htmlspecialchars($email) . "</strong>. Please check your inbox.";
    $messageType = "success";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Hikmah</title>
    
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            background: white;
            width: 100%;
            max-width: 450px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
            padding: 40px;
            text-align: center;
        }

        .icon-circle {
            width: 80px;
            height: 80px;
            background-color: #e8f5e9; /* Light green tint */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px auto;
            color: var(--primary-green);
            font-size: 2rem;
        }

        .brand-logo {
            color: var(--primary-green);
            font-size: 1.5rem;
            font-weight: 800;
            text-decoration: none;
            display: block;
            margin-bottom: 30px;
        }

        .form-control {
            padding: 12px 15px;
            border-radius: 8px;
            background-color: #fcfcfc;
            border: 1px solid #eee;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: var(--primary-green);
            background-color: white;
        }

        .btn-reset {
            background-color: var(--primary-green);
            color: white;
            padding: 12px;
            border-radius: 50px;
            font-weight: 700;
            border: none;
            width: 100%;
            transition: 0.3s;
            margin-top: 15px;
        }
        .btn-reset:hover {
            background-color: #146c43;
            transform: translateY(-2px);
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #6c757d;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .back-link:hover {
            color: var(--primary-green);
        }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="text-center mb-3 d-md-none">
            <a href="index.php" class="brand-logo mb-0"><i class="fas fa-h-square me-2"></i>Hikmah</a>
        </div>

        <div class="auth-card">
            <div class="icon-circle">
                <i class="fas fa-lock"></i>
            </div>

            <h3 class="fw-bold text-dark mb-2">Forgot Password?</h3>
            <p class="text-muted small mb-4">No worries! Enter your email address below and we will send you a link to reset your password.</p>

            <?php if($message): ?>
                <div class="alert alert-success small text-start" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?php echo $message; ?>
                </div>
            <?php else: ?>

                <form method="POST" action="">
                    <div class="text-start mb-3">
                        <label class="form-label small fw-bold text-muted">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="parent@example.com" required>
                    </div>

                    <button type="submit" class="btn-reset">Send Reset Link</button>
                </form>

            <?php endif; ?>

            <a href="login.php" class="back-link">
                <i class="fas fa-arrow-left me-2"></i> Back to Log In
            </a>
        </div>
        
        <div class="text-center mt-4">
            <a href="index.php" class="text-muted text-decoration-none small mx-2">Home</a>
            <span class="text-muted small">•</span>
            <a href="#" class="text-muted text-decoration-none small mx-2">Support</a>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>