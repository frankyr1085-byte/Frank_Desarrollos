<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: dashboard.php");
    exit();
}

$leccion_id = $_GET['id'] ?? null;
if (!$leccion_id) {
    header("Location: dashboard.php");
    exit();
}

$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Manejo de Imágenes
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $directorio = "uploads/";
        if (!file_exists($directorio)) mkdir($directorio, 0777, true);

        $ruta = $directorio . time() . "_" . basename($_FILES['imagen']['name']);
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
            $sql = "INSERT INTO modulo_recursos (leccion_id, ruta_recurso, tipo) VALUES (?, ?, 'imagen')";
            $pdo->prepare($sql)->execute([$leccion_id, $ruta]);
            $mensaje = "✅ Imagen subida correctamente.";
        }
    }

    // Manejo de Preguntas
    if (isset($_POST['nueva_pregunta'])) {
        $sql = "INSERT INTO preguntas (leccion_id, pregunta, opcion_a, opcion_b, opcion_c, respuesta_correcta) VALUES (?, ?, ?, ?, ?, ?)";
        $pdo->prepare($sql)->execute([
            $leccion_id, 
            $_POST['pregunta'], 
            $_POST['op_a'], 
            $_POST['op_b'], 
            $_POST['op_c'], 
            $_POST['correcta']
        ]);
        $mensaje = "✅ Pregunta añadida al juego.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar Recursos</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .section { background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; max-width: 600px; margin: 20px auto; }
        input, select, textarea, button { width: 100%; margin: 8px 0; padding: 10px; box-sizing: border-box; }
        .btn { background: #39A900; color: white; border: none; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="section">
        <h2>Recursos - Módulo #<?php echo htmlspecialchars($leccion_id); ?></h2>
        <?php if($mensaje) echo "<p style='color:green;'>$mensaje</p>"; ?>

        <h3>🖼️ Agregar Imagen al Módulo</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="imagen" accept="image/*" required>
            <button type="submit" class="btn">Subir Imagen</button>
        </form>

        <hr style="margin: 20px 0;">

        <h3>🎮 Configurar Juego de Preguntas</h3>
        <form method="POST">
            <input type="hidden" name="nueva_pregunta" value="1">
            <textarea name="pregunta" placeholder="Escribe la pregunta aquí..." required></textarea>
            <input type="text" name="op_a" placeholder="Opción A" required>
            <input type="text" name="op_b" placeholder="Opción B" required>
            <input type="text" name="op_c" placeholder="Opción C" required>
            <select name="correcta" required>
                <option value="A">Correcta: A</option>
                <option value="B">Correcta: B</option>
                <option value="C">Correcta: C</option>
            </select>
            <button type="submit" class="btn" style="background:#00324D;">Añadir Pregunta</button>
        </form>
        <br>
        <a href="dashboard.php" style="color: #00324D; font-weight: bold;">← Volver al Dashboard</a>
    </div>
</body>
</html>