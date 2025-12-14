<?php
// MOCK DATA: Simulating the course added to cart
$course = [
    "title" => "Learning Arabic for Beginners",
    "image" => "https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&q=80&w=200",
    "price" => 50.00,
    "discount" => 5.00, // Simulating a coupon or discount
    "tax" => 2.50
];

$total = $course['price'] - $course['discount'] + $course['tax'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Hikmah</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-green: #198754;
            --dark-navy: #1B263B;
            --bg-cream: #FFF9F5;
            --gray-border: #e9ecef;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fa; /* Slightly gray background for contrast */
            color: #333;
        }

        /* --- Navbar Reuse --- */
        .navbar-brand { font-weight: 800; color: var(--primary-green) !important; font-size: 1.5rem; }
        .nav-link { font-weight: 600; color: #333; }
        
        /* --- Checkout Specific Styles --- */
        .section-header {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--gray-border);
        }
        
        .form-card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--gray-border);
            padding: 30px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        /* Payment Method Options */
        .payment-option {
            border: 1px solid var(--gray-border);
            border-radius: 8px;
            padding: 15px;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .payment-option:hover {
            border-color: var(--primary-green);
            background-color: #f1fcf5;
        }
        .payment-option input[type="radio"]:checked + label {
            color: var(--primary-green);
            font-weight: bold;
        }
        /* Hide default radio, handle selection with JS or simple CSS sibling selector */
        .form-check-input:checked ~ .payment-content {
            border-color: var(--primary-green);
            background-color: #f1fcf5;
        }

        /* Order Summary (Sticky) */
        .summary-card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--gray-border);
            padding: 25px;
            position: sticky;
            top: 100px;
        }
        .course-thumb {
            width: 70px;
            height: 70px;
            border-radius: 8px;
            object-fit: cover;
        }
        .total-line {
            border-top: 2px dashed var(--gray-border);
            padding-top: 15px;
            margin-top: 15px;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--dark-navy);
        }

        .btn-complete {
            background-color: var(--primary-green);
            color: white;
            padding: 15px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1.1rem;
            width: 100%;
            border: none;
            transition: 0.3s;
        }
        .btn-complete:hover {
            background-color: #146c43;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3);
        }

        .secure-badge {
            text-align: center;
            font-size: 0.85rem;
            color: #666;
            margin-top: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        footer { background-color: var(--dark-navy); color: #aaa; padding: 40px 0; margin-top: 60px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-light bg-white py-3 shadow-sm border-bottom">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-h-square me-2"></i>Hikmah</a>
            <div class="ms-auto text-muted small">
                Need help? <a href="#" class="text-success fw-bold text-decoration-none">Contact Support</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row g-5">
            
            <div class="col-lg-8">
                
                <div class="form-card">
                    <h4 class="fw-bold section-header"><span class="badge bg-success me-2">1</span> Billing Details</h4>
                    <form>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <label class="form-label">First name</label>
                                <input type="text" class="form-control" placeholder="John" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label">Last name</label>
                                <input type="text" class="form-control" placeholder="Doe" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Email address <span class="text-muted">(For receipt)</span></label>
                                <input type="email" class="form-control" placeholder="you@example.com" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Address</label>
                                <input type="text" class="form-control" placeholder="1234 Main St" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">Country</label>
                                <select class="form-select" required>
                                    <option value="">Choose...</option>
                                    <option>United States</option>
                                    <option>United Kingdom</option>
                                    <option>Canada</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">State</label>
                                <select class="form-select" required>
                                    <option value="">Choose...</option>
                                    <option>California</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Zip</label>
                                <input type="text" class="form-control" required>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="form-card">
                    <h4 class="fw-bold section-header"><span class="badge bg-success me-2">2</span> Payment Method</h4>
                    
                    <div class="d-grid gap-3 mb-4">
                        <div class="form-check p-0">
                            <input class="form-check-input d-none" type="radio" name="paymentMethod" id="creditCard" checked>
                            <label class="payment-option" for="creditCard">
                                <span><i class="far fa-credit-card me-2 text-primary"></i> Credit or Debit Card</span>
                                <div>
                                    <i class="fab fa-cc-visa fa-lg text-muted"></i>
                                    <i class="fab fa-cc-mastercard fa-lg text-muted"></i>
                                </div>
                            </label>
                        </div>

                        <div class="form-check p-0">
                            <input class="form-check-input d-none" type="radio" name="paymentMethod" id="paypal">
                            <label class="payment-option" for="paypal">
                                <span><i class="fab fa-paypal me-2 text-primary"></i> PayPal</span>
                                <i class="fab fa-paypal fa-lg text-muted"></i>
                            </label>
                        </div>
                    </div>

                    <div class="row g-3 bg-light p-3 rounded">
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Name on card</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Credit card number</label>
                            <input type="text" class="form-control" placeholder="0000 0000 0000 0000" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Expiration</label>
                            <input type="text" class="form-control" placeholder="MM/YY" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">CVV</label>
                            <input type="text" class="form-control" placeholder="123" required>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-lg-4">
                <div class="summary-card shadow-sm">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    
                    <div class="d-flex mb-4">
                        <img src="<?php echo $course['image']; ?>" class="course-thumb me-3" alt="Course">
                        <div>
                            <h6 class="mb-1 fw-bold"><?php echo $course['title']; ?></h6>
                            <small class="text-muted d-block">Lifetime Access</small>
                            <small class="text-success fw-bold">$<?php echo number_format($course['price'], 2); ?></small>
                        </div>
                    </div>

                    <div class="input-group mb-4">
                        <input type="text" class="form-control" placeholder="Coupon Code">
                        <button class="btn btn-outline-secondary" type="button">Apply</button>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span>$<?php echo number_format($course['price'], 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Discount</span>
                        <span class="text-success">-$<?php echo number_format($course['discount'], 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Tax (5%)</span>
                        <span>$<?php echo number_format($course['tax'], 2); ?></span>
                    </div>

                    <div class="total-line d-flex justify-content-between align-items-center">
                        <span>Total</span>
                        <span>$<?php echo number_format($total, 2); ?></span>
                    </div>

                    <div class="mt-4">
                        <button class="btn-complete">Complete Payment <i class="fas fa-arrow-right ms-2"></i></button>
                    </div>
                    
                    <div class="secure-badge">
                        <i class="fas fa-lock text-success"></i>
                        <span>SSL Secure Payment</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <footer class="text-center">
        <div class="container">
            <p class="small mb-0">© 2024 Hikmah Education. All rights reserved.</p>
            <div class="mt-2">
                <a href="#" class="text-decoration-none text-muted mx-2 small">Privacy Policy</a>
                <a href="#" class="text-decoration-none text-muted mx-2 small">Terms of Service</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple JS to highlight selected payment method visually
        document.querySelectorAll('input[name="paymentMethod"]').forEach((elem) => {
            elem.addEventListener("change", function(event) {
                // Remove active class from all labels
                document.querySelectorAll('.payment-option').forEach(el => {
                    el.style.borderColor = '#e9ecef';
                    el.style.backgroundColor = 'transparent';
                });
                // Add active class to checked label
                if(event.target.checked) {
                    let label = event.target.nextElementSibling;
                    label.style.borderColor = '#198754';
                    label.style.backgroundColor = '#f1fcf5';
                }
            });
        });
    </script>
</body>
</html>