<?php
session_start();
require_once 'db.php';

// 1. Check Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($course_id === 0) {
    header("Location: index.php?error=invalid_course");
    exit;
}

try {
    // 2. Check if already enrolled
    $stmtCheck = $pdo->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
    $stmtCheck->execute([$user_id, $course_id]);
    
    if ($stmtCheck->rowCount() > 0) {
        // Already enrolled
        header("Location: index.php?info=already_enrolled");
        exit;
    }

    // 3. Enroll User
    $stmt = $pdo->prepare("INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $course_id]);

    header("Location: index.php?success=enrolled");
    exit;

} catch (PDOException $e) {
    die("Error enrolling: " . $e->getMessage());
}
?>
