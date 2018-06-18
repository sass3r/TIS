var modelProyectos;
var formProyecto;
var buscarProyecto;
var modal;
var modal_titulo;
var modal_mensaje;
var paginaActual;
var busquedaUrl = undefined;
var detallesProyecto = [];
var mensajeMostrado=false;

$(document).ready(function(){
    modal = $('#modal');
    modal_titulo = $('#titulo')[0];
    modal_mensaje = $('#mensaje')[0];
    let botonBuscar = $('#botonBuscar');
    let entradaTexto = $('#idProy');
    botonBuscar.click(function(){
        if(validarBusqueda())
            verificarProyectoTerminado(entradaTexto.val());
    });

    $('#culminacionForm').submit(function(event){
        event.preventDefault(); 
    });

    entradaTexto.keypress(function(e) {
        if (e.which == 13) {
            if(validarBusqueda())
                verificarProyectoTerminado(entradaTexto.val());
        }
    });

    entradaTexto[0].onchange = function(){
        mensajeMostrado = false;
    };
});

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

function buscar(cadena){
    let url = "http://localhost:8000/culminacion/buscar/" + cadena;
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
                    modelProyectos = json;
                    console.log(json);
                    if(modelProyectos.proyectos.length != 0){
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
    activarEspera(true);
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
        let tdHref = document.createElement('td');
        let aHref = document.createElement('a');
        let attrHref = document.createAttribute('href');
        let aClass = document.createAttribute('class');
        aClass.value = "btn";
        attrHref.value = "#";
        aHref.setAttributeNode(attrHref);
        aHref.setAttributeNode(aClass);
        tdId.innerHTML = proyecto.id;
        tdNombre.innerHTML = proyecto.titulo;
        aHref.innerHTML = "Culminar";
        tdHref.appendChild(aHref);
        tr.appendChild(tdId);
        tr.appendChild(tdNombre);
        tr.appendChild(tdHref);
        tablaProyectos.appendChild(tr);
        $(aHref).click(function(){
            /*obtenerDetalles(proyecto.id);
          $('#proyId').val(proyecto.id);*/
            location.pathname = "/culminar/"+proyecto.id; 
        });
    }
}

function obtenerDetalles(idProyecto){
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
                    mostrarDetalles();
                }
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
}

function mostrarDetalles(){
    let ulProyecto = $('#proyecto');
    let ulEstudiante = $('#estudiante');
    let ulTutor = $('#tutor');
    let ulTribunal = $('#tribunal');
    let proyecto = detallesProyecto.proyecto;
    let estudiantes = detallesProyecto.estudiantes;
    let tutores = detallesProyecto.tutores;
    let tribunales = detallesProyecto.tribunales;
    let nombreProyecto = proyecto[0].titulo;
    let liNombre = document.createElement('li');
    liNombre.innerHTML = nombreProyecto;
    ulProyecto[0].innerHTML = "";
    ulProyecto[0].appendChild(liNombre);
    ulEstudiante[0].innerHTML = "";
    for(let estudiante of estudiantes){
        let liEstudiante = document.createElement('li');
        liEstudiante.innerHTML = estudiante.nombre + " " + estudiante.apellido_paterno + " " + estudiante.apellido_materno;
        ulEstudiante[0].appendChild(liEstudiante);
    }
    ulTutor[0].innerHTML = "";
    for(let tutor of tutores){
        let liTutor = document.createElement('li');
        liTutor.innerHTML = tutor.nombre + " " + tutor.apellido_paterno + " " + tutor.apellido_materno;
        ulTutor[0].appendChild(liTutor);
    }
    ulTribunal[0].innerHTML = "";
    for(let tribunal of tribunales){
        let liTribunal = document.createElement('li');
        liTribunal.innerHTML = tribunal.nombre + " " + tribunal.apellido_paterno + " " + tribunal.apellido_materno;
        ulTribunal[0].appendChild(liTribunal);
    }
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

function limpiarTabla(){
    let tablaProyectos = $('#tBody')[0];
    tablaProyectos.innerHTML = "";
}

function limpiarPaginador(){
    let paginador = $('.pagination')[0];
    paginador.innerHTML = "";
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
