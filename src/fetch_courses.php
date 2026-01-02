<?php
session_start();
require_once 'db.php';

header('Content-Type: application/json');

// Ensure admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$instructor_id = $_SESSION['user_id'];
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5; // Courses per page
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$status = isset($_GET['status']) ? trim($_GET['status']) : '';

try {
    // Base WHERE clause
    $sql = "SELECT SQL_CALC_FOUND_ROWS c.*, u.first_name, u.last_name 
            FROM courses c 
            LEFT JOIN users u ON c.instructor_id = u.id 
            WHERE c.instructor_id = :instructor_id";
    
    $params = [':instructor_id' => $instructor_id];

    if (!empty($search)) {
        $sql .= " AND (c.title LIKE :search_title OR c.description LIKE :search_desc)";
        $params[':search_title'] = "%$search%";
        $params[':search_desc'] = "%$search%";
    }

    if (!empty($category) && $category !== 'All Categories') {
        $sql .= " AND c.category = :category";
        $params[':category'] = $category;
    }

    if (!empty($status) && $status !== 'All Status') {
        $sql .= " AND c.status = :status";
        $params[':status'] = strtolower($status);
    }

    $sql .= " ORDER BY c.created_at DESC LIMIT :limit OFFSET :offset";

    $stmt = $pdo->prepare($sql);
    
    // Bind parameters manually for INT types in LIMIT/OFFSET
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    
    $stmt->execute();
    $raw_courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get total count
    $countStmt = $pdo->query("SELECT FOUND_ROWS()");
    $total_courses = $countStmt->fetchColumn();
    $total_pages = ceil($total_courses / $limit);

    $courses = [];
    foreach ($raw_courses as $row) {
        $courses[] = [
            "id" => $row['id'],
            "title" => $row['title'],
            "category" => $row['category'] ?? 'General',
            "image" => $row['thumbnail_url'] ?? 'https://via.placeholder.com/100x100?text=No+Image',
            "sales" => 0, // Mocked for now
            "status" => ucfirst($row['status']),
            "instructor" => $row['first_name'] . ' ' . $row['last_name']
        ];
    }

    echo json_encode([
        'courses' => $courses,
        'total_courses' => $total_courses,
        'total_pages' => $total_pages,
        'current_page' => $page
    ]);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
