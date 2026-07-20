<?php
session_start();
require "../config/db.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user = $_SESSION['user_id'];

$input = file_get_contents('php://input');
$data = json_decode($input, true);

// التحقق من أن البيانات كاملة وماشي خاوية
if (!empty($data['task_id']) && !empty($data['status'])) {
    $taskId = $data['task_id'];
    $status = $data['status'];

    $allowed_status = ['new', 'in_progress', 'completed'];

    if (in_array($status, $allowed_status)) {
        try {
            $stmt = $conn->prepare("UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$status, $taskId, $user]);

            // 🔥 التحقق الذكي: واش بصح كاين شي سطر تـأثر بالتعديل فـ قاعدة البيانات؟
            if ($stmt->rowCount() > 0) {
                echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
                exit();
            } else {
                // يلا كانت الـ Task ماشي ديال هاد السيد أو الـ ID غامض
                echo json_encode(['success' => false, 'message' => 'Action non autorisée ou tâche introuvable']);
                exit();
            }

        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error : ' . $e->getMessage()]);
            exit();
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Statut invalide']);
        exit();
    }
}

echo json_encode(['success' => false, 'message' => 'Données invalides']);
exit();
?>