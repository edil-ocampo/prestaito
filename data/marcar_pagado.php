<?php
require_once '../config/conexion.php';

if (isset($_GET['id'])) {
    
    $id = intval($_GET['id']);
    
    if ($id > 0) {
        $sql = "UPDATE prestamos SET estado = 0 WHERE id = $id";
        mysqli_query($conexion, $sql);
        header('Location: ../app/index.php?exito=pagado');
        exit;
    }
}


header('Location: ../app/index.php');
exit;
?>