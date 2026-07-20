<?php
session_start();
require "./config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user_id'];
$error = '';
$success = '';

if (isset($_POST['submit'])) {
    $title = trim($_POST['Title']);
    $description = trim($_POST['Description']);
    $deadline = !empty($_POST['Deadline']) ? $_POST['Deadline'] : null;

    if ($title === '') {
        $error = "Le titre est obligatoire !";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO tasks (user_id, title, description, deadline, status) VALUES (:user_id, :title, :description, :deadline, 'new')");
            $stmt->execute([
                ':user_id'     => $user,
                ':title'       => $title,
                ':description' => $description,
                ':deadline'    => $deadline
            ]);

            $success = "Tâche ajoutée avec succès !";
            header("refresh:2;url=index.php");
            
        } catch (PDOException $e) {
            $error = "Une erreur est survenue lors de l'ajout : " . $e->getMessage();
        }
    }
}

include "includes/header.php"; 
?>

<div class="auth-form wide">
    <h2><i class="fa-solid fa-plus-circle"></i> Ajouter une nouvelle tâche</h2>
    <br>

    <?php if ($error !== ''): ?>
        <p class="alert-msg danger"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <p class="alert-msg success"><i class="fa-solid fa-circle-check"></i> <?php echo $success; ?> <br><small>Redirection vers le tableau de bord...</small></p>
    <?php endif; ?>

    <form action="" method="post">
        <div class="form-group">
            <label>Titre de la tâche :</label>
            <input type="text" name="Title" placeholder="Ex: Acheter des serveurs" required>
        </div>

        <div class="form-group">
            <label>Description :</label>
            <textarea name="Description"></textarea>
        </div>

        <div class="form-group">
            <label>Date Limite (Deadline) :</label>
            <input type="date" name="Deadline">
        </div>
        
        <div class="form-actions-flex">
            <input type="submit" name="submit" value="Ajouter la tâche" class="btn-register btn-submit blue">
            <a href="index.php" class="btn-cancel">Annuler</a>
        </div>
    </form>
</div>

<?php include "includes/footer.php"; ?>