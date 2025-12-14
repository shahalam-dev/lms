<?php
// MOCK DATA: Saved Cards
$saved_cards = [
    ["id" => 1, "brand" => "visa", "last4" => "4242", "exp" => "12/25", "holder" => "Ahmed Ali"],
    ["id" => 2, "brand" => "mastercard", "last4" => "8899", "exp" => "08/24", "holder" => "Ahmed Ali"]
];

// MOCK DATA: Invoice History
$invoices = [
    ["id" => "INV-2023-001", "date" => "Oct 24, 2023", "course" => "Learning Arabic for Beginners", "amount" => 50.00, "status" => "Paid"],
    ["id" => "INV-2023-002", "date" => "Sep 15, 2023", "course" => "Islamic History Bundle", "amount" => 120.00, "status" => "Paid"],
    ["id" => "INV-2023-003", "date" => "Aug 01, 2023", "course" => "Quran Recitation Lvl 1", "amount" => 45.00, "status" => "Refunded"],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing & Invoices - Hikmah</title>
    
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

        /* --- Sidebar & Layout --- */
        .settings-container { max-width: 1100px; margin: 40px auto; }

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

        /* --- Content Cards --- */
        .billing-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        /* Credit Card Visual */
        .credit-card-box {
            background: linear-gradient(135deg, #1B263B 0%, #2c3e50 100%);
            color: white;
            border-radius: 15px;
            padding: 20px;
            position: relative;
            min-height: 180px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            transition: transform 0.3s;
        }
        .credit-card-box:hover { transform: translateY(-5px); }
        .chip {
            width: 40px;
            height: 30px;
            background: linear-gradient(135deg, #e0e0e0 0%, #dcdcdc 100%);
            border-radius: 5px;
            margin-bottom: 10px;
            position: relative;
            overflow: hidden;
        }
        .chip::after {
            content: '';
            position: absolute;
            top: 50%; left: 0; right: 0;
            height: 1px;
            background: #999;
        }
        .card-number { font-size: 1.2rem; letter-spacing: 2px; font-family: monospace; }
        .card-meta { font-size: 0.8rem; text-transform: uppercase; opacity: 0.8; }
        .card-brand { position: absolute; top: 20px; right: 20px; font-size: 2rem; opacity: 0.9; }

        .btn-trash {
            background: rgba(255,255,255,0.1);
            border: none;
            color: #ff6b6b;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-trash:hover { background: rgba(255,255,255,0.2); }

        /* Invoice Table */
        .table-invoice th { background-color: #f8f9fa; border-bottom: 2px solid #eee; color: #666; font-size: 0.85rem; text-transform: uppercase; }
        .table-invoice td { vertical-align: middle; }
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
                        <img src="https://ui-avatars.com/api/?name=Ahmed+Ali&background=198754&color=fff" class="rounded-circle me-2" width="35">
                        <span class="text-dark fw-bold small">Ahmed Ali</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><a class="dropdown-item" href="student-profile.php">My Profile</a></li>
                        <li><a class="dropdown-item active" href="student-billing.php">Billing</a></li>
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
                <div class="nav flex-column nav-pills settings-nav">
                    <a href="student-profile.php" class="nav-link">
                        <i class="fas fa-user-circle"></i> Public Profile
                    </a>
                    <a href="student-profile.php" class="nav-link">
                        <i class="fas fa-lock"></i> Password & Security
                    </a>
                    <a href="student-billing.php" class="nav-link active">
                        <i class="fas fa-credit-card"></i> Billing & History
                    </a>
                    <a href="student-profile.php" class="nav-link">
                        <i class="fas fa-bell"></i> Notifications
                    </a>
                </div>
            </div>

            <div class="col-lg-9">
                
                <div class="billing-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold mb-0">Payment Methods</h4>
                        <button class="btn btn-outline-success btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#addCardModal">
                            <i class="fas fa-plus me-1"></i> Add New Card
                        </button>
                    </div>

                    <div class="row g-3">
                        <?php foreach($saved_cards as $card): ?>
                        <div class="col-md-6">
                            <div class="credit-card-box">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="chip"></div>
                                    <button class="btn-trash" title="Remove Card" onclick="confirm('Remove this card?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                                
                                <div class="card-number">**** **** **** <?php echo $card['last4']; ?></div>
                                
                                <div class="d-flex justify-content-between align-items-end mt-3">
                                    <div>
                                        <div class="card-meta">Card Holder</div>
                                        <div class="fw-bold"><?php echo $card['holder']; ?></div>
                                    </div>
                                    <div>
                                        <div class="card-meta text-end">Expires</div>
                                        <div class="fw-bold"><?php echo $card['exp']; ?></div>
                                    </div>
                                </div>

                                <div class="card-brand">
                                    <i class="fab fa-cc-<?php echo $card['brand']; ?>"></i>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="billing-card">
                    <h4 class="fw-bold mb-4">Invoice History</h4>
                    
                    <div class="table-responsive">
                        <table class="table table-hover table-invoice align-middle">
                            <thead>
                                <tr>
                                    <th>Invoice ID</th>
                                    <th>Date</th>
                                    <th>Course / Item</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th class="text-end">Download</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($invoices as $inv): ?>
                                <tr>
                                    <td class="fw-bold text-dark"><?php echo $inv['id']; ?></td>
                                    <td class="text-muted small"><?php echo $inv['date']; ?></td>
                                    <td><?php echo $inv['course']; ?></td>
                                    <td class="fw-bold">$<?php echo number_format($inv['amount'], 2); ?></td>
                                    <td>
                                        <?php if($inv['status'] == 'Paid'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Paid</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">Refunded</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-light border text-muted">
                                            <i class="fas fa-file-download"></i> PDF
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="addCardModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Add Payment Method</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Card Number</label>
                            <input type="text" class="form-control" placeholder="0000 0000 0000 0000">
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold">Expiry Date</label>
                                <input type="text" class="form-control" placeholder="MM/YY">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold">CVV</label>
                                <input type="text" class="form-control" placeholder="123">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Card Holder Name</label>
                            <input type="text" class="form-control" placeholder="Name on card">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success">Save Card</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>