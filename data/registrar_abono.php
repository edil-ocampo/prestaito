<?php
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Recibir datos
    $prestamo_id = intval($_POST['prestamo_id']);
    $monto_abono = floatval($_POST['monto_abono']);
    $fecha_abono = $_POST['fecha_abono'];
    
    // Validar campos
    if ($prestamo_id <= 0 || $monto_abono <= 0 || empty($fecha_abono)) {
        header('Location: ../app/index.php?error=campos');
        exit;
    }
    
    // Verificar que el préstamo existe y está activo
    $sql_verificar = "SELECT monto_prestamo, estado FROM prestamos WHERE id = $prestamo_id";
    $resultado_verificar = mysqli_query($conexion, $sql_verificar);
    
    if (!$resultado_verificar || mysqli_num_rows($resultado_verificar) == 0) {
        header('Location: ../app/index.php?error=prestamo_no_existe');
        exit;
    }
    
    $prestamo = mysqli_fetch_assoc($resultado_verificar);
    
    if ($prestamo['estado'] != 1) {
        header('Location: ../app/index.php?error=prestamo_inactivo');
        exit;
    }
    
    // Verificar que el monto del abono no exceda el monto del préstamo
    // Calcular total abonado
    $sql_abonos = "SELECT SUM(monto_abono) as total_abonado FROM abonos WHERE prestamo_id = $prestamo_id";
    $resultado_abonos = mysqli_query($conexion, $sql_abonos);
    $fila_abonos = mysqli_fetch_assoc($resultado_abonos);
    $total_abonado = $fila_abonos['total_abonado'] ?? 0;
    $monto_restante = $prestamo['monto_prestamo'] - $total_abonado;
    
    if ($monto_abono > $monto_restante) {
        header('Location: ../app/index.php?error=monto_excedido');
        exit;
    }
    
    // Limpiar datos
    $fecha_abono = mysqli_real_escape_string($conexion, $fecha_abono);
    
    // Insertar abono
    $sql = "INSERT INTO abonos (prestamo_id, monto_abono, fecha_abono) 
            VALUES ($prestamo_id, $monto_abono, '$fecha_abono')";
    
    if (mysqli_query($conexion, $sql)) {
        // Verificar si el préstamo está completamente pagado
        $nuevo_total_abonado = $total_abonado + $monto_abono;
        if ($nuevo_total_abonado >= $prestamo['monto_prestamo']) {
            // Marcar préstamo como pagado automáticamente
            $sql_update = "UPDATE prestamos SET estado = 0 WHERE id = $prestamo_id";
            mysqli_query($conexion, $sql_update);
            header('Location: ../app/index.php?exito=abono_completo');
        } else {
            header('Location: ../app/index.php?exito=abono_registrado');
        }
    } else {
        header('Location: ../app/index.php?error=db');
    }
    
} else {
    header('Location: ../app/index.php');
}

exit;
?>

