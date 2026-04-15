<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'includes/db.php';
$user_id = $_SESSION['user_id'];

// Publicar nueva conexión
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['publicar'])) {
    $titulo = htmlspecialchars($_POST['titulo']);
    $mensaje = htmlspecialchars($_POST['mensaje']);
    
    $stmt = $pdo->prepare("INSERT INTO conexiones (usuario_id, titulo, mensaje) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $titulo, $mensaje]);
    $success = "✅ Publicación creada";
}

// Responder a una conexión
if(isset($_POST['responder'])) {
    $conexion_id = $_POST['conexion_id'];
    $mensaje = htmlspecialchars($_POST['respuesta']);
    
    $stmt = $pdo->prepare("INSERT INTO respuestas_conexiones (conexion_id, usuario_id, mensaje) VALUES (?, ?, ?)");
    $stmt->execute([$conexion_id, $user_id, $mensaje]);
}

$conexiones = $pdo->query("
    SELECT c.*, u.nombre, u.apellido,
           (SELECT COUNT(*) FROM respuestas_conexiones WHERE conexion_id = c.id) as respuestas_count
    FROM conexiones c
    JOIN usuarios u ON c.usuario_id = u.id
    ORDER BY c.fecha_creacion DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conexiones | Conecta-Tech</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="conexiones-container">
        <h1><i class="fas fa-comments"></i> Conexiones</h1>
        <p>Comparte dudas, recursos y ayuda a otros navegantes</p>
        
        <!-- Formulario para publicar -->
        <div class="publicar-card">
            <h3>Crear nueva publicación</h3>
            <?php if(isset($success)): ?>
                <div class="success-message"><?= $success ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="text" name="titulo" placeholder="Título de tu publicación" required>
                <textarea name="mensaje" rows="3" placeholder="Escribe tu mensaje..." required></textarea>
                <button type="submit" name="publicar" class="btn-primary">📢 Publicar</button>
            </form>
        </div>
        
        <!-- Lista de publicaciones -->
        <div class="publicaciones-list">
            <?php foreach($conexiones as $conexion): ?>
                <div class="publicacion-card">
                    <div class="publicacion-header">
                        <div class="autor">
                            <strong><?= htmlspecialchars($conexion['nombre'] . ' ' . $conexion['apellido']) ?></strong>
                            <span class="fecha"><?= date('d/m/Y H:i', strtotime($conexion['fecha_creacion'])) ?></span>
                        </div>
                        <span class="respuestas-badge">💬 <?= $conexion['respuestas_count'] ?> respuestas</span>
                    </div>
                    <h3><?= htmlspecialchars($conexion['titulo']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($conexion['mensaje'])) ?></p>
                    
                    <!-- Formulario de respuesta -->
                    <details class="respuestas-section">
                        <summary>Responder o ver respuestas</summary>
                        
                        <!-- Respuestas existentes -->
                        <?php 
                        $respuestas = $pdo->prepare("
                            SELECT r.*, u.nombre, u.apellido 
                            FROM respuestas_conexiones r
                            JOIN usuarios u ON r.usuario_id = u.id
                            WHERE r.conexion_id = ?
                            ORDER BY r.fecha_creacion
                        ");
                        $respuestas->execute([$conexion['id']]);
                        ?>
                        <div class="respuestas-list">
                            <?php while($resp = $respuestas->fetch()): ?>
                                <div class="respuesta-item">
                                    <strong><?= htmlspecialchars($resp['nombre'] . ' ' . $resp['apellido']) ?>:</strong>
                                    <p><?= nl2br(htmlspecialchars($resp['mensaje'])) ?></p>
                                    <small><?= date('d/m/Y H:i', strtotime($resp['fecha_creacion'])) ?></small>
                                </div>
                            <?php endwhile; ?>
                        </div>
                        
                        <!-- Formulario para nueva respuesta -->
                        <form method="POST" class="responder-form">
                            <input type="hidden" name="conexion_id" value="<?= $conexion['id'] ?>">
                            <textarea name="respuesta" rows="2" placeholder="Escribe tu respuesta..." required></textarea>
                            <button type="submit" name="responder" class="btn-small">Responder</button>
                        </form>
                    </details>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>