<?php
session_start();
require 'conexion.php';

$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo   = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($correo) && !empty($password)) {
        $sql = "SELECT * FROM usuarios WHERE correo = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$correo]);
        $user = $stmt->fetch();

        if ($user) {
            $passwordValida = password_verify($password, $user['password']) || ($password === $user['password']);

            if ($passwordValida) {
                // Actualiza a hash de ser necesario
                if ($password === $user['password']) {
                    $nuevoHash = password_hash($password, PASSWORD_BCRYPT);
                    $updateStmt = $pdo->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
                    $updateStmt->execute([$nuevoHash, $user['id']]);
                }

                $_SESSION['usuario_id'] = $user['id'];
                $_SESSION['nombre']     = $user['nombre'];
                $_SESSION['rol_id']     = $user['rol_id'];
                $_SESSION['grupo_id']   = $user['grupo_id'] ?? null;

                // Historial de acceso
                $stmtLog = $pdo->prepare("INSERT INTO historial_acceso (usuario_id, fecha_ingreso) VALUES (?, NOW())");
                $stmtLog->execute([$user['id']]);
                $_SESSION['log_id'] = $pdo->lastInsertId();

                header("Location: dashboard.php");
                exit();
            } else {
                $mensaje = "❌ La contraseña es incorrecta.";
            }
        } else {
            $mensaje = "❌ El correo no está registrado.";
        }
    } else {
        $mensaje = "⚠️ Completa todos los campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - SENA Moodle</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-box">
        <img src="https://upload.wikimedia.org/wikipedia/commons/8/83/SENA_logo.svg" width="80" alt="Logo SENA">
        <h2>Iniciar Sesión</h2>
        
        <?php if (!empty($mensaje)): ?>
            <p style="color: #dc3545; font-size: 14px; background: #f8d7da; padding: 8px; border-radius: 4px;">
                <?php echo $mensaje; ?>
            </p>
        <?php endif; ?>
        
        <form method="POST">
            <input type="email" name="correo" placeholder="Correo electrónico" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Entrar</button>
        </form>
        <br>
        <a href="registro.php">¿No tienes cuenta? Regístrate aquí</a>
    </div>
</body>
</html>