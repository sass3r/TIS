var modelProyectos = [];
var detallesProyecto = [];
var checkboxActual = undefined;
var busquedaUrl = undefined;
var criterioUrl;
var paginaActual = 1;
var mensajeMostrado=false;
var opcionSeleccionada = undefined;
var opcionProy;
var opcionEst;

$(document).ready(function(){
    let botonBuscar = $('#botonBuscar');
    let entradaTexto = $('#idProy');
    opcionProy = $('#buscarProy');
    opcionEst = $('#buscarEst');
    botonBuscar.click(function(){
        if(validarBusqueda())
            if(opcionSeleccionada == opcionProy)
                verificarProyectoTerminado(entradaTexto.val());
            else
                buscar(entradaTexto.val()); 
    });

    entradaTexto.keypress(function(e) {
        if (e.which == 13) {
            if(validarBusqueda())
                botonBuscar.click();
        }
    });

    entradaTexto[0].onchange = function(){
        mensajeMostrado = false;
    };

    opcionProy.change(function(){
        activarOpcion(opcionProy);
    });

    opcionEst.change(function(){
        activarOpcion(opcionEst);
    });
    activarOpcion(opcionProy)
});

function activarOpcion(elemento){
    if(opcionSeleccionada != undefined)
        opcionSeleccionada[0].checked = false;
    elemento[0].checked = true;
    opcionSeleccionada = elemento;
    if (opcionSeleccionada == opcionProy)
        criterioUrl = "http://localhost:8000/proyectos/buscar/"
    if (opcionSeleccionada == opcionEst)
        criterioUrl = "http://localhost:8000/proyectos/estudiantes/"
}

function verificarProyectoTerminado(cadena){
    let url = "http://localhost:8000/verificar/culminado/" + cadena;
    console.log(url);
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(data) {
        if(xhttp.readyState == 4 && xhttp.status == 200){
            if(data.target.response != undefined){
                let response = data.target.response;
                console.log(response);
                if(response != ""){
                    let json = JSON.parse(response);
                    console.log(json);
                    if(json.culminado == "true"){
                        if(!mensajeMostrado){
                            mensaje("Advertencia","El proyecto: " + cadena + " ha culminado");
                            mensajeMostrado = true;
                        }
                    }else{
                        buscar(cadena);
                    }
                }
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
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

function buscar(cadena){
    let url = criterioUrl + cadena;
    busquedaUrl = url;
    let urlPagina = url + '/1';
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(data) {
        if(xhttp.readyState == 4 && xhttp.status == 200){
            console.log("funcion asincrona");
            console.log(data);
            if(data.target.response != undefined){
                let response = data.target.response;
                console.log(response);
                if(response != ""){
                    let json = JSON.parse(response);
                    modelProyectos = json;
                    console.log(json);
                    let proyectos = modelProyectos.proyectos;
                    if(proyectos.length != 0){
                        paginaActual = 1;
                        mostrarResultados();
                        limpiarPaginador();
                        generarPaginador();
                        resaltarNumeroPagina(paginaActual,true);
                    }else{
                        limpiarTabla();
                        limpiarPaginador();
                        if(!mensajeMostrado){
                            console.log("mostar mensaje");
                            mensaje("Aviso","No se encontraron resultados para la busqueda");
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

function mostrarResultados(){
    console.log("mostrando resultados");
    let tablaProyectos = $('#tBody')[0];
    tablaProyectos.innerHTML = "";
    let proyectos = modelProyectos.proyectos;
    console.log(proyectos);
    for(let proyecto of proyectos){
        let tr = document.createElement('tr');
        let tdId  = document.createElement('td');
        let tdNombre = document.createElement('td');
        let tdEstudiante = document.createElement('td');
        let tdHref = document.createElement('td');
        let aHref = document.createElement('a');
        let attrHref = document.createAttribute('href');
        let aClass = document.createAttribute('class');
        let trIdAttr = document.createAttribute('id');
        let tdEstudianteAttr = document.createAttribute('id');
        trIdAttr.value = "tr"+proyecto.id;
        tdEstudianteAttr.value = "est"+proyecto.id;
        aClass.value = "btn";
        attrHref.value = "oferta/"+proyecto.id;
        aHref.setAttributeNode(attrHref);
        aHref.setAttributeNode(aClass);
        tr.setAttributeNode(trIdAttr);
        tdEstudiante.setAttributeNode(tdEstudianteAttr);
        tdHref.appendChild(aHref);
        tdId.innerHTML = proyecto.id;
        tdNombre.innerHTML = proyecto.titulo;
        aHref.innerHTML = "Asignar";
        tr.appendChild(tdId);
        tr.appendChild(tdNombre);
        tr.appendChild(tdEstudiante);
        tr.appendChild(tdHref);
        tablaProyectos.appendChild(tr);
        obtenerDetalles(proyecto.id,"tBody");
    }
}

function generarPaginador(){
    let numeroPaginas = parseInt(modelProyectos.totalResultados/15);
    let paginas = (numeroPaginas >= 10) ? 10 : numeroPaginas;
    paginas = (paginas == 0) ? 1 : paginas;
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
                    modelProyectos = json;
                    console.log(json);
                    mostrarResultados();
                }
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
    activarEspera();
}

function resaltarNumeroPagina(idPagina,activar){
    let li = $('#'+idPagina)[0];
    if(activar){
        li.className = "waves-effect active";
    }else{
        li.className = "waves-effect";
    }
}

function limpiarPaginador(){
    let paginador = $('.pagination')[0];
    paginador.innerHTML = "";
}

function limpiarTabla(){
    let paginador = $('#tBody');
    paginador.html("");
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
        if(xhttp.readyState == 4 && xhttp.status == 200){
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
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
}

function escribirColumna(idTabla,idTr,idTd,valor){
    $('#'+idTabla).find('#'+idTr).find('#'+idTd).html(valor);
}

function validarBusqueda(){
    let res = true;
    let entradaTexto = $('#idProy');
    let validarCamposTexto = new RegExp('[a-zA-ZñíÁÍÚs]+');
    let busqueda = entradaTexto.val();
    let mensajeBusqueda = $('#mensaje-proyecto');
    if(busqueda == ""){
        res = res && false;
        mensajeBusqueda.html("Ingrese el nombre del proyecto");
        mensajeBusqueda.attr('class','text-error');
        entradaTexto.attr("class","validate invalid");
    }else{

        if(!validarCamposTexto.test(busqueda)){
            res = res && false;
            mensajeBusqueda.html("Ingrese un nombre de proyecto v&aacute;lido");
            mensajeBusqueda.attr('class','text-error');
            entradaTexto.attr("class","validate invalid");

        }else{ 
            mensajeBusqueda.attr('class','text-ok');
            entradaTexto.attr("class","validate valid");
        }
    }
    return res;
}
