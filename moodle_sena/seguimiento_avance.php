<?php
session_start();
require 'conexion.php'; //

if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit(); } //

// Consulta para obtener el avance de todos los usuarios (si es admin) o solo el propio
$condicion = ($_SESSION['rol_id'] == 1) ? "" : "WHERE u.id = " . $_SESSION['usuario_id'];

// Ejemplo de consulta para el Admin filtrando por Institución
$sql = "SELECT i.nombre as institucion, g.nombre_grupo, u.nombre as estudiante,
        (SELECT COUNT(DISTINCT leccion_id) FROM progreso_lecciones WHERE usuario_id = u.id) as avance
        FROM usuarios u
        JOIN grupos g ON u.grupo_id = g.id
        JOIN instituciones i ON g.institucion_id = i.id
        ORDER BY i.nombre, g.nombre_grupo";

$usuarios_avance = $pdo->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Seguimiento y Avance</title>
    <style>
        .card-avance { background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .tarea-item { padding: 8px; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; }
        .status-entregado { color: #39A900; font-weight: bold; }
    </style>
</head>
<body style="font-family: sans-serif; background: #f4f7f6; padding: 30px;">
    <h2>📈 Panel de Seguimiento y Avance</h2>

    <?php foreach ($usuarios_avance as $user): ?>
        <div class="card-avance">
            <h3>👤 Estudiante: <?php echo htmlspecialchars($user['nombre']); ?></h3>
            
            <?php 
                $progreso = ($user['total_modulos'] > 0) ? round(($user['modulos_vistos'] / $user['total_modulos']) * 100) : 0;
            ?>
            <p><strong>Avance de Contenidos:</strong> <?php echo $progreso; ?>% (<?php echo $user['modulos_vistos']; ?>/<?php echo $user['total_modulos']; ?> módulos)</p>

            <h4>📂 Tareas y Entregables:</h4>
            <?php
            $stmtT = $pdo->prepare("SELECT e.*, l.titulo FROM entregas e JOIN lecciones l ON e.leccion_id = l.id WHERE e.usuario_id = ?");
            $stmtT->execute([$user['uid']]);
            $tareas = $stmtT->fetchAll();

            if (count($tareas) > 0): 
                foreach ($tareas as $t): ?>
                    <div class="tarea-item">
                        <span>📝 <?php echo htmlspecialchars($t['titulo']); ?></span>
                        <span class="status-entregado">✅ Entregado (Nota: <?php echo $t['calificacion'] ?? 'Pendiente'; ?>)</span>
                    </div>
                <?php endforeach;
            else:
                echo "<p style='color: #999;'>No hay tareas entregadas aún.</p>";
            endif; ?>
        </div>
    <?php endforeach; ?>

    <br>
    <a href="dashboard.php" style="color: #00324D; font-weight: bold;">← Volver al Dashboard</a>
</body>
</html>