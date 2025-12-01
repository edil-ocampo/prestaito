<link rel="stylesheet" href="../public/css/base.css">
<link rel="stylesheet" href="../public/css/header.css">
<?php include 'loading.php'; ?>

<header class="header">
    <div class="container-header">
        <div class="logo-header">
            <img src="../public/images/logo.png" alt="Logo Prestaito" class="logo-desktop">
            <img src="../public/images/logo.png" alt="Logo Prestaito" class="logo-mobile">
        </div>

        <nav class="nav" id="navMenu">
            <a href="../app/index.php">Inicio</a>
            <a href="../data/historial.php">Historial</a>
            <a href="../data/historial.php?filtro=activos">Activos</a>
            <a href="../data/historial.php?filtro=pagados">Pagados</a>
        </nav>

        <button class="hamburger" id="hamburgerBtn">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>
<div class="overlay" id="overlay"></div>

<script src="../public/js/header.js"></script>