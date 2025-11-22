<link rel="stylesheet" href="../assets/css/dashboard.css">   
<link rel="stylesheet" href="../assets/css/reparaciones.css">

<div class="contenido-reparaciones">

    <!-- BOTONES SUPERIORES -->
    <div class="top-buttons">
        <button id="btn-registrar" class="btn btn-verde"><i class="fa-solid fa-plus"></i> Registrar reparación</button>
    </div>

    <h2 class="titulo-lista">LISTA DE REPARACIONES EN CURSO</h2>

    <!-- FILTROS -->
    <div class="filtros">
        <div class="mostrar-entradas">
            Mostrar
            <select>
                <option>10</option><option>25</option><option>50</option>
            </select>
            entradas
        </div>
        <div class="busqueda">
            <input type="text" placeholder="Buscar...">
        </div>
    </div>

    <!-- TABLA REPARACIONES -->
     <table class="tabla" id="tabla-reparaciones">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Vehículo</th>
                <th>Placa</th>
                <th>Fecha ingreso</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<!-- ====================== PANEL REGISTRAR ======================== -->
<div id="registrar-reparacion-panel" class="side-panel">
    <div class="panel-header">
        <h3>Registrar nueva reparación</h3>
        <button class="close-panel">&times;</button>
    </div>
    <form id="form-registrar" class="form-panel">
        <div class="fila">
            <div class="campo">
                <label>Cliente</label>
                <input type="text" id="reg-cliente" required>
            </div>
            <div class="campo">
                <label>Marca</label>
                <select id="marca" required>
                    <option value="">Seleccione marca</option>
                    <option>Toyota</option><option>Honda</option><option>Nissan</option>
                    <option>Mazda</option><option>Ford</option><option>Chevrolet</option>
                    <option>Volkswagen</option><option>Hyundai</option><option>Kia</option>
                    <option>BMW</option><option>Mercedes</option><option>Audi</option>
                    <option>Jeep</option><option>Renault</option><option>Peugeot</option>
                </select>
            </div>
            <div class="campo">
                <label>Modelo</label>
                <select id="modelo" required>
                    <option value="">Seleccione modelo</option>
                </select>
            </div>
            <div class="campo">
                <label>Placa</label>
                <input type="text" id="reg-placa" required>
            </div>
        </div>

        <div class="fila">
            <div class="campo">
                <label>Revisión componentes</label>
                <input type="text" id="reg-componentes">
            </div>
            <div class="campo">
                <label>Fallas</label>
                <input type="text" id="reg-fallas">
            </div>
            <div class="campo">
                <label>Fecha estimada</label>
                <input type="date" id="reg-fecha" required>
            </div>
            <div class="campo">
                <label>Hora estimada</label>
                <input type="time" id="reg-hora" required>
            </div>
        </div>

        <div class="fila">
            <div class="campo">
                <label>Precio estimado (MXN)</label>
                <input type="number" id="reg-precio" step="0.01">
            </div>
            <div class="campo">
                <label>Tipo comprobante</label>
                <select id="reg-comprobante">
                    <option>Boleta</option>
                </select>
            </div>
        </div>

        <button class="btn-morado" type="submit">Registrar Reparación</button>
    </form>
</div>

<!-- ====================== PANEL EDITAR ======================== -->
<div id="editar-reparacion-panel" class="side-panel">
    <div class="panel-header">
        <h3>Modificar reparación</h3>
        <button class="close-panel">&times;</button>
    </div>
    <form id="form-editar" class="form-panel">
        <div class="fila">
            <div class="campo">
                <label>Vehículo</label>
                <input type="text" id="edit-vehiculo">
            </div>
            <div class="campo">
                <label>Cliente</label>
                <input type="text" id="edit-cliente">
            </div>
            <div class="campo">
                <label>Placa</label>
                <input type="text" id="edit-placa">
            </div>
        </div>
        <div class="fila">
            <div class="campo">
                <label>Revisión componentes</label>
                <input type="text" id="edit-componentes">
            </div>
            <div class="campo">
                <label>Fallas</label>
                <input type="text" id="edit-fallas">
            </div>
            <div class="campo">
                <label>Costo estimado</label>
                <input type="number" id="edit-precio">
            </div>
        </div>
        <div class="fila">
            <div class="campo">
                <label>Fecha estimada</label>
                <input type="date" id="edit-fecha">
            </div>
            <div class="campo">
                <label>Hora estimada</label>
                <input type="time" id="edit-hora">
            </div>
        </div>
        <button class="btn btn-menta">Guardar Cambios</button>
    </form>
</div>

<!-- ====================== PANEL REPUESTOS ======================== -->
<div id="panel-repuestos">
    <button id="cerrar-panel-repuestos">&times;</button>
    <h3>Repuestos de la reparación</h3>
    <table id="tabla-productos-agregados" class="tabla">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
    <div id="totales-repuestos">
        <strong>Sub Total:</strong> $0 <br>
        <strong>Impuesto (16%):</strong> $0 <br>
        <strong>Total:</strong> $0
    </div>
    <div class="repuestos-botones">
        <button id="btn-limpiar-tabla" class="btn-rojo">Limpiar tabla</button>
        <button id="btn-volver-reparaciones" class="btn-azul">Volver a reparaciones</button>
    </div>
    <input type="text" id="buscar-producto" placeholder="Buscar producto...">
    <table id="tabla-productos-disponibles" class="tabla">
        <thead><tr><th>Producto</th><th>Precio</th></tr></thead>
        <tbody>
            <tr><td>Aceite Quacker 5-30</td><td>246</td></tr>
            <tr><td>Aceite Quacker 25-50</td><td>150</td></tr>
            <tr><td>Aceite Castrol 25-60</td><td>150</td></tr>
            <tr><td>Aceite Castrol 5-30</td><td>100</td></tr>
            <tr><td>Anticongelante Prestone</td><td>250</td></tr>
            <tr><td>Anticongelante Quaker State</td><td>300</td></tr>
            <tr><td>Anticongelante Hella</td><td>220</td></tr>
            <tr><td>Anticongelante Roshfrans</td><td>280</td></tr>
            <tr><td>Carb Cleaner</td><td>80</td></tr>
            <tr><td>Caja de 4 Bujias</td><td>432</td></tr>
            <tr><td>Filtro De Aire Fram</td><td>190</td></tr>
            <tr><td>Filtro De Aceite Fram</td><td>94</td></tr>
            <tr><td>Balatas Delanteras</td><td>600</td></tr>
            <tr><td>Balatas Traseras</td><td>285</td></tr>
            <tr><td>Disco De Freno</td><td>900</td></tr>
            <tr><td>Liquido De Frenos</td><td>150</td></tr>
            <tr><td>Filtro de combustible</td><td>200</td></tr>
        </tbody>
    </table>
</div>

<!-- ====================== MODAL AGREGAR REPUESTO ======================== -->
<div id="modal-repuesto">
    <div class="modal-box">
        <h4>Agregar repuesto</h4>
        <label>Descuento</label>
        <select id="descuento" class="modal-input">
            <?php for($i=0;$i<=100;$i+=5) echo "<option>$i</option>"; ?>
        </select>
        <label>Cantidad</label>
        <select id="cantidad" class="modal-input">
            <?php for($i=1;$i<=100;$i++) echo "<option>$i</option>"; ?>
        </select>
        <div class="modal-buttons">
            <button id="btn-agregar" class="btn-verde">Agregar</button>
            <button id="btn-cerrar-modal" class="btn-rojo">Cancelar</button>
        </div>
    </div>
</div>

<!-- ====================== BOLETA ======================== -->
<div id="boleta" style="display:none;">
    <div class="boleta-container" style="border:1px solid #000; padding:15px;">
        <button onclick="cerrarBoleta()">Regresar</button>
        <button onclick="window.print()">Imprimir</button>
        <h2 style="text-align:center;">Boleta</h2>
        <div style="display:flex; justify-content:center; margin-bottom:10px;">
            <img src="/sistema/assets/imagenes/unach_logo.png" alt="Logo UNACH" style="width:120px;">


        </div>

        <div style="border:1px solid #000; padding:10px; margin-bottom:15px;">
            <h3>DATOS GENERALES</h3>
            <p>Empresa: EQUIPO 5</p>
            <p>Fecha: <span id="boleta-fecha"></span></p>
        </div>

        <div style="border:1px solid #000; padding:10px; margin-bottom:15px;">
            <h3>REPARACIÓN</h3>
            <p>Nombre: <span id="boleta-nombre"></span></p>
            <p>Auto: <span id="boleta-auto"></span></p>
            <p>Placa: <span id="boleta-placa"></span></p>
            <p>Revisión componentes: <span id="boleta-componentes"></span></p>
            <p>Fallas: <span id="boleta-fallas"></span></p>
            <p>Precio estimado: <span id="boleta-precio"></span></p>
        </div>

        <div style="border:1px solid #000; padding:10px; margin-bottom:15px;">
            <h3>REPUSTOS</h3>
            <table id="boleta-repuestos" class="tabla">
                <thead><tr><th>Descripción</th><th>Precio unitario</th><th>Cantidad</th><th>Sub total</th></tr></thead>
                <tbody></tbody>
            </table>
        </div>

        <p>Agente:</p>
        
        <p>FIRMA COMPROMISO EMPRESA</p>
        <p>-----------------------------------------------------------</p>
        <p>FIRMA COMPROMISO CLIENTE</p>
        <p>-----------------------------------------------------------</p>
    </div>
</div>
<script>
window.addEventListener("DOMContentLoaded", () => {

    function id(e){ return document.getElementById(e); }

    /* ======================== MODELOS ======================== */
    const modelos = {
        "Toyota":["Corolla","Yaris","Rav4","Hilux"],
        "Honda":["Civic","City","CR-V","Fit"],
        "Nissan":["Versa","Sentra","March","Altima"],
        "Mazda":["Mazda 3","Mazda 6","CX-5","CX-30"],
        "Ford":["Fiesta","Focus","Ranger","Mustang"],
        "Chevrolet":["Aveo","Onix","Tracker","Cruze"],
        "Volkswagen":["Golf","Jetta","Polo"],
        "Hyundai":["i10","i20","Tucson"],
        "Kia":["Rio","Sportage","Sorento"],
        "BMW":["Serie 3","Serie 5","X3"],
        "Mercedes":["Clase A","Clase C","Clase E"],
        "Audi":["A3","A4","Q5"],
        "Jeep":["Renegade","Compass","Wrangler"],
        "Renault":["Kwid","Duster","Captur"],
        "Peugeot":["208","308","2008"]
    };

    id("marca").addEventListener("change", function(){
        let mSelect=id("modelo");
        mSelect.innerHTML="<option value=''>Seleccione modelo</option>";
        modelos[this.value]?.forEach(m => mSelect.innerHTML+=`<option>${m}</option>`);
    });


    /* ======================== PANELS ======================== */
    const panelRegistrar = id("registrar-reparacion-panel");
    id("btn-registrar").onclick=()=>panelRegistrar.classList.add("active");
    panelRegistrar.querySelector(".close-panel").onclick=()=>panelRegistrar.classList.remove("active");

    const panelEditar=id("editar-reparacion-panel");
    panelEditar.querySelector(".close-panel").onclick=()=>panelEditar.classList.remove("active");

    const panelRepuestos=id("panel-repuestos");
    const modal=id("modal-repuesto");

    let filaEditando=null;
    let productoSeleccionado="";
    let precioSeleccionado=0;


    /* ======================== REGISTRAR REPARACIÓN ======================== */
    id("form-registrar").addEventListener("submit", function(e){
        e.preventDefault();

        if(!id("marca").value || !id("modelo").value){
            alert("Seleccione marca y modelo");
            return;
        }

        let c=id("reg-cliente").value;
        let v=id("marca").value+" "+id("modelo").value;
        let p=id("reg-placa").value;
        let f=id("reg-fecha").value;
        let comp=id("reg-componentes").value;
        let fallas=id("reg-fallas").value;
        let precio=parseFloat(id("reg-precio").value || 0).toFixed(2);

        // GUARDAR EN LOCALSTORAGE - SOLO UNA VEZ (corregido)
        let reparaciones = JSON.parse(localStorage.getItem("reparacionesEnCurso") || "[]");
        reparaciones.push({
            cliente: c,
            marca: id("marca").value,
            modelo: id("modelo").value,
            placa: p,
            fecha: f,
            componentes: comp,
            fallas: fallas,
            precioEstimado: precio,
            repuestos: []  // importante
        });
        localStorage.setItem("reparacionesEnCurso", JSON.stringify(reparaciones));

        // INDEX REAL PARA VINCULAR BOTONES
        let index = reparaciones.length - 1;

        let fila = `
        <tr>
            <td>${c}</td>
            <td>${v}</td>
            <td>${p}</td>
            <td>${f}</td>
            <td><span class="estado enproceso">EN PROCESO</span></td>
            <td>
                <button class="btn btn-azul btn-ver-editar" data-index="${index}">Ver/Editar</button>
                <button class="btn btn-rojo btn-repuestos" data-index="${index}">Repuestos</button>
                <button class="btn btn-gris"
                        data-index="${index}"
                        data-componentes="${comp}"
                        data-fallas="${fallas}"
                        data-precio="${precio}">
                    Boleta
                </button>
            </td>
        </tr>`;

        document.querySelector("#tabla-reparaciones tbody").innerHTML += fila;

        panelRegistrar.classList.remove("active");
        id("form-registrar").reset();
    });


    /* ======================== EVENTOS TABLA ======================== */
    document.querySelector("#tabla-reparaciones tbody").addEventListener("click", function(e){
        let tr=e.target.closest("tr");

        // EDITAR
        if(e.target.classList.contains("btn-ver-editar")){
            filaEditando=tr;

            id("edit-cliente").value=tr.children[0].textContent;
            id("edit-vehiculo").value=tr.children[1].textContent;
            id("edit-placa").value=tr.children[2].textContent;
            id("edit-fecha").value=tr.children[3].textContent;
            id("edit-componentes").value=e.target.parentElement.querySelector(".btn-gris").dataset.componentes;
            id("edit-fallas").value=e.target.parentElement.querySelector(".btn-gris").dataset.fallas;

            panelEditar.classList.add("active");
        }

        // REPUSTOS
        if(e.target.classList.contains("btn-repuestos")){
            panelRepuestos.style.display="block";
        }

        // BOLETA
        if(e.target.classList.contains("btn-gris")){
            mostrarBoleta(tr);
        }
    });


    /* ======================== GUARDAR EDICIÓN ======================== */
    id("form-editar").addEventListener("submit", e=>{
        e.preventDefault();

        filaEditando.children[0].textContent=id("edit-cliente").value;
        filaEditando.children[1].textContent=id("edit-vehiculo").value;
        filaEditando.children[2].textContent=id("edit-placa").value;
        filaEditando.children[3].textContent=id("edit-fecha").value;

        let btnBoleta = filaEditando.querySelector(".btn-gris");
        btnBoleta.dataset.componentes = id("edit-componentes").value;
        btnBoleta.dataset.fallas = id("edit-fallas").value;

        panelEditar.classList.remove("active");
    });


    /* ======================== REPUESTOS ======================== */
    id("cerrar-panel-repuestos").onclick=()=>panelRepuestos.style.display="none";
    id("btn-volver-reparaciones").onclick=()=>panelRepuestos.style.display="none";

    id("btn-limpiar-tabla").onclick=()=>{
        id("tabla-productos-agregados").querySelector("tbody").innerHTML="";
        actualizarTotales();
    };

    id("buscar-producto").addEventListener("input", function(){
        let filtro=this.value.toLowerCase();
        document.querySelectorAll("#tabla-productos-disponibles tbody tr").forEach(tr=>{
            tr.style.display = tr.children[0].textContent.toLowerCase().includes(filtro) ? "" : "none";
        });
    });

    function asignarClickProductos(){
        document.querySelectorAll("#tabla-productos-disponibles tbody tr").forEach(tr=>{
            tr.onclick=()=>{
                productoSeleccionado=tr.children[0].textContent;
                precioSeleccionado=parseFloat(tr.children[1].textContent);
                modal.style.display="block";
            }
        });
    }
    asignarClickProductos();

    id("btn-cerrar-modal").onclick=()=>modal.style.display="none";

    id("btn-agregar").onclick=()=>{
        let cant=parseInt(id("cantidad").value);
        let tbody=id("tabla-productos-agregados").querySelector("tbody");

        let subtotal=(precioSeleccionado*cant).toFixed(2);

        tbody.innerHTML+=`
            <tr>
                <td>${productoSeleccionado}</td>
                <td>${precioSeleccionado.toFixed(2)}</td>
                <td>${cant}</td>
                <td>${subtotal}</td>
            </tr>`;
             // código que guarda en localStorage
        let reparaciones = JSON.parse(localStorage.getItem("reparacionesEnCurso") || "[]");
        let index = reparaciones.length - 1; // Última reparación registrada
        if(index >= 0){
            if(!reparaciones[index].repuestos) reparaciones[index].repuestos = [];
            reparaciones[index].repuestos.push({
                desc: productoSeleccionado,
                unit: precioSeleccionado,
                cant: cant,
                sub: parseFloat(subtotal)
            });
            localStorage.setItem("reparacionesEnCurso", JSON.stringify(reparaciones));
        }

        actualizarTotales();
        modal.style.display="none";
    };

    function actualizarTotales(){
        let total=0;
        document.querySelectorAll("#tabla-productos-agregados tbody tr").forEach(tr=>{
            total+=parseFloat(tr.children[3].textContent);
        });

        let impuesto=(total*0.16).toFixed(2);
        let totalFinal=(total*1.16).toFixed(2);

        id("totales-repuestos").innerHTML=`
            <strong>Sub Total:</strong> $${total.toFixed(2)}<br>
            <strong>Impuesto (16%):</strong> $${impuesto}<br>
            <strong>Total:</strong> $${totalFinal}`;
    }


    /* ======================== BOLETA ======================== */
    function mostrarBoleta(tr){
        id("boleta-fecha").textContent=new Date().toLocaleDateString();
        id("boleta-nombre").textContent=tr.children[0].textContent;
        id("boleta-auto").textContent=tr.children[1].textContent;
        id("boleta-placa").textContent=tr.children[2].textContent;

        let btnBoleta = tr.querySelector(".btn-gris");
        id("boleta-componentes").textContent=btnBoleta.dataset.componentes;
        id("boleta-fallas").textContent=btnBoleta.dataset.fallas;
        id("boleta-precio").textContent=btnBoleta.dataset.precio;

        let tbody=id("boleta-repuestos").querySelector("tbody");
        tbody.innerHTML="";

        document.querySelectorAll("#tabla-productos-agregados tbody tr").forEach(r=>{
            tbody.innerHTML+=`
            <tr>
                <td>${r.children[0].textContent}</td>
                <td>${r.children[1].textContent}</td>
                <td>${r.children[2].textContent}</td>
                <td>${r.children[3].textContent}</td>
            </tr>`;
        });

        id("boleta").style.display="block";
    }

    window.cerrarBoleta=()=>id("boleta").style.display="none";

});
</script>

