<?php
session_start();
require_once 'includes/db.php';

if(isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = htmlspecialchars($_POST['nombre']);
    $apellido = htmlspecialchars($_POST['apellido']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $escuela = htmlspecialchars($_POST['escuela']);
    
    // Validaciones
    if($password !== $confirm_password) {
        $error = "❌ Las contraseñas no coinciden";
    } elseif(strlen($password) < 6) {
        $error = "❌ La contraseña debe tener al menos 6 caracteres";
    } else {
        // Verificar si el email ya existe
        $check = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $check->execute([$email]);
        if($check->fetch()) {
            $error = "❌ Este correo ya está registrado";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, apellido, email, password, escuela) VALUES (?, ?, ?, ?, ?)");
            
            if($stmt->execute([$nombre, $apellido, $email, $hashed_password, $escuela])) {
                $success = "✅ ¡Registro exitoso! Ahora puedes iniciar sesión.";
            } else {
                $error = "❌ Error al registrar. Intenta de nuevo.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | Conecta-Tech</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <h1>🚀 CONECTA-TECH</h1>
            <h2>Únete al Viaje</h2>
            
            <?php if($error): ?>
                <div class="error-message"><?= $error ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="success-message"><?= $success ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <input type="text" name="nombre" placeholder="👤 Nombre" required>
                <input type="text" name="apellido" placeholder="📛 Apellido" required>
                <input type="email" name="email" placeholder="📧 Correo electrónico" required>
                <input type="text" name="escuela" placeholder="🏫 Nombre de tu escuela">
                <input type="password" name="password" placeholder="🔒 Contraseña (mínimo 6 caracteres)" required>
                <input type="password" name="confirm_password" placeholder="🔒 Confirmar contraseña" required>
                <button type="submit" class="btn-primary">🌟 ¡Comenzar mi aventura!</button>
            </form>
            
            <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
            <p><a href="index.php">← Volver al inicio</a></p>
        </div>
    </div>
</body>
</html>