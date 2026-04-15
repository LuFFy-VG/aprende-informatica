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
$progreso_total = calcularProgresoTotal($pdo, $user_id);
$insignias = obtenerInsigniasUsuario($pdo, $user_id);
$modulos = $pdo->query("SELECT * FROM modulos ORDER BY orden")->fetchAll();

// Calcular XP para siguiente nivel
$xp_actual = $user['xp_total'] % 100;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Conecta-Tech</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="dashboard-container">
        <!-- Hero Section -->
        <div class="welcome-section">
            <h1>¡Bienvenido, <span class="highlight"><?= htmlspecialchars($user['nombre']) ?></span>!</h1>
            <p>Continúa tu viaje como <strong>Navegante Digital</strong></p>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">🎯</div>
                <div class="stat-info">
                    <h3>Progreso Total</h3>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?= $progreso_total ?>%"></div>
                    </div>
                    <p><?= $progreso_total ?>% completado</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <div class="stat-info">
                    <h3>Nivel <?= $user['nivel'] ?></h3>
                    <div class="xp-bar">
                        <div class="xp-fill" style="width: <?= $xp_actual ?>%"></div>
                    </div>
                    <p><?= $user['xp_total'] ?> XP total | Siguiente nivel: <?= 100 - $xp_actual ?> XP</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">🏅</div>
                <div class="stat-info">
                    <h3>Insignias</h3>
                    <p><?= count($insignias) ?> / 6 desbloqueadas</p>
                    <div class="badges-mini">
                        <?php foreach($insignias as $insignia): ?>
                            <span class="mini-badge" title="<?= htmlspecialchars($insignia['descripcion']) ?>"><?= $insignia['nombre'] ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Módulos -->
        <h2 class="section-title"><i class="fas fa-rocket"></i> Los 4 Módulos del Navegante</h2>
        <div class="modulos-grid">
            <?php foreach($modulos as $modulo): 
                $porcentaje = porcentajeModulo($pdo, $user_id, $modulo['id']);
            ?>
            <div class="modulo-card">
                <div class="modulo-icon"><?= $modulo['icono'] == 'hardware' ? '🖥️' : ($modulo['icono'] == 'office' ? '📄' : ($modulo['icono'] == 'internet' ? '🌐' : '🛡️')) ?></div>
                <h3><?= $modulo['nombre'] ?></h3>
                <p><?= $modulo['descripcion'] ?></p>
                <div class="modulo-progress">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?= $porcentaje ?>%"></div>
                    </div>
                    <span><?= $porcentaje ?>%</span>
                </div>
                <a href="modules/modulo<?= $modulo['id'] ?>/index.php" class="btn-modulo">
                    <?= $porcentaje == 100 ? '✅ Revisar' : '🚀 Explorar' ?>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Misión del día -->
        <div class="daily-mission">
            <h3><i class="fas fa-star"></i> Misión del Día</h3>
            <p>Completa una lección de cualquier módulo y gana <strong>+10 XP extra</strong></p>
            <progress value="0" max="1"></progress>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>