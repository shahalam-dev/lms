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

        .social-btn {
            border: 1px solid #ddd;
            background: white;
            color: #555;
            padding: 10px;
            border-radius: 8px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
            text-decoration: none;
            width: 100%;
            margin-bottom: 15px;
        }
        .social-btn:hover {
            background-color: #f8f9fa;
            border-color: #ccc;
            color: #333;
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
                <p class="text-muted">Don't have an account? <a href="#" class="text-success fw-bold text-decoration-none">Sign Up</a></p>
            </div>

            <div class="row g-2">
                <div class="col-6">
                    <a href="#" class="social-btn">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg" width="20" class="me-2" alt="Google"> Google
                    </a>
                </div>
                <div class="col-6">
                    <a href="#" class="social-btn">
                        <i class="fab fa-facebook text-primary fa-lg me-2"></i> Facebook
                    </a>
                </div>
            </div>

            <div class="divider"><span>OR WITH EMAIL</span></div>

            <form action="index.php" method="POST"> <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Email Address</label>
                    <input type="email" class="form-control" placeholder="kid@example.com" required>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label small fw-bold text-muted">Password</label>
                        <a href="#" class="small text-success text-decoration-none">Forgot?</a>
                    </div>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password" placeholder="Min. 8 characters" required style="border-right: none;">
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

                <button type="submit" class="btn