<?php  
// Evita acceso directo
if (!defined('ALLOW_INCLUDE')) {
    die("Acceso denegado.");
}

// Ruta base (permite usar sidebar desde subcarpetas)
$base = dirname($_SERVER['SCRIPT_NAME']);
if (str_contains($base, '/reparaciones')) {
    $ruta = '../';
} else {
    $ruta = '';
}
?>

<aside class="sidebar">
    <div class="logo-container">
        <img src="<?php echo $ruta; ?>assets/imagenes/unach_logo.png" alt="Logo UNACH">
    </div>

    <h2>Administración</h2>
    <p>EQUIPO 5</p>

    <ul>

        <!-- Inicio -->
        <li><a href="<?php echo $ruta; ?>dashboard.php"><i class="fa-solid fa-house"></i> Inicio</a></li>

        <!-- Reparaciones -->
        <li class="submenu-toggle">
            <a href="#"><i class="fa-solid fa-screwdriver-wrench"></i> Reparaciones <span class="arrow">▼</span></a>
            <ul class="submenu">
                <li><a href="<?php echo $ruta; ?>dashboard.php?page=reparaciones_curso">Reparaciones en curso</a></li>
                <li><a href="<?php echo $ruta; ?>dashboard.php?page=reparaciones_concluidas">Reparaciones concluidas</a></li>

            </ul>
        </li>

        <!-- Repuestos -->
        <li class="submenu-toggle">
            <a href="#"><i class="fa-solid fa-toolbox"></i> Repuestos <span class="arrow">▼</span></a>
            <ul class="submenu">
                <li><a href="<?php echo $ruta; ?>dashboard.php?page=productos">Productos</a></li>
            </ul>
        </li>

        <!-- Clientes -->
        <li class="submenu-toggle">
            <a href="#"><i class="fa-solid fa-user-group"></i> Clientes <span class="arrow">▼</span></a>
            <ul class="submenu">
                <li><a href="<?php echo $ruta; ?>dashboard.php?page=clientes">Clientes</a></li>
            </ul>
        </li>

        <!-- Reportes -->
        <li class="submenu-toggle">
            <a href="#"><i class="fa-solid fa-chart-line"></i> Reportes <span class="arrow">▼</span></a>
            <ul class="submenu">
                <li><a href="<?php echo $ruta; ?>dashboard.php?page=reporte_fechas">Reporte entre fechas</a></li>
            </ul>
        </li>
        
        <!-- Configuración -->
        <li class="submenu-toggle">
            <a href="#"><i class="fa-solid fa-gear"></i> Configuración <span class="arrow">▼</span></a>
            <ul class="submenu">
                <li><a href="<?php echo $ruta; ?>dashboard.php?page=empresa">Empresa</a></li>
            </ul>
        </li>


        <!-- Cerrar sesión -->
        <li style="margin-top: 10px;">
            <form action="<?php echo $ruta; ?>logout.php" method="post">
                <button class="logout-btn" type="submit">
                    <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
                </button>
            </form>
        </li>

    </ul>
</aside>
