<?php  
// Evita acceso directo
if (!defined('ALLOW_INCLUDE')) {
    die("Acceso denegado.");
}
?>

<link rel="stylesheet" href="/sistema/clientes/clientes.css">

<div class="contenido-clientes">

    <!-- BOTONES SUPERIORES -->
    <div class="top-buttons">
        <button id="btn-imprimir-clientes" class="btn btn-verde">Imprimir</button>
        <button id="btn-registrar-cliente" class="btn btn-naranja">Registrar Cliente</button>
        <button id="btn-limpiar-clientes" class="btn btn-amarillo">Limpiar Tabla</button>
    </div>

    <!-- TABLA PRINCIPAL -->
    <table class="tabla-clientes" id="tabla-clientes">
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

</div>

<!-- PANEL REGISTRAR / EDITAR -->
<div id="panel-cliente" class="side-panel-clientes">
    <div class="panel-header">
        <h3 id="panel-titulo-cliente">Registrar Cliente</h3>
        <button class="close-panel">&times;</button>
    </div>
    <form id="form-cliente" class="form-panel">

        <label>Nombre Cliente</label>
        <input type="text" id="input-nombre-cliente" required>

        <label>Teléfono</label>
        <input type="text" id="input-telefono-cliente" required>

        <label>Correo</label>
        <input type="email" id="input-correo-cliente" required>

        <div class="panel-botones">
            <button type="button" id="btn-regresar-cliente" class="btn btn-amarillo">Regresar</button>
            <button type="submit" id="btn-modificar-cliente" class="btn btn-blanco">Modificar / Guardar</button>
        </div>
    </form>
</div>

<script>
window.addEventListener("DOMContentLoaded", () => {

    function id(e){ return document.getElementById(e); }

    let tablaBody = id("tabla-clientes").querySelector("tbody");
    let panel = id("panel-cliente");
    let indexEditando = -1;

    let clientes = JSON.parse(localStorage.getItem("clientes") || "[]");

    // RENDER TABLA
    function renderTabla() {
        tablaBody.innerHTML = "";
        clientes.forEach((c, i) => {
            tablaBody.innerHTML += `
            <tr>
                <td>${i+1}</td>
                <td>${c.nombre}</td>
                <td>${c.telefono}</td>
                <td>${c.correo}</td>
                <td>
                    <button class="btn btn-editar-cliente" data-index="${i}">Editar</button>
                </td>
            </tr>`;
        });
        localStorage.setItem("clientes", JSON.stringify(clientes));
    }

    renderTabla();

    // ABRIR PANEL NUEVO CLIENTE
    id("btn-registrar-cliente").onclick = ()=>{
        panel.classList.add("active");
        id("panel-titulo-cliente").textContent = "Registrar Cliente";
        id("form-cliente").reset();
        indexEditando = -1;
    };

    // IMPRIMIR TABLA
    id("btn-imprimir-clientes").onclick = ()=>{
        let tabla = id("tabla-clientes").cloneNode(true);
        let ventana = window.open('', '', 'width=900,height=600');
        ventana.document.write('<html><head><title>Imprimir Clientes</title>');
        ventana.document.write('<style>table{width:100%; border-collapse:collapse;} th,td{border:1px solid #ccc;padding:5px;text-align:center;}</style>');
        ventana.document.write('</head><body>');
        ventana.document.body.appendChild(tabla);
        ventana.document.write('</body></html>');
        ventana.document.close();
        ventana.focus();
        ventana.print();
        ventana.close();
    };

    // LIMPIAR TABLA
    id("btn-limpiar-clientes").onclick = () => {
        if(confirm("¿Seguro que deseas borrar todos los clientes?")) {
            clientes = [];
            localStorage.removeItem("clientes");
            renderTabla();
        }
    };

    panel.querySelector(".close-panel").onclick = ()=> panel.classList.remove("active");
    id("btn-regresar-cliente").onclick = ()=> panel.classList.remove("active");

    // GUARDAR / MODIFICAR
    id("form-cliente").addEventListener("submit", (e)=>{
        e.preventDefault();

        let nombre = id("input-nombre-cliente").value.trim();
        let telefono = id("input-telefono-cliente").value.trim();
        let correo = id("input-correo-cliente").value.trim();

        if(indexEditando >= 0){
            clientes[indexEditando] = { nombre, telefono, correo };
        } else {
            clientes.push({ nombre, telefono, correo });
        }

        renderTabla();
        panel.classList.remove("active");
    });

    // EDITAR CLIENTE
    tablaBody.addEventListener("click", (e)=>{
        if(e.target.classList.contains("btn-editar-cliente")){
            indexEditando = parseInt(e.target.dataset.index);
            let c = clientes[indexEditando];

            panel.classList.add("active");
            id("panel-titulo-cliente").textContent = "Editar Cliente";

            id("input-nombre-cliente").value = c.nombre;
            id("input-telefono-cliente").value = c.telefono;
            id("input-correo-cliente").value = c.correo;
        }
    });
});
</script>
