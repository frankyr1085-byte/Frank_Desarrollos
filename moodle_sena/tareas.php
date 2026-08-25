<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['archivo_tarea'])) {
    $leccion_id = $_POST['leccion_id'];
    $usuario_id = $_SESSION['usuario_id'];
    
    // Configuración de subida
    $directorio = "uploads/";
    $nombre_archivo = basename($_FILES["archivo_tarea"]["name"]);
    $ruta_final = $directorio . time() . "_" . $nombre_archivo; // Evita nombres duplicados

    // Validar y mover el archivo
    if (move_uploaded_file($_FILES["archivo_tarea"]["tmp_name"], $ruta_final)) {
        $sql = "INSERT INTO entregas (usuario_id, leccion_id, archivo_path) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$usuario_id, $leccion_id, $ruta_final])) {
            $mensaje = "✅ Tarea entregada correctamente.";
        }
    } else {
        $mensaje = "❌ Error al subir el archivo.";
    }
}

// Obtener lecciones para el desplegable
$lecciones = $pdo->query("SELECT id, titulo FROM lecciones")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subir Tarea</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 40px; }
        .form-container { background: white; padding: 25px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .btn-enviar { background: #39A900; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; }
        select, input { width: 100%; margin-bottom: 20px; padding: 10px; box-sizing: border-box; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>📝 Entregar Tarea</h2>
        <?php if($mensaje) echo "<p>$mensaje</p>"; ?>
        
        <form action="tareas.php" method="POST" enctype="multipart/form-data">
            <label>Selecciona la Lección:</label>
            <select name="leccion_id" required>
                <?php foreach ($lecciones as $l): ?>
                    <option value="<?php echo $l['id']; ?>"><?php echo htmlspecialchars($l['titulo']); ?></option>
                <?php endforeach; ?>
            </select>

            <label>Adjuntar documento (PDF, Word, Imagen):</label>
            <input type="file" name="archivo_tarea" required>

            <button type="submit" class="btn-enviar">Subir Entregable</button>
        </form>
        <br>
        <a href="dashboard.php">Volver al Dashboard</a>
    </div>
</body>
</html>