<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'includes/db.php';
require_once 'includes/funciones.php';

$top_usuarios = obtenerLeaderboard($pdo, 50);
$user_id = $_SESSION['user_id'];
$user = obtenerUsuario($pdo, $user_id);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leaderboard | Conecta-Tech</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="leaderboard-container">
        <h1><i class="fas fa-trophy"></i> Tabla de Clasificación</h1>
        <p>¡Los mejores Navegantes Digitales de la región!</p>
        
        <div class="leaderboard-table">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Navegante</th>
                        <th>Escuela</th>
                        <th>Nivel</th>
                        <th>XP</th>
                    </th>
                </thead>
                <tbody>
                    <?php 
                    $posicion = 1;
                    foreach($top_usuarios as $usuario): 
                        $medalla = $posicion == 1 ? '🥇' : ($posicion == 2 ? '🥈' : ($posicion == 3 ? '🥉' : ''));
                    ?>
                    <tr class="<?= $usuario['email'] == $user['email'] ? 'current-user' : '' ?>">
                        <td class="rank"><?= $medalla ? $medalla : $posicion ?></td>
                        <td><?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']) ?></td>
                        <td><?= htmlspecialchars($usuario['escuela'] ?? 'No especificada') ?></td>
                        <td><?= $usuario['nivel'] ?></td>
                        <td class="xp-cell"><?= number_format($usuario['xp_total']) ?> XP</td>
                    </tr>
                    <?php 
                    $posicion++;
                    endforeach; 
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>