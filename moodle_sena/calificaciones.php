<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$rol_id = $_SESSION['rol_id'];
$mensaje = '';

// PROCESO DE CALIFICACIÓN (Solo Instructores)
if ($rol_id == 1 && $_SERVER["REQUEST_METHOD"] == "POST") {
    $entrega_id = $_POST['entrega_id'] ?? null;
    $nota = $_POST['nota'] ?? null;
    $comentario = $_POST['comentario'] ?? '';

    if ($entrega_id && $nota !== null) {
        $sql = "UPDATE entregas SET calificacion = ?, comentario = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$nota, $comentario, $entrega_id])) {
            $mensaje = "<div class='alert success'>Calificación guardada correctamente.</div>";
        }
    }
}

// OBTENER DATOS
if ($rol_id == 1) {
    $sql = "SELECT e.*, u.nombre as estudiante, l.titulo as leccion 
            FROM entregas e 
            JOIN usuarios u ON e.usuario_id = u.id 
            JOIN lecciones l ON e.leccion_id = l.id";
    $stmt = $pdo->query($sql);
} else {
    $sql = "SELECT e.*, l.titulo as leccion 
            FROM entregas e 
            JOIN lecciones l ON e.leccion_id = l.id 
            WHERE e.usuario_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$usuario_id]);
}
$entregas = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Calificaciones</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 30px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #00324D; color: white; }
        .nota-badge { padding: 5px 10px; border-radius: 4px; font-weight: bold; }
        .pendiente { background: #eee; color: #666; }
        .aprobado { background: #d4edda; color: #155724; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; }
        .success { background: #d4edda; color: #155724; }
        .btn-admin { background: #39A900; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px; }
    </style>
</head>
<body>

<div class="container">
    <h2><?php echo ($rol_id == 1) ? "Gestión de Calificaciones (Instructor)" : "Mis Calificaciones"; ?></h2>
    <?php echo $mensaje; ?>

    <table>
        <thead>
            <tr>
                <?php if($rol_id == 1) echo "<th>Estudiante</th>"; ?>
                <th>Actividad / Lección</th>
                <th>Archivo</th>
                <th>Nota</th>
                <th>Comentarios</th>
                <?php if($rol_id == 1) echo "<th>Acción</th>"; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($entregas)): ?>
                <tr>
                    <td colspan="<?php echo ($rol_id == 1) ? '6' : '4'; ?>" style="text-align: center;">No hay entregas registradas.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($entregas as $e): ?>
                <tr>
                    <?php if($rol_id == 1) echo "<td>".htmlspecialchars($e['estudiante'])."</td>"; ?>
                    <td><?php echo htmlspecialchars($e['leccion']); ?></td>
                    <td><a href="<?php echo htmlspecialchars($e['archivo_path']); ?>" target="_blank">📄 Ver archivo</a></td>
                    <td>
                        <span class="nota-badge <?php echo ($e['calificacion'] !== null) ? 'aprobado' : 'pendiente'; ?>">
                            <?php echo $e['calificacion'] ?? 'Pendiente'; ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($e['comentario'] ?? 'Sin comentarios'); ?></td>
                    <?php if($rol_id == 1): ?>
                    <td>
                        <form method="POST" style="display: flex; gap: 5px;">
                            <input type="hidden" name="entrega_id" value="<?php echo $e['id']; ?>">
                            <input type="number" name="nota" step="0.1" min="0" max="5" placeholder="Nota" required style="width: 60px;">
                            <input type="text" name="comentario" placeholder="Obs.">
                            <button type="submit" class="btn-admin">Guardar</button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    <br>
    <a href="dashboard.php" style="color: #00324D; font-weight: bold;">← Volver al Dashboard</a>
</div>

</body>
</html>