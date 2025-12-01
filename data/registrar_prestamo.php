<?php
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Recibir datos
    $nombre = trim($_POST['nombre']);
    $monto = floatval($_POST['monto']);
    $fecha = $_POST['fecha'];
    $nota = trim($_POST['nota']);
    
    // Validar campos
    if (empty($nombre) || $monto <= 0 || empty($fecha)) {
        header('Location: index.php?error=campos');
        exit;
    }
    
    // Limpiar datos
    $nombre = mysqli_real_escape_string($conexion, $nombre);
    $nota = mysqli_real_escape_string($conexion, $nota);
    $fecha = mysqli_real_escape_string($conexion, $fecha);
    
    // Insertar
    $sql = "INSERT INTO prestamos (nombre_persona, monto_prestamo, fecha_prestamo, estado, nota) 
            VALUES ('$nombre', $monto, '$fecha', 1, '$nota')";
    
    if (mysqli_query($conexion, $sql)) {
        header('Location: ../app/index.php?exito=registrado');
    } else {
        header('Location: ../app/index.php?error=db');
    }
    
} else {
    header('Location: ../app/index.php');
}

exit;
?>