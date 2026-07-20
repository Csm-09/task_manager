<?php
session_start();
require "./config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user = $_SESSION['user_id'];

try {
    $stmt = $conn->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user]);
    $tasks = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erreur lors de la récupération des tâches : " . $e->getMessage());
}

include "includes/header.php"; 
?>

<div class="dashboard-header">
    <div>
        <h2>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋</h2>
        <p>Voici la liste de vos tâches pour aujourd'hui.</p>
    </div>
    <a href="add_task.php" class="btn-register"><i class="fa-solid fa-plus"></i> Nouvelle Tâche</a>
</div>

<!-- 📊 الـ Cards المطورين مع الزيادات الجداد ف الـ Dashboard -->
<div class="stats-container">
    <div class="stat-card">
        <h3>Total Tâches</h3>
        <p id="stat-total" class="stat-number">0</p>
    </div>
    <div class="stat-card new">
        <h3>New</h3>
        <p id="stat-new" class="stat-number">0</p>
    </div>
    <div class="stat-card progress">
        <h3>In Progress</h3>
        <p id="stat-in-progress" class="stat-number">0</p>
    </div>
    <div class="stat-card completed">
        <h3>Completed</h3>
        <p id="stat-completed" class="stat-number">0</p>
    </div>
    <!-- ⏰ كارد المهام المتأخرة -->
    <div class="stat-card late">
        <h3>En Retard</h3>
        <p id="stat-late" class="stat-number">0</p>
    </div>
    <!-- 💜 الكارد الجديدة المضافة: مهام اليوم -->
    <div class="stat-card today">
        <h3>Pour Aujourd'hui 📅</h3>
        <p id="stat-today-tasks" class="stat-number">0</p>
    </div>
    <!-- 📈 كارد نسبة تقدم المهام -->
    <div class="stat-card percent">
        <h3>Avancement</h3>
        <p id="stat-percentage-text" class="stat-number">0%</p>
    </div>
</div>

<div class="controls-container">
    <!-- 🔥 تحسين الـ Placeholder ليبين إمكانية البحث بالتاريخ -->
    <input type="text" id="search-input" placeholder="🔍 Rechercher par titre, desc ou date...">
    
    <select id="filter-status">
        <option value="all">Tous les statuts</option>
        <option value="new">New</option>
        <option value="in_progress">In Progress</option>
        <option value="completed">Completed</option>
    </select>
</div>

<div class="table-wrapper">
    <table id="tasks-table" class="main-table">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Description</th>
                <th>Statut</th>
                <th>Date Limite</th>
                <th>Créé le</th>
                <!-- 🧼 تم تعويض الـ Inline Style بكلاس نقي -->
                <th class="text-center">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($tasks) === 0): ?>
                <tr>
                    <!-- 🧼 تم تنظيف أسطر الجدول تماماً والاعتماد على التنسيقات النظيفة -->
                    <td colspan="6" class="text-center" style="padding: 30px; color: #999;">Aucune tâche trouvée. Commencez par en ajouter une !</td>
                </tr>
            <?php else: ?>
                <?php foreach ($tasks as $t) { ?>
                    <tr class="task-row">
                        <td class="task-title"><?= htmlspecialchars($t['title']) ?></td>
                        <td class="task-desc"><?= htmlspecialchars($t['description']) ?></td>
                        <td>
                            <select class="status-select" data-task-id="<?= $t['id'] ?>">
                                <option value="new" <?= $t['status'] === 'new' ? 'selected' : '' ?>>New</option>
                                <option value="in_progress" <?= $t['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                <option value="completed" <?= $t['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
                            </select>
                        </td>
                        <td class="task-deadline"><?= $t['deadline'] ? htmlspecialchars($t['deadline']) : '---' ?></td>
                        <td class="task-date"><?= htmlspecialchars($t['created_at']) ?></td>
                        <!-- 🧼 تم تعويض الـ Inline Style والـ الألوان بكلاسات احترافية من الـ CSS -->
                        <td class="text-center">
                            <a href="edit_task.php?id=<?= $t['id'] ?>" class="btn-edit"><i class="fa-solid fa-pen-to-square"></i></a>
                            <a href="delete_task.php?id=<?= $t['id'] ?>" class="btn-delete-icon delete-task-btn"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                <?php } ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "includes/footer.php"; ?>