<?php
require_once '../config/conexion.php';

// Paginación
$por_pagina = 10;
$pagina_actual = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
$offset = ($pagina_actual - 1) * $por_pagina;

// Obtener total de préstamos activos
$sql_count = "SELECT COUNT(DISTINCT p.id) as total
              FROM prestamos p
              WHERE p.estado = 1";
$res_count = mysqli_query($conexion, $sql_count);
$fila_count = mysqli_fetch_assoc($res_count);
$total_prestamos = $fila_count['total'] ?? 0;
$total_paginas = ceil($total_prestamos / $por_pagina);

// Obtener préstamos activos con monto restante (con paginación)
$sql = "SELECT p.*, 
        COALESCE(SUM(a.monto_abono), 0) as total_abonado,
        (p.monto_prestamo - COALESCE(SUM(a.monto_abono), 0)) as monto_restante
        FROM prestamos p
        LEFT JOIN abonos a ON p.id = a.prestamo_id
        WHERE p.estado = 1
        GROUP BY p.id
        ORDER BY p.fecha_prestamo DESC
        LIMIT $por_pagina OFFSET $offset";
$resultado = mysqli_query($conexion, $sql);

// Calcular total monto restante (solo lo que falta por pagar)
$sql_total = "SELECT 
              p.id,
              p.monto_prestamo - COALESCE(SUM(a.monto_abono), 0) as monto_restante
              FROM prestamos p
              LEFT JOIN abonos a ON p.id = a.prestamo_id
              WHERE p.estado = 1
              GROUP BY p.id, p.monto_prestamo";
$res_total = mysqli_query($conexion, $sql_total);
$total_monto = 0;
while ($fila = mysqli_fetch_assoc($res_total)) {
    $total_monto += floatval($fila['monto_restante']);
}

// Función para iniciales
function getIniciales($nombre) {
    $palabras = explode(' ', $nombre);
    $iniciales = '';
    $contador = 0;
    foreach ($palabras as $palabra) {
        if ($contador < 2) {
            $iniciales .= strtoupper(substr($palabra, 0, 1));
            $contador++;
        }
    }
    return $iniciales;
}

// Función para fecha
function formatFecha($fecha) {
    $meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 
              'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    $timestamp = strtotime($fecha);
    return date('j', $timestamp) . ' ' . $meses[date('n', $timestamp) - 1] . ' ' . date('Y', $timestamp);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
        <!-- <meta name="theme-color" content="#3A8C74"> -->
    <!-- <meta name="apple-mobile-web-app-status-bar-style" content="default"> -->
    <title>Prestaito - Inicio</title>
    <link rel="icon" href="../public/images/icono.png" type="image/png">
    <link rel="stylesheet" href="../public/css/base.css">
    <link rel="stylesheet" href="../public/css/index.css">
    <link rel="stylesheet" href="../public/css/paginacion.css">
</head>
<body>
<?php include '../includes/header.php'; ?>

<div class="main">
    <div class="container-index">
         <!-- Mensajes -->
        <?php if (isset($_GET['exito'])): ?>
            <div class="alerta exito">
                <span class="alerta-texto">
                    <?php 
                    if ($_GET['exito'] == 'registrado') echo 'Préstamo registrado correctamente';
                    else if ($_GET['exito'] == 'pagado') echo '¡Excelente! Préstamo marcado como pagado';
                    else if ($_GET['exito'] == 'abono_registrado') echo 'Abono registrado correctamente';
                    else if ($_GET['exito'] == 'abono_completo') echo '¡Préstamo completado! El abono cubrió el monto total';
                    ?>
                </span>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alerta error">
                <span class="alerta-texto">
                    <?php 
                    if ($_GET['error'] == 'campos') echo 'Completa todos los campos';
                    else if ($_GET['error'] == 'monto_excedido') echo 'El monto del abono excede el monto restante del préstamo';
                    else if ($_GET['error'] == 'prestamo_no_existe') echo 'El préstamo no existe';
                    else if ($_GET['error'] == 'prestamo_inactivo') echo 'El préstamo ya está pagado';
                    else echo 'Error al procesar';
                    ?>
                </span>
            </div>
        <?php endif; ?>
        <header class="header-index">
            <div class="logo-index">
                <div class="logo-icon">$</div>
                <h1>Préstamos</h1>
            </div>
            <button class="btn-nuevo" onclick="openModal()">
                <span>+</span> Nuevo
            </button>
        </header>
        
        <div class="stats">
            <div class="stat-card">
                <p class="stat-label">Préstamos activos</p>
                <p class="stat-value"><?= $total_prestamos ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Total pendiente</p>
                <p class="stat-value highlight">$<?= number_format($total_monto, 0, ',', '.') ?></p>
            </div>
        </div>
        
        <p class="section-title">Préstamos pendientes</p>
        
        <div class="prestamos-list">
            <?php if ($total_prestamos > 0): ?>
                <?php 
                $mostrados = 0;
                while($p = mysqli_fetch_assoc($resultado)): 
                    $mostrados++;
                ?>
                    <div class="prestamo-card">
                        <div class="prestamo-info">
                            <div class="avatar"><?php echo getIniciales($p['nombre_persona']); ?></div>
                            <div class="prestamo-details">
                                <h3><?php echo htmlspecialchars($p['nombre_persona']); ?></h3>
                                <p class="prestamo-meta"><?php echo formatFecha($p['fecha_prestamo']); ?></p>
                                <?php if (!empty($p['nota'])): ?>
                                    <p class="prestamo-nota"><?php echo htmlspecialchars($p['nota']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="prestamo-monto">
                            <?php 
                            $monto_restante = floatval($p['monto_restante']);
                            $total_abonado = floatval($p['total_abonado']);
                            ?>
                            <p class="monto">$<?php echo number_format($monto_restante, 0, ',', '.'); ?></p>
                            <?php if ($total_abonado > 0): ?>
                                <p class="monto-abonado">Abonado: $<?php echo number_format($total_abonado, 0, ',', '.'); ?></p>
                            <?php endif; ?>
                            <div class="prestamo-acciones">
                                <button class="btn-pagado" 
                                        onclick="confirmarPago(<?php echo $p['id']; ?>, '<?php echo htmlspecialchars($p['nombre_persona']); ?>', '<?php echo number_format($monto_restante, 0, ',', '.'); ?>')">
                                    Marcar pagado
                                </button>
                                <button class="btn-abonar" 
                                        onclick="abrirModalAbono(<?php echo $p['id']; ?>, '<?php echo htmlspecialchars($p['nombre_persona']); ?>', <?php echo $monto_restante; ?>)">
                                    Abonar
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">✨</div>
                    <p>No tienes préstamos pendientes</p>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if ($total_paginas > 1): ?>
            <div class="paginacion">
                <?php if ($pagina_actual > 1): ?>
                    <a href="?pagina=<?php echo $pagina_actual - 1; ?>" class="paginacion-btn paginacion-prev">
                        <span>←</span> Anterior
                    </a>
                <?php else: ?>
                    <span class="paginacion-btn paginacion-disabled">
                        <span>←</span> Anterior
                    </span>
                <?php endif; ?>
                
                <div class="paginacion-info">
                    Página <?php echo $pagina_actual; ?> de <?php echo $total_paginas; ?>
                </div>
                
                <?php if ($pagina_actual < $total_paginas): ?>
                    <a href="?pagina=<?php echo $pagina_actual + 1; ?>" class="paginacion-btn paginacion-next">
                        Siguiente <span>→</span>
                    </a>
                <?php else: ?>
                    <span class="paginacion-btn paginacion-disabled">
                        Siguiente <span>→</span>
                    </span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <a href="../data/historial.php" class="link-historial">Ver historial completo →</a>
    </div>
</div>
    <!-- Modal Confirmar Pago -->
    <div class="modal-overlay" id="modal-confirmar">
        <div class="modal modal-confirmar">
            <div class="confirmar-icono">✓</div>
            <h2>¿Marcar como pagado?</h2>
            <p class="confirmar-detalle">
                <span id="confirmar-nombre"></span> te pagó 
                <strong>$<span id="confirmar-monto"></span></strong>
            </p>
            <div class="modal-actions">
                <button type="button" class="btn-cancelar" onclick="cerrarConfirmar()">
                    Cancelar
                </button>
                <a href="#" id="btn-confirmar-pago" class="btn-confirmar-si">
                    Sí, está pagado
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Abonar -->
    <div class="modal-overlay" id="modal-abonar">
        <div class="modal">
            <div class="modal-handle"></div>
            <h2>Registrar abono</h2>
            <p class="abono-info">Préstamo de <strong id="abono-nombre"></strong></p>
            
            <form action="../data/registrar_abono.php" method="POST">
                <input type="hidden" id="abono-prestamo-id" name="prestamo_id" required>
                <div class="form-group">
                    <label for="monto_abono">Monto del abono</label>
                    <input type="number" id="monto_abono" name="monto_abono" required 
                           placeholder="0" inputmode="numeric" step="0.01" min="0.01">
                </div>
                <div class="form-group">
                    <label for="fecha_abono">Fecha del abono</label>
                    <input type="date" id="fecha_abono" name="fecha_abono" required 
                           value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-cancelar" onclick="cerrarModalAbono()">
                        Cancelar
                    </button>
                    <button type="submit" class="btn-guardar">
                        Guardar abono
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal-overlay" id="modal">
        <div class="modal">
            <div class="modal-handle"></div>
            <h2>Registrar préstamo</h2>
            
            <form action="../data/registrar_prestamo.php" method="POST">
                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" required 
                           placeholder="¿A quién le prestas?" autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="monto">Monto</label>
                    <input type="number" id="monto" name="monto" required 
                           placeholder="0" inputmode="numeric">
                </div>
                <div class="form-group">
                    <label for="fecha">Fecha</label>
                    <input type="date" id="fecha" name="fecha" required 
                           value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label for="nota">Notas (opcional)</label>
                    <textarea id="nota" name="nota" placeholder="Detalles adicionales..."></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-cancelar" onclick="closeModal()">
                        Cancelar
                    </button>
                    <button type="submit" class="btn-guardar">
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php require_once '../includes/footer.php'?>
    <script src="../public/js/index.js"></script>
</body>
</html>