<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<nav class="main-nav">
    <a href="index.php" class="nav-logo">
        <i class="fa-solid fa-list-check"></i> Task Manager
    </a>
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="nav-user-zone">
            <span><i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['username'] ?? 'Utilisateur') ?></span>
            <a href="logout.php" class="btn-logout">
                <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
            </a>
        </div>
    <?php endif; ?>
</nav>

<div class="container">