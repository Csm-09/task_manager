<?php
session_start();
require "../config/db.php"; 

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user = $_SESSION['user_id'];

try {
    // 🔥 تحديث الـ Query باش تحسب حتى مهام اليوم (deadline = CURDATE())
    $query = "
        SELECT 
            COUNT(*) as total,
            COUNT(CASE WHEN status = 'new' THEN 1 END) as new_tasks,
            COUNT(CASE WHEN status = 'in_progress' THEN 1 END) as in_progress_tasks,
            COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_tasks,
            COUNT(CASE WHEN deadline < CURDATE() AND status != 'completed' THEN 1 END) as late_tasks,
            COUNT(CASE WHEN deadline = CURDATE() THEN 1 END) as today_tasks
        FROM tasks 
        WHERE user_id = ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute([$user]);
    $stats = $stmt->fetch();

    $total = (int)$stats['total'];
    $completed = (int)$stats['completed_tasks'];
    
    // حساب النسبة المئوية
    $percentage = ($total > 0) ? round(($completed / $total) * 100) : 0;

    // 🔥 صيفطنا القيمة الجديدة 'today' في الـ JSON
    echo json_encode([
        'success' => true,
        'stats' => [
            'total'       => $total,
            'new'         => (int)$stats['new_tasks'],
            'in_progress' => (int)$stats['in_progress_tasks'],
            'completed'   => $completed,
            'late'        => (int)$stats['late_tasks'],
            'today'       => (int)$stats['today_tasks'],
            'percentage'  => $percentage . '%'
        ]
    ]);
    exit();

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error : ' . $e->getMessage()]);
    exit();
}
?>