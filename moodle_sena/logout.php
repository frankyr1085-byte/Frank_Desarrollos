<?php
session_start();
require 'conexion.php';

// Registrar la hora de salida si existe log activo
if (isset($_SESSION['log_id'])) {
    $log_id = $_SESSION['log_id'];
    $sql = "UPDATE historial_acceso 
            SET fecha_salida = NOW(), 
                duracion_segundos = TIMESTAMPDIFF(SECOND, fecha_ingreso, NOW()) 
            WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$log_id]);
}

session_unset();
session_destroy();

header("Location: login.php");
exit();
?>