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
$limit = 10;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$status = isset($_GET['status']) ? trim($_GET['status']) : '';

try {
    // Base SQL
    $base_sql = "FROM users u
                 JOIN enrollments e ON u.id = e.student_id
                 JOIN courses c ON e.course_id = c.id
                 WHERE c.instructor_id = :instructor_id
                 AND u.role = 'student'";

    $params = [':instructor_id' => $instructor_id];

    // Search filter with unique params to avoid PDO reuse issues
    if (!empty($search)) {
        $base_sql .= " AND (u.first_name LIKE :s_first OR u.last_name LIKE :s_last OR u.email LIKE :s_email)";
        $params[':s_first'] = "%$search%";
        $params[':s_last'] = "%$search%";
        $params[':s_email'] = "%$search%";
    }

    // Prepare HAVING clause for status filtering
    $having = "";
    
    // Status Logic:
    // Active: Student has at least one 'active' enrollment
    // Inactive: Student has enrolled (implied by JOIN) but NO 'active' enrollments (e.g. only completed/dropped)
    if (!empty($status)) {
        if ($status === 'Active') {
            $having = "HAVING SUM(CASE WHEN e.status = 'active' THEN 1 ELSE 0 END) > 0";
        } elseif ($status === 'Inactive') {
            $having = "HAVING SUM(CASE WHEN e.status = 'active' THEN 1 ELSE 0 END) = 0";
        }
    }

    $sql = "SELECT SQL_CALC_FOUND_ROWS u.id, u.first_name, u.last_name, u.email, 
            COUNT(DISTINCT e.course_id) as courses_count,
            /* Determine status based on enrollments */
            CASE 
                WHEN SUM(CASE WHEN e.status = 'active' THEN 1 ELSE 0 END) > 0 THEN 'Active'
                ELSE 'Inactive'
            END as derived_status
            $base_sql
            GROUP BY u.id
            $having
            ORDER BY u.created_at DESC 
            LIMIT :limit OFFSET :offset";

    $stmt = $pdo->prepare($sql);

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();
    $raw_students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get total count
    $countStmt = $pdo->query("SELECT FOUND_ROWS()");
    $total_students = $countStmt->fetchColumn();
    $total_pages = ceil($total_students / $limit);

    $students = [];
    foreach ($raw_students as $row) {
        $students[] = [
            "id" => $row['id'],
            "name" => $row['first_name'] . ' ' . $row['last_name'],
            "email" => $row['email'],
            "avatar" => "https://ui-avatars.com/api/?name=" . urlencode($row['first_name'] . '+' . $row['last_name']) . "&background=random",
            "courses_count" => $row['courses_count'],
            "status" => $row['derived_status']
        ];
    }

    echo json_encode([
        'students' => $students,
        'total_students' => $total_students,
        'total_pages' => $total_pages,
        'current_page' => $page
    ]);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
