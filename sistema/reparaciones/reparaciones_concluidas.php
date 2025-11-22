<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reparaciones Concluidas</title>
<link rel="stylesheet" href="../assets/css/dashboard.css">
<link rel="stylesheet" href="../assets/css/reparaciones.css">
</head>
<body>

<div class="contenido-reparaciones">
    <div class="top-buttons">
        <button id="btn-registrar" class="btn btn-verde"><i class="fa-solid fa-plus"></i> Registrar reparación concluida</button>
        <button id="btn-limpiar-local" class="btn btn-rojo">Limpiar registros antiguos</button>
    </div>
    <h2 class="titulo-lista">LISTA DE REPARACIONES CONCLUIDAS</h2>

    <!-- Contenedor de la tabla (visible siempre) -->
    <div id="tabla-container">
        <table class="tabla" id="tabla-reparaciones">
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Vehículo</th>
                    <th>Placa</th>
                    <th>Fecha estimada</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- ====================== PANEL REGISTRAR ======================== -->
<div id="registrar-reparacion-panel" class="side-panel">
    <div class="panel-header">
        <h3>Registrar reparación concluida</h3>
        <button class="close-panel">&times;</button>
    </div>
    <form id="form-registrar" class="form-panel">
        <div class="fila">
            <div class="campo">
                <label>Seleccione cliente</label>
                <select id="reg-cliente" required>
                    <option value="">Seleccione cliente</option>
                </select>
            </div>
        </div>

        <div class="fila">
            <div class="campo">
                <label>Marca</label>
                <input type="text" id="reg-marca" readonly>
            </div>
            <div class="campo">
                <label>Modelo</label>
                <input type="text" id="reg-modelo" readonly>
            </div>
            <div class="campo">
                <label>Placa</label>
                <input type="text" id="reg-placa" readonly>
            </div>
        </div>

        <div class="fila">
            <div class="campo">
                <label>Fallas</label>
                <input type="text" id="reg-fallas" readonly>
            </div>
            <div class="campo">
                <label>Componentes revisados</label>
                <input type="text" id="reg-componentes" readonly>
            </div>
        </div>

        <div class="fila">
            <div class="campo">
                <label>Fecha estimada</label>
                <input type="date" id="reg-fecha" required>
            </div>
            <div class="campo">
                <label>Hora reparación</label>
                <input type="time" id="reg-hora" required>
            </div>
        </div>

        <div class="fila">
            <div class="campo">
                <label>Precio estimado / Costo reparación (MXN)</label>
                <input type="number" id="reg-precio" step="0.01" required>
            </div>
            <div class="campo">
                <label>Comprobante</label>
                <select id="reg-comprobante">
                    <option>Boleta</option>

                </select>
            </div>
        </div>

        <!-- Mostrar repuestos asociados a la reparación seleccionada (solo lectura) -->
        <h4>Repuestos asociados</h4>
        <table class="tabla" id="tabla-repuestos-lectura">
            <thead><tr><th>Descripción</th><th>Precio unitario</th><th>Cantidad</th><th>Sub total</th></tr></thead>
            <tbody></tbody>
        </table>

        <button class="btn-morado" type="submit">Registrar reparación concluida</button>
    </form>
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
            <p>Componentes revisados: <span id="boleta-componentes"></span></p>
            <p>Fallas: <span id="boleta-fallas"></span></p>
            <p>Precio (costo reparación): $<span id="boleta-precio"></span></p>
            <p>Tipo comprobante: <span id="boleta-tipo"></span></p>
        </div>

        <h3>REPUSTOS</h3>
        <table style="width:100%; border-collapse:collapse; margin-top:10px;">
            <thead>
                <tr>
                    <th style="border:1px solid #000; padding:5px;">Descripción</th>
                    <th style="border:1px solid #000; padding:5px;">Precio Unitario</th>
                    <th style="border:1px solid #000; padding:5px;">Cantidad</th>
                    <th style="border:1px solid #000; padding:5px;">Sub Total</th>
                </tr>
            </thead>
            <tbody id="boleta-repuestos">
                <!-- se llenará dinámicamente -->
            </tbody>
        </table>

        <p><strong>Costo reparación:</strong> $<span id="boleta-costo-reparacion">0.00</span></p>

        <p style="font-size:1.1rem;">
            <strong>Total final:</strong> $<span id="boleta-total-final">0.00</span><br>
            <span id="boleta-total-letras" style="font-weight:bold;"></span>
        </p>

        <h3>AGENTE</h3>
        <p>FIRMA COMPROMISO EMPRESA</p>
        <p>-----------------------------------------------------------</p>
        <p>FIRMA COMPROMISO CLIENTE</p>
        <p>-----------------------------------------------------------</p>
    </div>
</div>

<script>
window.addEventListener("DOMContentLoaded", () => {
    function id(sel){ return document.getElementById(sel); }

    const clienteSelect = id("reg-cliente");
    const tablaBody = id("tabla-reparaciones").querySelector("tbody");
    const tablaRepuestosLecturaBody = id("tabla-repuestos-lectura").querySelector("tbody");
    const panelRegistrar = id("registrar-reparacion-panel");

    function getEnCurso(){ return JSON.parse(localStorage.getItem("reparacionesEnCurso")||"[]"); }
    function setEnCurso(arr){ localStorage.setItem("reparacionesEnCurso", JSON.stringify(arr)); }
    function getConcluidas(){ return JSON.parse(localStorage.getItem("reparacionesConcluidas")||"[]"); }
    function setConcluidas(arr){ localStorage.setItem("reparacionesConcluidas", JSON.stringify(arr)); }

    function popularSelectClientes(){
        clienteSelect.innerHTML="<option value=''>Seleccione cliente</option>";
        getEnCurso().forEach((r, idx)=>{
            const opt=document.createElement("option");
            opt.value=idx; opt.textContent=r.cliente;
            clienteSelect.appendChild(opt);
        });
    }

    function actualizarTablaConcluidas(){
        tablaBody.innerHTML="";
        getConcluidas().forEach((c,i)=>{
            const tr=document.createElement("tr");
            tr.innerHTML=`<td>${c.cliente}</td><td>${c.marca} ${c.modelo}</td><td>${c.placa}</td><td>${c.fecha||''}</td>
            <td><button class="btn btn-gris btn-boleta" data-index="${i}">Boleta</button></td>`;
            tablaBody.appendChild(tr);
        });
    }

    popularSelectClientes();
    actualizarTablaConcluidas();

    id("btn-limpiar-local").onclick=()=>{
        if(!confirm("Eliminar registros antiguos?")) return;
        localStorage.removeItem("reparacionesEnCurso");
        localStorage.removeItem("reparacionesConcluidas");
        alert("Registros eliminados");
        popularSelectClientes();
        actualizarTablaConcluidas();
    };

    clienteSelect.addEventListener("change", ()=>{
        tablaRepuestosLecturaBody.innerHTML="";
        const enCurso = getEnCurso();
        const idx = clienteSelect.value;
        if(idx===""||!enCurso[idx]){ 
            id("reg-marca").value=id("reg-modelo").value=id("reg-placa").value=id("reg-fallas").value=id("reg-componentes").value="";
            return;
        }
        const r=enCurso[idx];
        id("reg-marca").value=r.marca;
        id("reg-modelo").value=r.modelo;
        id("reg-placa").value=r.placa;
        id("reg-fallas").value=r.fallas;
        id("reg-componentes").value=r.componentes;

        (r.repuestos||[]).forEach(it=>{
            const tr=document.createElement("tr");
            tr.innerHTML=`<td>${it.desc}</td><td>${(it.unit||0).toFixed(2)}</td><td>${it.cant}</td><td>${(it.sub||0).toFixed(2)}</td>`;
            tablaRepuestosLecturaBody.appendChild(tr);
        });
    });

    id("btn-registrar").onclick=()=>panelRegistrar.classList.add("active");
    panelRegistrar.querySelector(".close-panel").onclick=()=>panelRegistrar.classList.remove("active");

    id("form-registrar").addEventListener("submit",(e)=>{
        e.preventDefault();
        const idx=clienteSelect.value;
        if(idx===""){ alert("Seleccione cliente"); return; }
        const enCurso=getEnCurso();
        if(!enCurso[idx]){ alert("Cliente no disponible"); return; }

        const r=enCurso[idx];
        const fecha=id("reg-fecha").value||new Date().toLocaleDateString();
        const hora=id("reg-hora").value||"";
        const precio=parseFloat(id("reg-precio").value||0);
        const comprobante=id("reg-comprobante").value||"Boleta";

        const concluida={
            cliente:r.cliente,
            marca:r.marca,
            modelo:r.modelo,
            placa:r.placa,
            componentes:r.componentes,
            fallas:r.fallas,
            repuestos:r.repuestos||[], 
            precioEstimado:precio,
            comprobante:comprobante,
            fecha:fecha,
            hora:hora
        };

        const concluidas=getConcluidas();
        concluidas.push(concluida);
        setConcluidas(concluidas);

        enCurso.splice(idx,1);
        setEnCurso(enCurso);

        popularSelectClientes();
        actualizarTablaConcluidas();

        panelRegistrar.classList.remove("active");
        id("form-registrar").reset();
        tablaRepuestosLecturaBody.innerHTML="";
        alert("Reparación registrada como CONCLUIDA.");
    });

    // BOLETA
    tablaBody.addEventListener("click",(e)=>{
        const btn=e.target.closest(".btn-boleta");
        if(!btn) return;
        const idx=parseInt(btn.dataset.index);
        const c=getConcluidas()[idx];
        if(!c) return alert("Registro no encontrado");

        id("boleta-fecha").textContent=new Date().toLocaleDateString();
        id("boleta-nombre").textContent=c.cliente;
        id("boleta-auto").textContent=c.marca+" "+c.modelo;
        id("boleta-placa").textContent=c.placa;
        id("boleta-componentes").textContent=c.componentes;
        id("boleta-fallas").textContent=c.fallas;
        id("boleta-precio").textContent=(c.precioEstimado||0).toFixed(2);
        id("boleta-tipo").textContent=c.comprobante;

        // repuestos
        const tbody=id("boleta-repuestos");
        tbody.innerHTML="";
        let subtotalRepuestos=0;
        (c.repuestos||[]).forEach(it=>{
            const sub=it.sub||((it.unit||0)*(it.cant||1));
            subtotalRepuestos+=sub;
            tbody.innerHTML+=`<tr>
                <td style="border:1px solid #000; padding:5px;">${it.desc}</td>
                <td style="border:1px solid #000; padding:5px;">${(it.unit||0).toFixed(2)}</td>
                <td style="border:1px solid #000; padding:5px;">${it.cant}</td>
                <td style="border:1px solid #000; padding:5px;">${sub.toFixed(2)}</td>
            </tr>`;
        });

        const costoReparacion=+(c.precioEstimado||0);
        const impuesto=subtotalRepuestos*0.16;
        const totalFinal=costoReparacion+subtotalRepuestos+impuesto;

        id("boleta-costo-reparacion").textContent=costoReparacion.toFixed(2);
        id("boleta-total-final").textContent=totalFinal.toFixed(2);
        id("boleta-total-letras").textContent=numeroALetras(Math.round(totalFinal))+" MXN";

        id("boleta").style.display="block";
    });

    window.cerrarBoleta=()=>id("boleta").style.display="none";

    function numeroALetras(num){
        const unidades=['','UN','DOS','TRES','CUATRO','CINCO','SEIS','SIETE','OCHO','NUEVE','DIEZ','ONCE','DOCE','TRECE','CATORCE','QUINCE','DIECISEIS','DIECISIETE','DIECIOCHO','DIECINUEVE','VEINTE'];
        const decenas=['','DIEZ','VEINTE','TREINTA','CUARENTA','CINCUENTA','SESENTA','SETENTA','OCHENTA','NOVENTA'];
        const centenas=['','CIENTO','DOSCIENTOS','TRESCIENTOS','CUATROCIENTOS','QUINIENTOS','SEISCIENTOS','SETECIENTOS','OCHOCIENTOS','NOVECIENTOS'];
        function leerMenosDeMil(n){
            let res=''; n=Number(n);
            if(n===0) return '';
            if(n===100) return 'CIEN';
            if(n>99){ res+=centenas[Math.floor(n/100)]+' '; n=n%100; }
            if(n<=20){ res+=(unidades[n]||'')+' '; } 
            else{ let d=Math.floor(n/10), u=n%10; if(d===2 && u>0){res+='VEINTI'+unidades[u].toLowerCase()+' ';} else{res+=decenas[d]+(u>0?' Y '+unidades[u]+' ':' ');}}
            return res.trim();
        }
        if(num===0) return 'CERO';
        num=parseInt(num,10);
        let millones=Math.floor(num/1000000), resto=num%1000000, miles=Math.floor(resto/1000), cientos=resto%1000;
        let palabras='';
        if(millones>0){ palabras+=(millones===1?'UN MILLON ':leerMenosDeMil(millones)+' MILLONES '); }
        if(miles>0){ palabras+=(miles===1?'MIL ':leerMenosDeMil(miles)+' MIL '); }
        if(cientos>0){ palabras+=leerMenosDeMil(cientos)+' '; }
        return palabras.trim();
    }

});
</script>

</body>
</html>
