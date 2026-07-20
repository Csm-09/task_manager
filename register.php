<?php
session_start();
require "./config/db.php";
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 1️⃣ التحقق من أن جميع الحقول ممتلئة
    if ($username === '' || $email === '' || $password === '') {
        $error = "Tous les champs sont obligatoires.";
    } 
    // 2️⃣ التحقق من طول إسم المستخدم (على الأقل 3 أحرف)
    elseif (strlen($username) < 3) {
        $error = "Le nom d'utilisateur doit contenir au moins 3 caractères.";
    }
    // 3️⃣ التحقق من صحة البريد الإلكتروني
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "L'adresse e-mail n'est pas valide.";
    } 
    // 4️⃣ التحقق من طول كلمة المرور (على الأقل 8 أحرف)
    elseif (strlen($password) < 8) {
        $error = "Le mot de passe doit contenir au moins 8 caractères.";
    }
    else {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
            $stmt->execute([
                ':username' => $username,
                ':email'    => $email,
                ':password' => $hashed_password
            ]);

            header('Location: login.php');
            exit();

        } catch (PDOException $e) {
            // كود الخطأ 23000 كيعني Duplicate Entry (إسم مستخدم أو إيميل معاود)
            if ($e->getCode() == 23000) {
                $error = "Ce nom d'utilisateur ou cet e-mail est déjà utilisé !";
            } else {
                $error = "Une erreur inattendue s'est produite : " . $e->getMessage();
            }
        }
    }
}

include "includes/header.php"; 
?>

<div class="auth-form">
    <h2>Créer un compte</h2>
    
    <?php if ($error !== ''): ?>
        <p class="alert-msg danger"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form action="" method="post">
        <div class="form-group">
            <label>Nom d'utilisateur :</label>
            <!-- الحفاظ على القيمة المدخلة لتسهيل تجربة المستخدم عبر المتغيرات في حالة وقوع خطأ -->
            <input type="text" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
        </div>

        <div class="form-group">
            <label>Adresse E-mail :</label>
            <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
        </div>
        
        <div class="form-group">
            <label>Mot de passe :</label>
            <input type="password" name="password" required>
        </div>
        
        <input type="submit" name="submit" value="S'inscrire" class="btn-register btn-submit blue">
    </form>
    <p class="auth-redirect-p">
        Déjà inscrit ? <a href="login.php">Se connecter</a>
    </p>
</div>

<?php include "includes/footer.php"; ?>