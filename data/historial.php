<?php
require_once '../config/conexion.php';

// Filtro
$filtro = isset($_GET['filtro']) ? $_GET['filtro'] : 'todos';

// Paginación
$por_pagina = 10;
$pagina_actual = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
$offset = ($pagina_actual - 1) * $por_pagina;

// Consultas para contar total
if ($filtro == 'activos') {
    $sql_count = "SELECT COUNT(DISTINCT p.id) as total
                  FROM prestamos p
                  WHERE p.estado = 1";
} else if ($filtro == 'pagados') {
    $sql_count = "SELECT COUNT(DISTINCT p.id) as total
                  FROM prestamos p
                  WHERE p.estado = 0";
} else {
    $sql_count = "SELECT COUNT(DISTINCT p.id) as total
                  FROM prestamos p";
}

$res_count = mysqli_query($conexion, $sql_count);
$fila_count = mysqli_fetch_assoc($res_count);
$total = $fila_count['total'] ?? 0;
$total_paginas = ceil($total / $por_pagina);

// Consultas con cálculo de abonos y monto restante (con paginación)
if ($filtro == 'activos') {
    $sql = "SELECT p.*, 
            COALESCE(SUM(a.monto_abono), 0) as total_abonado,
            (p.monto_prestamo - COALESCE(SUM(a.monto_abono), 0)) as monto_restante
            FROM prestamos p
            LEFT JOIN abonos a ON p.id = a.prestamo_id
            WHERE p.estado = 1
            GROUP BY p.id
            ORDER BY p.fecha_prestamo DESC
            LIMIT $por_pagina OFFSET $offset";
} else if ($filtro == 'pagados') {
    $sql = "SELECT p.*, 
            COALESCE(SUM(a.monto_abono), 0) as total_abonado,
            (p.monto_prestamo - COALESCE(SUM(a.monto_abono), 0)) as monto_restante
            FROM prestamos p
            LEFT JOIN abonos a ON p.id = a.prestamo_id
            WHERE p.estado = 0
            GROUP BY p.id
            ORDER BY p.fecha_prestamo DESC
            LIMIT $por_pagina OFFSET $offset";
} else {
    $sql = "SELECT p.*, 
            COALESCE(SUM(a.monto_abono), 0) as total_abonado,
            (p.monto_prestamo - COALESCE(SUM(a.monto_abono), 0)) as monto_restante
            FROM prestamos p
            LEFT JOIN abonos a ON p.id = a.prestamo_id
            GROUP BY p.id
            ORDER BY p.fecha_prestamo DESC
            LIMIT $por_pagina OFFSET $offset";
}

$resultado = mysqli_query($conexion, $sql);

// Totales para estadísticas (considerando abonos)
$stats = [
    'total_prestamos' => 0,
    'total_monto' => 0,
    'monto_activo' => 0,
    'monto_pagado' => 0
];

// Calcular estadísticas base
$sql_stats_correcto = "SELECT 
    COUNT(DISTINCT p.id) as total_prestamos,
    SUM(p.monto_prestamo) as total_monto
    FROM prestamos p";
$res_stats_correcto = mysqli_query($conexion, $sql_stats_correcto);
$stats_base = mysqli_fetch_assoc($res_stats_correcto);
$stats['total_prestamos'] = $stats_base['total_prestamos'] ?? 0;
$stats['total_monto'] = $stats_base['total_monto'] ?? 0;

// Calcular monto activo (restante de préstamos activos)
$sql_activo = "SELECT 
    p.id,
    p.monto_prestamo - COALESCE(SUM(a.monto_abono), 0) as monto_restante
    FROM prestamos p
    LEFT JOIN abonos a ON p.id = a.prestamo_id
    WHERE p.estado = 1
    GROUP BY p.id, p.monto_prestamo";
$res_activo = mysqli_query($conexion, $sql_activo);
$stats['monto_activo'] = 0;
while ($fila = mysqli_fetch_assoc($res_activo)) {
    $stats['monto_activo'] += floatval($fila['monto_restante']);
}

// MODIFICACIÓN: Calcular monto recuperado (préstamos pagados completos + abonos de préstamos activos)
$sql_recuperado = "SELECT 
    -- Sumar todos los préstamos marcados como pagados (estado = 0)
    (SELECT COALESCE(SUM(monto_prestamo), 0) 
     FROM prestamos 
     WHERE estado = 0) 
    +
    -- Sumar todos los abonos realizados en préstamos activos (estado = 1)
    (SELECT COALESCE(SUM(a.monto_abono), 0)
     FROM abonos a
     INNER JOIN prestamos p ON a.prestamo_id = p.id
     WHERE p.estado = 1) 
    as total_recuperado";

$res_recuperado = mysqli_query($conexion, $sql_recuperado);
$fila_recuperado = mysqli_fetch_assoc($res_recuperado);
$stats['monto_pagado'] = $fila_recuperado['total_recuperado'] ?? 0;

// Funciones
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
    <meta name="theme-color" content="#3A8C74">
    <link rel="icon" href="../public/images/icono.png" type="image/png">
    <title>Prestaito - Historial </title>
    <link rel="stylesheet" href="../public/css/base.css">
    <link rel="stylesheet" href="../public/css/historial.css">
    <link rel="stylesheet" href="../public/css/paginacion.css">
</head>
<body>
    <?php require_once '../includes/header.php' ?>
<div class="main">
    <div class="container-historial">
        <header class="header-historial">
            <div class="logo-historial">
                <div class="logo-icon">📜</div>
                <h1>Historial</h1>
            </div>
            <a href="../app/index.php" class="btn-volver">
                <span>←</span> Volver
            </a>
        </header>
        
        <!-- Estadísticas -->
        <div class="stats stats-historial">
            <div class="stat-card">
                <p class="stat-label">Total prestado</p>
                <p class="stat-value">$<?php echo number_format($stats['total_monto'] ?? 0, 0, ',', '.'); ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Recuperado</p>
                <p class="stat-value highlight-green">$<?php echo number_format($stats['monto_pagado'] ?? 0, 0, ',', '.'); ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Pendiente</p>
                <p class="stat-value highlight">$<?php echo number_format($stats['monto_activo'] ?? 0, 0, ',', '.'); ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Préstamos</p>
                <p class="stat-value"><?php echo $stats['total_prestamos'] ?? 0; ?></p>
            </div>
        </div>
        
        <!-- Filtros -->
        <div class="filtros">
            <a href="historial.php" class="filtro-btn <?php echo $filtro == 'todos' ? 'activo' : ''; ?>">
                Todos
            </a>
            <a href="historial.php?filtro=activos" class="filtro-btn <?php echo $filtro == 'activos' ? 'activo' : ''; ?>">
                Activos
            </a>
            <a href="historial.php?filtro=pagados" class="filtro-btn <?php echo $filtro == 'pagados' ? 'activo' : ''; ?>">
                Pagados
            </a>
        </div>
        
        <p class="section-title"><?php echo $total; ?> préstamo<?php echo $total != 1 ? 's' : ''; ?></p>
        
        <div class="prestamos-list">
            <?php if ($total > 0): ?>
                <?php while($p = mysqli_fetch_assoc($resultado)): ?>
                    <div class="prestamo-card <?php echo $p['estado'] == 0 ? 'pagado' : ''; ?>">
                        <div class="prestamo-info">
                            <div class="avatar <?php echo $p['estado'] == 0 ? 'avatar-pagado' : ''; ?>">
                                <?php echo getIniciales($p['nombre_persona']); ?>
                            </div>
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
                            <?php if ($p['estado'] == 1): ?>
                                <!-- Préstamo activo: mostrar monto restante -->
                                <p class="monto">
                                    $<?php echo number_format($monto_restante, 0, ',', '.'); ?>
                                </p>
                                <?php if ($total_abonado > 0): ?>
                                    <p class="monto-abonado">Abonado: $<?php echo number_format($total_abonado, 0, ',', '.'); ?></p>
                                    <p class="monto-original">Total: $<?php echo number_format($p['monto_prestamo'], 0, ',', '.'); ?></p>
                                <?php endif; ?>
                                <span class="estado-badge activo">Pendiente</span>
                            <?php else: ?>
                                <!-- Préstamo pagado: mostrar monto original -->
                                <p class="monto monto-pagado">
                                    $<?php echo number_format($p['monto_prestamo'], 0, ',', '.'); ?>
                                </p>
                                <?php if ($total_abonado > 0): ?>
                                    <p class="monto-abonado">Pagado en abonos</p>
                                <?php endif; ?>
                                <span class="estado-badge pagado">Pagado</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">📋</div>
                    <p>No hay préstamos para mostrar</p>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if ($total_paginas > 1): ?>
            <div class="paginacion">
                <?php if ($pagina_actual > 1): ?>
                    <a href="?filtro=<?php echo $filtro; ?>&pagina=<?php echo $pagina_actual - 1; ?>" class="paginacion-btn paginacion-prev">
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
                    <a href="?filtro=<?php echo $filtro; ?>&pagina=<?php echo $pagina_actual + 1; ?>" class="paginacion-btn paginacion-next">
                        Siguiente <span>→</span>
                    </a>
                <?php else: ?>
                    <span class="paginacion-btn paginacion-disabled">
                        Siguiente <span>→</span>
                    </span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once '../includes/footer.php'?>
</body>
</html>