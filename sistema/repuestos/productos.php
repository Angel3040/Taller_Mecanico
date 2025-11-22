<?php  
// Evita acceso directo
if (!defined('ALLOW_INCLUDE')) {
    die("Acceso denegado.");
}
?>

<link rel="stylesheet" href="assets/css/productos.css">

<div class="contenido-productos">

    <!-- BOTONES SUPERIORES -->
    <div class="top-buttons">
        <button id="btn-imprimir" class="btn btn-dorado">Imprimir</button>
        <button id="btn-registrar" class="btn btn-purpura">Registrar Producto</button>
    </div>

    <!-- TABLA PRINCIPAL DE PRODUCTOS -->
    <table class="tabla-productos" id="tabla-productos">
        <thead>
            <tr>
                <th>#</th>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Unidad</th>
                <th>Precio Venta</th>
                <th>Stock</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

</div>

<!-- PANEL REGISTRAR / EDITAR -->
<div id="panel-producto" class="side-panel-productos">
    <div class="panel-header">
        <h3 id="panel-titulo">Registrar Producto</h3>
        <button class="close-panel">&times;</button>
    </div>
    <form id="form-producto" class="form-panel">
        <label>Imagen</label>
        <input type="file" id="input-imagen" accept="image/*">

        <label>Nombre</label>
        <input type="text" id="input-nombre" required>

        <label>Descripción</label>
        <input type="text" id="input-descripcion" required>

        <label>Unidad</label>
        <input type="text" id="input-unidad" required>

        <label>Precio Venta</label>
        <input type="number" id="input-precio" step="0.01" required>

        <label>Stock Inicial</label>
        <input type="number" id="input-stock" min="0" value="0" required>

        <div class="panel-botones">
            <button type="button" id="btn-regresar-panel" class="btn btn-amarillo">Regresar</button>
            <button type="submit" id="btn-modificar-panel" class="btn btn-blanco">Modificar / Guardar</button>
        </div>
    </form>
</div>

<!-- MODAL AGREGAR STOCK -->
<div id="modal-stock" class="modal-productos">
    <div class="modal-box">
        <h4>Agregar Stock</h4>
        <label>Cantidad a agregar</label>
        <input type="number" id="input-stock-agregar" min="1" value="1">
        <div class="modal-buttons">
            <button id="btn-cerrar-stock" class="btn btn-rojo">Regresar</button>
            <button id="btn-modificar-stock" class="btn btn-cafe">Modificar</button>
        </div>
    </div>
</div>

<script>
window.addEventListener("DOMContentLoaded", () => {
    function id(e){ return document.getElementById(e); }

    let tablaBody = id("tabla-productos").querySelector("tbody");
    let panel = id("panel-producto");
    let modalStock = id("modal-stock");
    let filaEditando = null;
    let indexEditando = -1;

    let productos = JSON.parse(localStorage.getItem("productos") || "[]");

    // FUNCION PARA RENDERIZAR TABLA
    function renderTabla() {
        tablaBody.innerHTML = "";
        productos.forEach((p, i)=>{
            tablaBody.innerHTML += `
            <tr>
                <td>${i+1}</td>
                <td>${p.imagen ? '<img src="'+p.imagen+'" alt="Imagen" class="img-producto">' : ''}</td>
                <td>${p.nombre}</td>
                <td>${p.descripcion}</td>
                <td>${p.unidad}</td>
                <td>${parseFloat(p.precio).toFixed(2)}</td>
                <td>${p.stock}</td>
                <td>
                    <button class="btn btn-editar" data-index="${i}">Editar</button>
                    <button class="btn btn-agregar-stock" data-index="${i}">Agregar Stock</button>
                </td>
            </tr>`;
        });
        localStorage.setItem("productos", JSON.stringify(productos));
    }

    renderTabla();

    // BOTONES SUPERIORES
    id("btn-registrar").onclick = ()=>{
        panel.classList.add("active");
        id("panel-titulo").textContent = "Registrar Producto";
        id("form-producto").reset();
        filaEditando = null;
        indexEditando = -1;
    };

    // BOTON IMPRIMIR
    id("btn-imprimir").onclick = () => {
        let tabla = id("tabla-productos").cloneNode(true);
        let ventana = window.open('', '', 'width=900,height=600');
        ventana.document.write('<html><head><title>Imprimir Productos</title>');
        ventana.document.write('<link rel="stylesheet" href="../assets/css/productos.css">');
        ventana.document.write('<style>table {width:100%; border-collapse: collapse;} th, td {border:1px solid #ccc; padding:5px; text-align:center;} img {max-width:50px; max-height:50px;}</style>');
        ventana.document.write('</head><body>');
        ventana.document.body.appendChild(tabla);
        ventana.document.write('</body></html>');
        ventana.document.close();
        ventana.focus();
        ventana.print();
        ventana.close();
    };

    // CERRAR PANEL
    panel.querySelector(".close-panel").onclick = ()=> panel.classList.remove("active");
    id("btn-regresar-panel").onclick = ()=> panel.classList.remove("active");

    // REGISTRAR / MODIFICAR
    id("form-producto").addEventListener("submit", (e)=>{
        e.preventDefault();
        let archivo = id("input-imagen").files[0];
        let nombre = id("input-nombre").value.trim();
        let descripcion = id("input-descripcion").value.trim();
        let unidad = id("input-unidad").value.trim();
        let precio = parseFloat(id("input-precio").value).toFixed(2);
        let stock = parseInt(id("input-stock").value);

        if(archivo){
            let reader = new FileReader();
            reader.onload = function(ev){
                guardarProducto(ev.target.result, nombre, descripcion, unidad, precio, stock);
            }
            reader.readAsDataURL(archivo);
        }else{
            guardarProducto("", nombre, descripcion, unidad, precio, stock);
        }
    });

    function guardarProducto(imagen, nombre, descripcion, unidad, precio, stock){
        if(indexEditando >=0){
            productos[indexEditando] = {imagen, nombre, descripcion, unidad, precio, stock};
        }else{
            productos.push({imagen, nombre, descripcion, unidad, precio, stock});
        }
        renderTabla();
        panel.classList.remove("active");
    }

    // BOTONES DE ACCION DE TABLA
    tablaBody.addEventListener("click", (e)=>{
        let tr = e.target.closest("tr");
        let index = parseInt(e.target.dataset.index);

        if(e.target.classList.contains("btn-editar")){
            indexEditando = index;
            filaEditando = tr;
            let p = productos[index];
            panel.classList.add("active");
            id("panel-titulo").textContent = "Editar Producto";
            id("input-nombre").value = p.nombre;
            id("input-descripcion").value = p.descripcion;
            id("input-unidad").value = p.unidad;
            id("input-precio").value = p.precio;
            id("input-stock").value = p.stock;
        }

        if(e.target.classList.contains("btn-agregar-stock")){
            indexEditando = index;
            modalStock.style.display = "flex";
            id("input-stock-agregar").value = 1;
        }
    });

    // MODAL AGREGAR STOCK
    id("btn-cerrar-stock").onclick = ()=> modalStock.style.display="none";
    id("btn-modificar-stock").onclick = ()=>{
        let cantidad = parseInt(id("input-stock-agregar").value);
        if(indexEditando >=0){
            productos[indexEditando].stock += cantidad;
            renderTabla();
            modalStock.style.display = "none";
        }
    };
});
</script>
