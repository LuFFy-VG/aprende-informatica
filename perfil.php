<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'includes/db.php';
require_once 'includes/funciones.php';

$user_id = $_SESSION['user_id'];
$user = obtenerUsuario($pdo, $user_id);
$insignias = obtenerInsigniasUsuario($pdo, $user_id);
$progreso_total = calcularProgresoTotal($pdo, $user_id);

// Actualizar perfil
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $nombre = htmlspecialchars($_POST['nombre']);
    $apellido = htmlspecialchars($_POST['apellido']);
    $escuela = htmlspecialchars($_POST['escuela']);
    
    $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, apellido = ?, escuela = ? WHERE id = ?");
    $stmt->execute([$nombre, $apellido, $escuela, $user_id]);
    
    $_SESSION['user_name'] = $nombre;
    $success = "✅ Perfil actualizado";
    $user = obtenerUsuario($pdo, $user_id);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil | Conecta-Tech</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-avatar">
                <div class="avatar-large">🎮</div>
                <h2><?= htmlspecialchars($user['nombre'] . ' ' . $user['apellido']) ?></h2>
                <p class="user-email"><?= htmlspecialchars($user['email']) ?></p>
            </div>
        </div>
        
        <div class="profile-stats">
            <div class="stat">
                <span class="stat-value"><?= $user['nivel'] ?></span>
                <span class="stat-label">Nivel</span>
            </div>
            <div class="stat">
                <span class="stat-value"><?= $user['xp_total'] ?></span>
                <span class="stat-label">XP Total</span>
            </div>
            <div class="stat">
                <span class="stat-value"><?= $progreso_total ?>%</span>
                <span class="stat-label">Progreso</span>
            </div>
            <div class="stat">
                <span class="stat-value"><?= count($insignias) ?></span>
                <span class="stat-label">Insignias</span>
            </div>
        </div>
        
        <div class="profile-sections">
            <div class="profile-card">
                <h3><i class="fas fa-user-edit"></i> Editar Perfil</h3>
                <?php if(isset($success)): ?>
                    <div class="success-message"><?= $success ?></div>
                <?php endif; ?>
                <form method="POST">
                    <input type="text" name="nombre" value="<?= htmlspecialchars($user['nombre']) ?>" required>
                    <input type="text" name="apellido" value="<?= htmlspecialchars($user['apellido']) ?>" required>
                    <input type="text" name="escuela" value="<?= htmlspecialchars($user['escuela']) ?>" placeholder="Tu escuela">
                    <button type="submit" name="update_profile" class="btn-primary">Guardar Cambios</button>
                </form>
            </div>
            
            <div class="profile-card">
                <h3><i class="fas fa-trophy"></i> Mis Insignias</h3>
                <div class="insignias-list">
                    <?php if(count($insignias) > 0): ?>
                        <?php foreach($insignias as $insignia): ?>
                            <div class="insignia-item">
                                <span class="insignia-icon">🏅</span>
                                <div>
                                    <strong><?= $insignia['nombre'] ?></strong>
                                    <p><?= $insignia['descripcion'] ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Aún no tienes insignias. ¡Completa lecciones para desbloquearlas!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>