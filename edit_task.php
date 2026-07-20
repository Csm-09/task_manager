<?php
session_start();
require "./config/db.php"; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user_id'];
$error = '';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user]);
    $task = $stmt->fetch();

    if (!$task) {
        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];
    $deadline = !empty($_POST['deadline']) ? $_POST['deadline'] : null;

    if ($title === '') {
        $error = "Le titre est obligatoire !";
    } else {
        try {
            $stmtu = $conn->prepare("UPDATE tasks SET title = ?, description = ?, status = ?, deadline = ? WHERE id = ? AND user_id = ?");
            $stmtu->execute([$title, $description, $status, $deadline, $id, $user]);

            header("Location: index.php");
            exit();
        } catch (PDOException $e) {
            $error = "Erreur lors de la modification : " . $e->getMessage();
        }
    }
}

include "includes/header.php"; 
?>

<div class="auth-form wide">
    <h2><i class="fa-solid fa-pen-to-square"></i> Modifier la tâche</h2>
    <br>

    <?php if ($error !== ''): ?>
        <p class="alert-msg danger"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="" method="post">
        <div class="form-group">
            <label>Titre de la tâche :</label>
            <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required>
        </div>
        
        <div class="form-group">
            <label>Description :</label>
            <textarea name="description"><?= htmlspecialchars($task['description']) ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Statut :</label>
            <select name="status">
                <option value="new" <?= $task['status'] === 'new' ? 'selected' : '' ?>>New</option>
                <option value="in_progress" <?= $task['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                <option value="completed" <?= $task['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Date Limite (Deadline) :</label>
            <input type="date" name="deadline" value="<?= htmlspecialchars($task['deadline'] ?? '') ?>">
        </div>
        
        <div class="form-actions-flex">
            <input type="submit" value="Enregistrer" class="btn-register btn-submit green">
            <a href="index.php" class="btn-cancel">Annuler</a>
        </div>
    </form>
</div>

<?php include "includes/footer.php"; ?>