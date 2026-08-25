<?php
session_start();
require 'conexion.php';

// Solo el rol administrador puede ver este panel de control
if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 1) { 
    header("Location: dashboard.php"); 
    exit(); 
}

// Consulta que une historial, usuarios y roles para ver el detalle completo
$sql = "SELECT h.*, u.nombre, u.correo, r.nombre as nombre_rol 
        FROM historial_acceso h 
        JOIN usuarios u ON h.usuario_id = u.id 
        JOIN roles r ON u.rol_id = r.id 
        ORDER BY h.fecha_ingreso DESC";

$logs = $pdo->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Seguimiento Global de Usuarios</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 30px; background: #f4f7f6; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #00324D; color: white; }
        .badge-admin { background: #ffc107; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; }
        .badge-aprendiz { background: #39A900; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📊 Historial de Navegación Global</h2>
        <p>Seguimiento de tiempo para Instructores y Aprendices.</p>
        
        <table>
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Rol</th>
                    <th>Correo</th>
                    <th>Entrada</th>
                    <th>Última Actividad</th>
                    <th>Duración Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($logs as $log): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($log['nombre']); ?></strong></td>
                    <td>
                        <span class="<?php echo ($log['nombre_rol'] == 'Administrador') ? 'badge-admin' : 'badge-aprendiz'; ?>">
                            <?php echo $log['nombre_rol']; ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($log['correo']); ?></td>
                    <td><?php echo $log['fecha_ingreso']; ?></td>
                    <td><?php echo $log['fecha_salida'] ?? '<span style="color:green;">● En línea</span>'; ?></td>
                    <td>
                        <?php 
                        if ($log['duracion_segundos'] > 0) {
                            echo round($log['duracion_segundos'] / 60, 2) . " minutos";
                        } else {
                            echo "Calculando...";
                        }
                        ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <br>
        <a href="dashboard.php">← Volver al Dashboard</a>
    </div>
</body>
</html>