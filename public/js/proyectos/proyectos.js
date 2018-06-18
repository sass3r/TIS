var modelCargaHoraria = [];
var modelProfesionales;
var tribunalMax=0;
var idTribunales=[];
var idProyectoFinal;
var entradaTexto;
var termino;
var busquedaUrl;
var paginaActual;
var mensajeMostrado=false;

$(document).ready(function(){
    entradaTexto = $('#idProf');
});

function buscar(cadena){
    let url = "http://localhost:8000/carga/profesional/" + cadena;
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
                    modelCargaHoraria = json;
                    console.log(json);
                    if(modelCargaHoraria.data.length != 0){
                        mostrarResultados();
                        limpiarPaginador();
                        generarPaginador();
                        resaltarNumeroPagina(paginaActual,true);
                    }else{
                        limpiarTabla();
                        limpiarPaginador();
                        if(!mensajeMostrado){
                            console.log("mostar mensaje");
                            mensaje("Aviso","No existen registros de proyectos del profesional");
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
    let numeroPaginas = modelCargaHoraria.last_page;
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
                    modelCargaHoraria = json;
                    console.log(json);
                    mostrarResultados();
                }
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
    //activarEspera();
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
    let proyectos = modelCargaHoraria.data;
    limpiarTabla();
    console.log(proyectos);
    for(let proyecto of proyectos){
        let tr = document.createElement('tr');
        let tdId  = document.createElement('td');
        let tdNombre = document.createElement('td');
        let tdEstudiante = document.createElement('td');
        let trIdAttr = document.createAttribute('id');
        let tdEstudianteAttr = document.createAttribute('id');
        trIdAttr.value = "tr"+proyecto.id;
        tdEstudianteAttr.value = "est"+proyecto.id;
        tdId.innerHTML = proyecto.id;
        tdNombre.innerHTML = proyecto.titulo;
        tr.setAttributeNode(trIdAttr);
        tdEstudiante.setAttributeNode(tdEstudianteAttr);
        tr.appendChild(tdId);
        tr.appendChild(tdNombre);
        tr.appendChild(tdEstudiante);
        tablaProyectos.appendChild(tr);
        obtenerDetalles(proyecto.id,"tBody");
    }
}

function limpiarTabla(){
    let tablaProyectos = $('#tBody')[0];
    tablaProyectos.innerHTML = "";
}

function limpiarPaginador(){
    let paginador = $('.pagination')[0];
    paginador.innerHTML = "";
}

function queryProfesional(){
    termino = entradaTexto.val();
    if(termino != "")
        search(termino,"profesionales");
}

function search(termino){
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

function procesarProfesionales(profesionales){
    modelProfesionales = {};
    profesionales.forEach(function(profesional){
        nombre = profesional.nombre + " " + profesional.apellido_paterno + " " + profesional.apellido_materno;
        id = profesional.id;
        modelProfesionales[nombre] = id;
    });
}

function llenarAutoComplete(){
    entradaTexto.autocomplete({
        data: modelProfesionales,
    });
}

function setProfesional(){
    if(validarAutoComplete()){
        console.log("valido");
        buscar(entradaTexto.val());
        idProfesional = modelProfesionales[entradaTexto.val()];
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
    let url = "http://localhost:8000/proyecto/detalles/" + idProyecto;
    console.log(url);
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(data) {
        if(data.target.response != undefined){
            let response = data.target.response;
            console.log(response);
            if(response != ""){
                detallesProyecto = JSON.parse(response);
                console.log(detallesProyecto);
                let idTr = "tr"+idProyecto;
                let tdEstudianteId = "est"+idProyecto;
                let estudiantes = detallesProyecto.estudiantes;
                let nombreEstudiantes = "";
                for(estudiante in estudiantes){
                    if (estudiante <=2)
                        nombreEstudiantes += estudiantes[estudiante].nombre + " " + estudiantes[estudiante].apellido_paterno + " " + estudiantes[estudiante].apellido_materno + ',';
                }
                escribirColumna(idTabla,idTr,tdEstudianteId,nombreEstudiantes);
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
    valorBusqueda = entradaTexto.val();
    console.log(valorBusqueda);
    if(verificarSeleccionValida(valorBusqueda)){
        console.log("nombre validado");
        res = res && true;
        iconoProfesional.className = "material-icons check";
        iconoProfesional.innerHTML = "check";
        iconoProfesional.style.display = "block";
        entradaTexto[0].className = "validate valid";
        mensajeProfesional.className = "text-ok";
    }else{
        res = res && false;
        iconoProfesional.className = "material-icons cancel";
        iconoProfesional.innerHTML = "cancel";
        iconoProfesional.style.display = "block";
        entradaTexto[0].className = "validate invalid";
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
