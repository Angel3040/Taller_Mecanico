<?php  
if (!defined('ALLOW_INCLUDE')) {
    die("Acceso denegado.");
}
?>

<link rel="stylesheet" href="/sistema/configuracion/empresa.css">

<div class="contenido-config">
    
    <h2 class="titulo-config">Datos de la Empresa</h2>

    <form id="form-empresa" class="form-config">

        <label>Nombre de la Empresa</label>
        <input type="text" id="empresa-nombre">

        <label>Creadores</label>
        <input type="text" id="empresa-creador1" placeholder="Creador 1">
        <input type="text" id="empresa-creador2" placeholder="Creador 2">

        <label>Correos</label>
        <input type="email" id="empresa-correo1" placeholder="Correo creador 1">
        <input type="email" id="empresa-correo2" placeholder="Correo creador 2">

        <label>Teléfonos</label>
        <input type="text" id="empresa-telefono1" placeholder="Teléfono creador 1">
        <input type="text" id="empresa-telefono2" placeholder="Teléfono creador 2">

        <label>Descripción</label>
        <textarea id="empresa-descripcion"></textarea>

        <label>Símbolo de moneda</label>
        <input type="text" id="empresa-moneda" value="MX$">

        <label>Porcentaje impuesto</label>
        <input type="number" id="empresa-impuesto" value="16">

        <label>Nombre de la moneda</label>
        <input type="text" id="empresa-moneda-nombre" value="MXN">

        <button type="submit" class="btn btn-verde" id="btn-guardar-empresa">Actualizar</button>
    </form>

</div>

<script>
window.addEventListener("DOMContentLoaded", () => {

    // Cargar datos desde localStorage
    let datos = JSON.parse(localStorage.getItem("config_empresa") || "{}");

    id("empresa-nombre").value = datos.nombre || "";
    id("empresa-creador1").value = datos.creador1 || "";
    id("empresa-creador2").value = datos.creador2 || "";
    id("empresa-correo1").value = datos.correo1 || "";
    id("empresa-correo2").value = datos.correo2 || "";
    id("empresa-telefono1").value = datos.telefono1 || "";
    id("empresa-telefono2").value = datos.telefono2 || "";
    id("empresa-descripcion").value = datos.descripcion || "";
    id("empresa-moneda").value = datos.moneda || "MX$";
    id("empresa-impuesto").value = datos.impuesto || 16;
    id("empresa-moneda-nombre").value = datos.monedaNombre || "MXN";

    function id(e){ return document.getElementById(e); }

    // Guardar datos
    id("form-empresa").addEventListener("submit", function(e){
        e.preventDefault();

        let data = {
            nombre: id("empresa-nombre").value,
            creador1: id("empresa-creador1").value,
            creador2: id("empresa-creador2").value,
            correo1: id("empresa-correo1").value,
            correo2: id("empresa-correo2").value,
            telefono1: id("empresa-telefono1").value,
            telefono2: id("empresa-telefono2").value,
            descripcion: id("empresa-descripcion").value,
            moneda: id("empresa-moneda").value,
            impuesto: id("empresa-impuesto").value,
            monedaNombre: id("empresa-moneda-nombre").value
        };

        localStorage.setItem("config_empresa", JSON.stringify(data));

        alert("Datos guardados correctamente");
    });
});
</script>
