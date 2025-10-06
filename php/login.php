<?php
session_start();

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    session_unset();
    session_destroy();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pdo = new PDO('mysql:host=localhost;dbname=ecommerce_db', 'root', '');

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = :email');
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && $password == $admin['password']) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_email'] = $admin['email'];
        header('Location: index.php');
        exit();
    } else {
        $error_message = "Email ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Admin</title>
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="login-container">
    <h1><i class="fas fa-user-shield"></i> Connexion Admin</h1>

    <?php if (isset($error_message)) { echo "<p class='error-message'>$error_message</p>"; } ?>

    <form method="POST">
        <label for="email"><i class="fas fa-envelope"></i> Email :</label>
        <input type="email" id="email" name="email" required>

        <label for="password"><i class="fas fa-lock"></i> Mot de passe :</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Se connecter</button>

        <a href="#" class="forgot-password">Mot de passe oublié ?</a>
    </form>
</div>

</body>
</html>

