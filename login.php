<?php
session_start();
require "./config/db.php";
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email === '' || $password === '') {
        $error = "Tous les champs sont obligatoires";
    } else {
        try {
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                session_regenerate_id(true);

                header('Location: index.php');
                exit();
            } else {
                $error = "Email ou mot de passe incorrect.";
            }
        } catch (PDOException $e) {
            $error = "Une erreur est survenue : " . $e->getMessage();
        }
    }
}

include "includes/header.php"; 
?>

<div class="auth-form">
    <h2>Connexion</h2>

    <?php if ($error !== ''): ?>
        <p class="alert-msg danger"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="" method="post">
        <div class="form-group">
            <label>Adresse E-mail :</label>
            <input type="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label>Mot de passe :</label>
            <input type="password" name="password" required>
        </div>
        
        <input type="submit" name="submit" value="Se connecter" class="btn-register btn-submit green">
    </form>
    <p class="auth-redirect-p">
        Pas encore de compte ? <a href="register.php">S'inscrire</a>
    </p>
</div>

<?php include "includes/footer.php"; ?>