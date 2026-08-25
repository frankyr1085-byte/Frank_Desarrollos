<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: dashboard.php");
    exit();
}

$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Actualizar Texto
    if (isset($_POST['actualizar_texto'])) {
        $sql = "UPDATE lecciones SET titulo = ?, fase = ?, contenido = ? WHERE id = ?";
        $pdo->prepare($sql)->execute([$_POST['titulo'], $_POST['fase'], $_POST['contenido'], $id]);
        $mensaje = "✅ Contenido actualizado correctamente.";
    }

    // 2. Subir Imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $directorio = "uploads/";
        if (!file_exists($directorio)) mkdir($directorio, 0777, true);
        
        $ruta = $directorio . time() . "_" . basename($_FILES['imagen']['name']);
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
            $pdo->prepare("INSERT INTO modulo_recursos (leccion_id, ruta_recurso, tipo) VALUES (?, ?, 'imagen')")->execute([$id, $ruta]);
            $mensaje = "✅ Imagen añadida.";
        }
    }

    // 3. Agregar Pregunta
    if (isset($_POST['nueva_pregunta'])) {
        $sql = "INSERT INTO preguntas (leccion_id, pregunta, opcion_a, opcion_b, opcion_c, respuesta_correcta) VALUES (?, ?, ?, ?, ?, ?)";
        $pdo->prepare($sql)->execute([$id, $_POST['preg'], $_POST['a'], $_POST['b'], $_POST['c'], $_POST['correcta']]);
        $mensaje = "✅ Pregunta de juego agregada.";
    }
}

// Obtener datos actuales
$leccion = $pdo->prepare("SELECT * FROM lecciones WHERE id = ?");
$leccion->execute([$id]);
$data = $leccion->fetch();

if (!$data) {
    die("Error: El módulo especificado no existe.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editor de Módulo - <?php echo $id; ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding: 20px; }
        .container { width: 100%; max-width: 800px; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .section { border-bottom: 1px solid #eee; padding-bottom: 20px; margin-bottom: 20px; }
        input, textarea, select { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn { background: #39A900; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; font-weight: bold; }
        .btn-blue { background: #00324D; }
        .grid-options { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h2>🛠️ Editor de Módulo: <?php echo htmlspecialchars($data['titulo']); ?></h2>
    <?php if($mensaje) echo "<p style='color:green; font-weight:bold;'>$mensaje</p>"; ?>

    <form method="POST" class="section">
        <input type="hidden" name="actualizar_texto" value="1">
        <label>Fase:</label>
        <input type="text" name="fase" value="<?php echo htmlspecialchars($data['fase']); ?>" required>
        <label>Título:</label>
        <input type="text" name="titulo" value="<?php echo htmlspecialchars($data['titulo']); ?>" required>
        <label>Contenido:</label>
        <textarea name="contenido" rows="5" required><?php echo htmlspecialchars($data['contenido']); ?></textarea>
        <button type="submit" class="btn">Actualizar Texto</button>
    </form>

    <form method="POST" enctype="multipart/form-data" class="section">
        <h3>🖼️ Añadir Imagen Multimedia</h3>
        <input type="file" name="imagen" accept="image/*" required>
        <button type="submit" class="btn btn-blue">Subir e Insertar</button>
    </form>

    <form method="POST" class="section">
        <input type="hidden" name="nueva_pregunta" value="1">
        <h3>🎮 Configurar Juego (Preguntas)</h3>
        <input type="text" name="preg" placeholder="Pregunta técnica..." required>
        <div class="grid-options">
            <input type="text" name="a" placeholder="Opción A" required>
            <input type="text" name="b" placeholder="Opción B" required>
            <input type="text" name="c" placeholder="Opción C" required>
        </div>
        <label>Respuesta Correcta:</label>
        <select name="correcta" required>
            <option value="A">Opción A</option>
            <option value="B">Opción B</option>
            <option value="C">Opción C</option>
        </select>
        <button type="submit" class="btn btn-blue">Añadir al Banco de Juegos</button>
    </form>

    <a href="dashboard.php" style="color: #00324D; font-weight: bold;">← Finalizar y Volver al Dashboard</a>
</div>
</body>
</html>