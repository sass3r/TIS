var modelProyectoR = [];
var detallesProyecto = [];
var profesionalAutocomplete;
var modelProfesionales = {};
var tribunalMax=0;
var idTribunales=[];
var idProyectoFinal;
var proyectosRenunciados = 0;
var formRenuncia;
var mensajeMostrado=false;
var modal;
var modal_titulo;
var modal_mensaje;
var busquedaUrl;
var paginaActual;

$(document).ready(function(){
    profesionalAutocomplete = $('#autocomplete-profesional');
    modal = $('#modal');
    modal_titulo = $('#titulo')[0];
    modal_mensaje = $('#mensaje')[0];
});

function buscarRenuncias(cadena){
    let url = "http://localhost:8000/renuncia/proyecto/" + cadena;
    busquedaUrl = url;
    let urlPagina = url + "/1";
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(data) {
        if(xhttp.readyState == 4 && xhttp.status == 200){
            if(data.target.response != undefined){
                let response = data.target.response;
                console.log(response);
                if(response != ""){
                    let json = JSON.parse(response);
                    paginaActual = 1;
                    modelProyectoR = json;
                    console.log(json);
                    if(modelProyectoR.data.length != 0){
                        mostrarResultados();
                        limpiarPaginador();
                        generarPaginador();
                        resaltarNumeroPagina(paginaActual,true);
                    }else{
                        limpiarTabla();
                        limpiarPaginador();
                        proyectosRenunciados = 0;
                        agregarNumero();
                        if(!mensajeMostrado){
                            console.log("mostar mensaje");
                            mensaje("Aviso","No existen registros de renuncias del profesional");
                            mensajeMostrado = true;
                        }
                    }
                }
            }
        }
    };
    xhttp.open("GET",urlPagina,true);
    xhttp.send();
    activarEspera();
}

function activarEspera(){
    let cargador,htmlCarga;
    let tbody = $('#tBody');
    let plantillaCarga = $('#plantillaCarga');
    if(plantillaCarga){
        htmlCarga = plantillaCarga.html();
    }
    console.log(htmlCarga);
    tbody.html(htmlCarga);
    cargador = $('#tableLoad')[0];
    if(cargador)
        cargador.style.display = "block";
    console.log(cargador);
}

function generarPaginador(){
    let numeroPaginas = modelProyectoR.last_page;
    let paginas = (numeroPaginas >= 10) ? 10 : numeroPaginas;
    let paginadorElement = $('.pagination')[0];
    for(let i = 1; i<=paginas; i++){
        let li = document.createElement('li');
        let attrClase = document.createAttribute('class');
        attrClase.value = "waves-effect";
        let attrId = document.createAttribute('id');
        attrId.value = i;
        li.setAttributeNode(attrClase);
        li.setAttributeNode(attrId);
        let a = document.createElement('a');
        a.innerHTML = i;
        let $li = $(li);
        $li.click(function(){
            let href = location.origin + location.pathname + "#";
            mostrarPagina(i);
            location.href = href;
        });
        li.appendChild(a);
        paginadorElement.appendChild(li);
    }
}

function mostrarPagina(numeroPagina){
    urlPaginaAjax = busquedaUrl + '/' + numeroPagina;
    obtenerPagina(urlPaginaAjax);
    resaltarNumeroPagina(paginaActual,false);
    resaltarNumeroPagina(numeroPagina,true);
    paginaActual = numeroPagina;
}

function obtenerPagina(url){
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(data) {
        if(xhttp.readyState == 4 && xhttp.status == 200){
            if(data.target.response != undefined){
                let response = data.target.response;
                console.log(response);
                if(response != ""){
                    let json = JSON.parse(response);
                    modelProyectoR = json;
                    console.log(json);
                    mostrarResultados();
                }
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
}

function resaltarNumeroPagina(idPagina,activar){
    let li = $('#'+idPagina)[0];
    if(activar){
        li.className = "waves-effect active";
    }else{
        li.className = "waves-effect";
    }
}

function mostrarResultados(){
    console.log("mostrando resultados");
    let tablaProyectos = $('#tBody')[0];
    tablaProyectos.innerHTML = "";
    let proyectos = modelProyectoR.data;
    console.log(proyectos);
    proyectosRenunciados = 0;
    for(let proyecto of proyectos){
        let tr = document.createElement('tr');
        let tdId  = document.createElement('td');
        let tdNombre = document.createElement('td');
        let tdEstudiante = document.createElement('td');
        let tdFecha = document.createElement('td');
        let trIdAttr = document.createAttribute('id');
        let tdEstudianteAttr = document.createAttribute('id');
        let tdFechaAttr = document.createAttribute('id');
        trIdAttr.value = "tr"+proyecto.id;
        tdEstudianteAttr.value = "est"+proyecto.id;
        tdFechaAttr.value = "fecha"+proyecto.id;
        tr.setAttributeNode(trIdAttr);
        tdEstudiante.setAttributeNode(tdEstudianteAttr);
        tdFecha.setAttributeNode(tdFechaAttr);
        tdId.innerHTML = proyecto.id;
        tdNombre.innerHTML = proyecto.titulo;
        tr.appendChild(tdId);
        tr.appendChild(tdNombre);
        tr.appendChild(tdEstudiante);
        tr.appendChild(tdFecha);
        tablaProyectos.appendChild(tr);
        obtenerDetalles(proyecto.id,"tBody");
        proyectosRenunciados = proyectosRenunciados + 1;
    }
    agregarNumero();
}

function limpiarTabla(){
    let tablaProyectos = $('#tBody')[0];
    tablaProyectos.innerHTML = "";
}

function limpiarPaginador(){
    let paginador = $('.pagination')[0];
    paginador.innerHTML = "";
}

function agregarNumero() {
    let asignar = document.getElementById('numero');
    let num = document.createElement('p');
    asignar.innerHTML = "";
    num.innerText = "N&uacute;mero de proyectos: "+ proyectosRenunciados;
    asignar.appendChild(num);
}

function queryProfesional(){
    termino = profesionalAutocomplete.val();
    if(termino != "")
        autoCompletarProf(termino);
}

function autoCompletarProf(termino){
    let url = "http://localhost:8000/";
    let xhttp = new XMLHttpRequest();
    url += "profesionales/search/";
    url += termino;
    console.log(url);
    xhttp.onreadystatechange = function(data) {
        if(xhttp.readyState == 4 && xhttp.status == 200){
            if(data.target.response != undefined){
                response = JSON.parse(data.target.response);
                dataArray = response.data;
                console.log(dataArray);
                procesarProfesionales(dataArray);
                llenarAutoComplete();
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
}

function llenarAutoComplete(){
    profesionalAutocomplete.autocomplete({
        data: modelProfesionales,
    });
}

function procesarProfesionales(profesionales){
    modelProfesionales = {};
    profesionales.forEach(function(profesional){
        nombre = profesional.nombre + " " + profesional.apellido_paterno + " " + profesional.apellido_materno;
        id = profesional.id;
        modelProfesionales[nombre] = id;
    });
}

function setProfesional(){
    if(validarAutoComplete()){
        console.log("valido");
        buscarRenuncias(profesionalAutocomplete.val());
        mensajeMostrado = false;
    }else{
        console.log("invalido");
    }
}

function mensaje(titulo,contenido){
    let modal = $('#modal');
    let modal_titulo = $('#titulo')[0];
    let modal_mensaje = $('#mensaje')[0];
    modal.modal();
    modal.modal('open');
    modal_titulo.innerHTML = titulo;
    modal_mensaje.innerHTML = contenido;
}

function obtenerDetalles(idProyecto,idTabla){
    let url = "http://localhost:8000/renuncia/detalles/" + idProyecto;
    let nombreProfesional = profesionalAutocomplete.val(); 
    let idProfesional = modelProfesionales[nombreProfesional];
    url += "/"+idProfesional;
    console.log(url);
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(data) {
        if(xhttp.readyState == 4 && xhttp.status == 200){
            if(data.target.response != undefined){
                let response = data.target.response;
                console.log(response);
                if(response != ""){
                    detallesProyecto = JSON.parse(response);
                    console.log(detallesProyecto);
                    let idTr = "tr"+idProyecto;
                    let tdEstudianteId = "est"+idProyecto;
                    let tdFechaId = "fecha"+idProyecto;
                    let estudiantes = detallesProyecto.estudiantes;
                    let nombreEstudiantes = "";
                    for(estudiante in estudiantes){
                        if (estudiante <=2)
                            nombreEstudiantes += estudiantes[estudiante].nombre + " " + estudiantes[estudiante].apellido_paterno + " " + estudiantes[estudiante].apellido_materno + ',';
                    }
                    escribirColumna(idTabla,idTr,tdEstudianteId,nombreEstudiantes);
                    let renuncia = detallesProyecto.renuncia[0]
                    let fecha = renuncia.created_at;
                    escribirColumna(idTabla,idTr,tdFechaId,fecha); 
                }
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
}

function escribirColumna(idTabla,idTr,idTd,valor){
    $('#'+idTabla).find('#'+idTr).find('#'+idTd).html(valor);
}

function validarAutoComplete(){
    let res = true;
    let iconoProfesional = $('#verificar-profesional')[0];
    let mensajeProfesional = $('#mensaje-profesional')[0];
    valorBusqueda = profesionalAutocomplete.val();
    console.log(valorBusqueda);
    if(verificarSeleccionValida(valorBusqueda)){
        console.log("nombre validado");
        res = res && true;
        iconoProfesional.className = "material-icons check";
        iconoProfesional.innerHTML = "check";
        iconoProfesional.style.display = "none";
        profesionalAutocomplete.className = "validate valid";
        mensajeProfesional.className = "text-ok";
    }else{
        res = res && false;
        iconoProfesional.className = "material-icons cancel";
        iconoProfesional.innerHTML = "cancel";
        iconoProfesional.style.display = "block";
        profesionalAutocomplete.className = "validate invalid";
        mensajeProfesional.className = "text-error"; 
    }
    return res;
}

function verificarSeleccionValida(clave){
    let res = false;
    if(modelProfesionales != undefined){
        let profesional = modelProfesionales[clave];
        if(profesional != undefined)
            res = true;
    }
    return res;
}
