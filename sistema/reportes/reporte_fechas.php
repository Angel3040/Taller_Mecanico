<?php
if (!defined('ALLOW_INCLUDE')) {
    define('ALLOW_INCLUDE', true);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte por Fechas</title>
<link rel="stylesheet" href="/sistema/reportes/reporte_fechas.css">
</head>
<body>

<div class="rf-container">

    <h2 class="rf-title">BUSCAR ENTRE FECHAS</h2>

    <div class="rf-filter-box">
        <div class="rf-filter-item">
            <label>Fecha inicio</label>
            <input type="date" id="fecha-inicio">
        </div>

        <div class="rf-filter-item">
            <label>Fecha final</label>
            <input type="date" id="fecha-final">
        </div>

        <button id="btn-buscar" class="rf-btn-search">Buscar</button>
    </div>

    <h3 class="rf-subtitle">Lista de datos</h3>

    <table id="tabla-reporte" class="rf-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Vehículo</th>
                <th>Placa</th>
                <th>Fecha estimada</th>
                <th>Cliente</th>
            </tr>
        </thead>
        <tbody>
            <tr><td colspan="6" class="rf-no-data">No hay datos disponibles</td></tr>
        </tbody>
    </table>

</div>

<script>
document.addEventListener("DOMContentLoaded", () => {

    function obtenerConcluidas() {
        return JSON.parse(localStorage.getItem("reparacionesConcluidas") || "[]");
    }

    const tabla = document.querySelector("#tabla-reporte tbody");

    document.getElementById("btn-buscar").onclick = () => {

        let inicio = document.getElementById("fecha-inicio").value;
        let final = document.getElementById("fecha-final").value;

        if (inicio === "" || final === "") {
            alert("Seleccione ambas fechas.");
            return;
        }

        const f1 = new Date(inicio);
        const f2 = new Date(final);

        const concluidas = obtenerConcluidas();
        const filtradas = concluidas.filter(r => {
            if (!r.fecha) return false;
            const fecha = new Date(r.fecha);
            return fecha >= f1 && fecha <= f2;
        });

        renderTabla(filtradas);
    };

    function renderTabla(lista) {
        tabla.innerHTML = "";

        if (lista.length === 0) {
            tabla.innerHTML = `<tr><td colspan="6" class="rf-no-data">No hay datos disponibles</td></tr>`;
            return;
        }

        lista.forEach((r, i) => {
            tabla.innerHTML += `
                <tr>
                    <td>${i+1}</td>
                    <td>${r.marca} ${r.modelo}</td>
                    <td>${r.placa}</td>
                    <td>${r.fecha}</td>
                    <td>${r.cliente}</td>
                </tr>
            `;
        });
    }

});
</script>

</body>
</html>
