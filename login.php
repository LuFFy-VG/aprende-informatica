<?php
session_start();
require_once 'includes/db.php';

if(isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['nombre'];
        $_SESSION['user_nivel'] = $user['nivel'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "❌ Email o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Conecta-Tech</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <h1>🔐 CONECTA-TECH</h1>
            <h2>Iniciar Sesión</h2>
            
            <?php if($error): ?>
                <div class="error-message"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <input type="email" name="email" placeholder="📧 Correo electrónico" required>
                <input type="password" name="password" placeholder="🔒 Contraseña" required>
                <button type="submit" class="btn-primary">🚀 Entrar al Viaje</button>
            </form>
            
            <p>¿No tienes cuenta? <a href="register.php">¡Regístrate gratis!</a></p>
            <p><a href="index.php">← Volver al inicio</a></p>
        </div>
    </div>
</body>
</html>