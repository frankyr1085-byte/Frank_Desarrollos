<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$rol_nombre = ($_SESSION['rol_id'] == 1) ? 'Instructor / Administrador' : 'Aprendiz';

// Obtener lecciones
$sql = "SELECT * FROM lecciones";
$stmt = $pdo->query($sql);
$lecciones = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aula Virtual - SENA</title>
    <style>
        :root {
            --primary-color: #39A900;
            --secondary-color: #00324D;
            --bg-color: #f4f7f6;
            --text-color: #333;
            --sidebar-width: 250px;
        }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; padding: 0;
            display: flex; background-color: var(--bg-color);
            color: var(--text-color); height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-width); background-color: var(--secondary-color);
            color: white; display: flex; flex-direction: column; padding-top: 20px;
        }

        .sidebar h2 { text-align: center; font-size: 1.2rem; color: var(--primary-color); }

        .sidebar a {
            color: white; text-decoration: none; padding: 15px 20px;
            display: block; transition: background 0.3s;
        }

        .sidebar a:hover, .sidebar a.active { background-color: rgba(255, 255, 255, 0.1); border-left: 4px solid var(--primary-color); }

        .user-info { margin-top: auto; padding: 20px; background-color: rgba(0,0,0,0.2); font-size: 0.9rem; }

        .main-content { flex-grow: 1; padding: 30px; overflow-y: auto; }

        .header-section { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 20px; }

        .card-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }

        .card { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 4px solid var(--primary-color); }

        .card .fase { font-size: 0.8rem; color: #777; text-transform: uppercase; }

        .admin-panel { background: #fff3cd; border-left: 5px solid #ffecb5; padding: 15px; margin-bottom: 25px; border-radius: 5px; color: #856404; }

        .btn { display: inline-block; background-color: var(--primary-color); color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 0.9rem; margin-top: 10px; border: none; cursor: pointer; }
        .btn-blue { background-color: var(--secondary-color); }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>AULA VIRTUAL</h2>
        <a href="dashboard.php" class="active">📚 Módulos de Formación</a>
        <a href="calificaciones.php">⭐ Calificaciones</a>
        <?php if ($_SESSION['rol_id'] == 1): ?>
            <a href="gestion_entidades.php">🏛️ Instituciones y Grupos</a>
        <?php endif; ?>
        
        <div class="user-info">
            <strong>Usuario:</strong> <?php echo htmlspecialchars($_SESSION['nombre']); ?><br>
            <strong>Rol:</strong> <?php echo htmlspecialchars($rol_nombre); ?><br><br>
            <a href="logout.php" style="padding: 0; color: #ff6b6b; border: none;">🚪 Cerrar Sesión</a>
        </div>
    </div>

    <div class="main-content">
        <div class="header-section">
            <h1>Guía de Aprendizaje: Herramientas Informáticas</h1>
            <span>Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong></span>
        </div>

        <?php if ($_SESSION['rol_id'] == 1): ?>
            <div class="admin-panel">
                <h3>🛠️ Panel de Instructor / Administrador</h3>
                <p>Gestión avanzada de la plataforma.</p>
                <a href="calificaciones.php" class="btn">Revisar Entregas</a>
                <a href="gestion_entidades.php" class="btn btn-blue">Gestionar Grupos</a>
            </div>
        <?php endif; ?>

        <h2>Contenido de los Módulos</h2>
        <div class="card-grid">
            <?php foreach ($lecciones as $leccion): ?>
            <div class="card">
                <div class="fase">Fase: <?php echo htmlspecialchars($leccion['fase']); ?></div>
                <h3><?php echo htmlspecialchars($leccion['titulo']); ?></h3>
                <p><?php echo htmlspecialchars($leccion['contenido']); ?></p>

                <?php if ($_SESSION['rol_id'] == 1): ?>
                    <a href="editar_leccion.php?id=<?php echo $leccion['id']; ?>" class="btn btn-blue">✏️ Editar Módulo</a>
                    <a href="admin_recursos.php?id=<?php echo $leccion['id']; ?>" class="btn">🖼️ Recurso / Juego</a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>
</html>