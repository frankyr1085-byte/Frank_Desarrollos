<?php
require 'conexion.php';
$mensaje = '';

// Obtener datos para los selects
$instituciones = $pdo->query("SELECT * FROM instituciones")->fetchAll();
$grupos = $pdo->query("SELECT * FROM grupos")->fetchAll();

// ... código anterior ...
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $inst_id = $_POST['institucion_id']; // Asegúrate de recibir estos del formulario
    $grupo_id = $_POST['grupo_id'];
    $rol = 2; 

    // Esta es la línea que fallaba porque no encontraba 'institucion_id' en la DB
    $sql = "INSERT INTO usuarios (nombre, correo, password, rol_id, institucion_id, grupo_id) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$nombre, $correo, $password, $rol, $inst_id, $grupo_id])) {
        $mensaje = "✅ Registro exitoso.";
    } else {
        $mensaje = "❌ Error al registrar.";
    }
}
// ... resto del archivo ...
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Aula Virtual</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-box">
        <h2>Crear Cuenta</h2>
        <?php if($mensaje) echo "<p class='mensaje'>$mensaje</p>"; ?>
        
        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="email" name="correo" placeholder="Correo SENA" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            
            <select name="institucion_id" required>
                <option value="">Selecciona Institución</option>
                <?php foreach($instituciones as $i): ?>
                    <option value="<?= $i['id'] ?>"><?= $i['nombre'] ?></option>
                <?php endforeach; ?>
            </select>

            <select name="grupo_id" required>
                <option value="">Selecciona tu Grupo</option>
                <?php foreach($grupos as $g): ?>
                    <option value="<?= $g['id'] ?>"><?= $g['nombre_grupo'] ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Registrarse</button>
        </form>
        <br>
        <a href="login.php">Volver al inicio de sesión</a>
    </div>
</body>
</html>