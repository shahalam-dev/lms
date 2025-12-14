<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Docker PDO Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                System Check
            </div>
            <div class="card-body">
                <h5 class="card-title">PHP & PDO Status</h5>
                <p class="card-text">
                    <?php
                        echo "<strong>PHP Version:</strong> " . phpversion() . "<br>";
                        
                        // Check if PDO class exists
                        if (class_exists('PDO')) {
                            echo "<div class='alert alert-success mt-3'>✅ PDO is installed and enabled!</div>";
                            
                            // List available drivers
                            echo "Available PDO Drivers: ";
                            print_r(PDO::getAvailableDrivers());
                        } else {
                            echo "<div class='alert alert-danger mt-3'>❌ PDO is NOT installed.</div>";
                        }
                    ?>
                </p>
            </div>
        </div>
    </div>
</body>
</html>