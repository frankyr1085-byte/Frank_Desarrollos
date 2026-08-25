<?php
session_start();
require 'conexion.php';

if (isset($_SESSION['log_id'])) {
    $log_id = $_SESSION['log_id'];
    
    // Calcular diferencia de tiempo
    $sql = "UPDATE historial_acceso 
            SET fecha_salida = NOW(), 
                duracion_segundos = TIMESTAMPDIFF(SECOND, fecha_ingreso, NOW()) 
            WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$log_id]);
}
?>