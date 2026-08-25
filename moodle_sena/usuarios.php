<?php
session_start();
require 'conexion.php';

// Protección de ruta: Solo administradores
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: dashboard.php");
    exit();
}

$mensaje = '';

// LÓGICA PARA ELIMINAR O CAMBIAR ROL
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['eliminar_id'])) {
        $id = $_POST['eliminar_id'];
        $sql = "DELETE FROM usuarios WHERE id = ? AND id != ?"; // Evita que el admin se borre a sí mismo
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$id, $_SESSION['usuario_id']])) {
            $mensaje = "Usuario eliminado correctamente.";
        }
    }

    if (isset($_POST['cambiar_rol_id'])) {
        $id = $_POST['cambiar_rol_id'];
        $nuevo_rol = $_POST['nuevo_rol'];
        $sql = "UPDATE usuarios SET rol_id = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nuevo_rol, $id]);
        $mensaje = "Rol actualizado con éxito.";
    }
}

// OBTENER LISTA DE USUARIOS Y ROLES
$usuarios = $pdo->query("SELECT u.*, r.nombre as rol_nombre FROM usuarios u JOIN roles r ON u.rol_id = r.id")->fetchAll();
$roles = $pdo->query("SELECT * FROM roles")->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios - Admin</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #00324D; color: white; }
        .btn { padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer; color: white; }
        .btn-delete { background: #dc3545; }
        .btn-update { background: #39A900; }
        .alert { padding: 10px; background: #d4edda; color: #155724; margin-bottom: 20px; border-radius: 4px; }
    </style>
</head>
<body>

<div class="container">
    <h2>👥 Gestión de Usuarios Registrados</h2>
    <?php if($mensaje) echo "<div class='alert'>$mensaje</div>"; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol Actual</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo htmlspecialchars($u['nombre']); ?></td>
                <td><?php echo htmlspecialchars($u['correo']); ?></td>
                <td><strong><?php echo $u['rol_nombre']; ?></strong></td>
                <td>
                    <form method="POST" style="display:inline-block;">
                        <input type="hidden" name="cambiar_rol_id" value="<?php echo $u['id']; ?>">
                        <select name="nuevo_rol">
                            <?php foreach ($roles as $r): ?>
                                <option value="<?php echo $r['id']; ?>" <?php if($r['id'] == $u['rol_id']) echo 'selected'; ?>>
                                    <?php echo $r['nombre']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-update">Actualizar</button>
                    </form>

                    <?php if($u['id'] != $_SESSION['usuario_id']): ?>
                    <form method="POST" style="display:inline-block;" onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
                        <input type="hidden" name="eliminar_id" value="<?php echo $u['id']; ?>">
                        <button type="submit" class="btn btn-delete">Eliminar</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <a href="dashboard.php" style="text-decoration:none; color:#00324D; font-weight:bold;">← Volver al Dashboard</a>
</div>

</body>
</html>