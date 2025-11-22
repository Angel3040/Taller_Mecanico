<?php 
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - UNACH</title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
<div class="container">
   <!-- SIDEBAR -->
    <?php 
    define('ALLOW_INCLUDE', true);
    include 'sidebar.php';
    ?>
    <!-- CONTENIDO PRINCIPAL -->
    <div class="main">
        <header class="header">
            <div class="titulo"><i class="fa-solid fa-gear"></i> Administración</div>
            <div class="user-info">
                <i class="fa-solid fa-sack-dollar"></i> <span>CAJA</span> &nbsp; $0 &nbsp;&nbsp;
                <img src="assets/imagenes/user.png" alt="Usuario" class="avatar">
            </div>
        </header>
        <main>

<?php
// MAPEO DE PAGINAS
$page_map = [
    'reparaciones_curso' => 'reparaciones/reparaciones_curso.php',
    'reparaciones_concluidas' => 'reparaciones/reparaciones_concluidas.php',
    'productos' => 'repuestos/productos.php',
    'clientes' => 'clientes/clientes.php',
    'reporte_fechas' => 'reportes/reporte_fechas.php',
    'empresa' => 'configuracion/empresa.php',
];

if (isset($_GET['page'])) {
    $page = $_GET['page'];

    if (isset($page_map[$page]) && file_exists($page_map[$page])) {
        include $page_map[$page];
    } else {
        echo "<h2>Página no encontrada</h2>";
    }
} else {
    // CONTENIDO PRINCIPAL (MENÚ)
?>

    <h2>MENÚ PRINCIPAL</h2>

    <div class="cards">
        <a href="#" class="card usuarios">
            <i class="fa-solid fa-users"></i>
            <h3>Clientes</h3>
            <span>Más info →</span>
        </a>

        <a href="#" class="card configuracion">
            <i class="fa-solid fa-building"></i>
            <h3>Configuración empresa</h3>
            <span>Más info →</span>
        </a>

        <a href="dashboard.php?page=reparaciones_curso" class="card reparacion">
            <i class="fa-solid fa-screwdriver-wrench"></i>
            <h3>Reparaciones en curso</h3>
            <span>Más info →</span>
        </a>

        <a href="dashboard.php?page=reparaciones_concluidas" class="card concluidas">
            <i class="fa-solid fa-check-circle"></i>
            <h3>Reparaciones concluidas</h3>
            <span>Más info →</span>
        </a>

        <a href="#" class="card calculadora">
            <i class="fa-solid fa-calculator"></i>
            <h3>Reportes</h3>
            <span>Más info →</span>
        </a>
    </div>

<?php } // cierre del else ?>
</main>
</div>

<script>
document.querySelectorAll('.submenu-toggle > a').forEach(menu => {
    menu.addEventListener('click', function(e) {
        e.preventDefault();
        const parent = this.parentElement;
        parent.classList.toggle('open');

        const submenu = parent.querySelector('.submenu');
        submenu.style.display = submenu.style.display === "block" ? "none" : "block";
    });
});
</script>

</body>
</html>
