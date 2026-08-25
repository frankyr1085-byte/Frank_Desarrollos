<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: dashboard.php");
    exit();
}

$mensaje = '';

// 1. Crear Institución
if (isset($_POST['crear_institucion'])) {
    $nombre_inst = trim($_POST['nombre_institucion'] ?? '');
    if (!empty($nombre_inst)) {
        $sql = "INSERT INTO instituciones (nombre) VALUES (?)";
        if ($pdo->prepare($sql)->execute([$nombre_inst])) {
            $mensaje = "✅ Institución creada con éxito.";
        }
    }
}

// 2. Crear Grupo
if (isset($_POST['crear_grupo'])) {
    $nombre_grupo = trim($_POST['nombre_grupo'] ?? '');
    $id_inst = $_POST['id_institucion'] ?? '';
    if (!empty($nombre_grupo) && !empty($id_inst)) {
        $sql = "INSERT INTO grupos (nombre_grupo, institucion_id) VALUES (?, ?)";
        if ($pdo->prepare($sql)->execute([$nombre_grupo, $id_inst])) {
            $mensaje = "✅ Grupo asignado correctamente.";
        }
    }
}

$instituciones = $pdo->query("SELECT * FROM instituciones")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Instituciones y Grupos</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .admin-container { max-width: 600px; margin: 30px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .section { margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 20px; }
        input, select, button { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { background: #39A900; color: white; border: none; font-weight: bold; cursor: pointer; }
        h3 { color: #00324D; }
    </style>
</head>
<body>
    <div class="admin-container">
        <h2>🏛️ Gestión de Entidades</h2>
        <?php if($mensaje) echo "<p style='color: green; font-weight: bold;'>$mensaje</p>"; ?>

        <div class="section">
            <h3>Nueva Institución</h3>
            <form method="POST">
                <input type="hidden" name="crear_institucion" value="1">
                <input type="text" name="nombre_institucion" placeholder="Nombre de la Institución (ej: SENA)" required>
                <button type="submit" style="background: #00324D;">Registrar Institución</button>
            </form>
        </div>

        <div class="section">
            <h3>Nuevo Grupo / Ficha</h3>
            <form method="POST">
                <input type="hidden" name="crear_grupo" value="1">
                <select name="id_institucion" required>
                    <option value="">Seleccionar Institución...</option>
                    <?php foreach($instituciones as $inst): ?>
                        <option value="<?php echo $inst['id']; ?>"><?php echo htmlspecialchars($inst['nombre']); ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="nombre_grupo" placeholder="Nombre del Grupo (ej: ADSO 255500)" required>
                <button type="submit">Registrar Grupo</button>
            </form>
        </div>

        <a href="dashboard.php" style="color: #39A900; text-decoration: none; font-weight: bold;">← Volver al Dashboard</a>
    </div>
</body>
</html>