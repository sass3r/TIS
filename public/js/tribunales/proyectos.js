var modelProyectos = [];
var checkboxActual = undefined;
var busquedaUrl = undefined;
var paginaActual = 1;
$(document).ready(function(){
    let botonBuscar = $('#botonBuscar');
    let entradaTexto = $('#idProy');
    botonBuscar.click(function(){
        buscar(entradaTexto.val());
    });
});

function buscar(cadena){
    let url = "http://localhost:8000/proyectos/search/" + cadena;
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
                }
            }
        }
    };
    xhttp.open("GET",urlPagina,true);
    xhttp.send();
    setTimeout(function(){
        paginaActual = 1;
        mostrarResultados();
        limpiarPaginador();
        generarPaginador();
        resaltarNumeroPagina(paginaActual,true);
    },1000);
}

function mostrarResultados(){
    console.log("mostrando resultados");
    let tablaProyectos = $('#tBody')[0];
    tablaProyectos.innerHTML = "";
    let proyectos = modelProyectos.data;
    console.log(proyectos);
    for(let proyecto of proyectos){
        if(proyecto.terminado != true){
            let tr = document.createElement('tr');
            let tdId  = document.createElement('td');
            let tdNombre = document.createElement('td');
            let tdHref = document.createElement('td');
            let aHref = document.createElement('a');
            let attrHref = document.createAttribute('href');
            let aClass = document.createAttribute('class');
            aClass.value = "btn";
            attrHref.value = "oferta/"+proyecto.id;
            aHref.setAttributeNode(attrHref);
            aHref.setAttributeNode(aClass);
            tdHref.appendChild(aHref);
            tdId.innerHTML = proyecto.id;
            tdNombre.innerHTML = proyecto.titulo;
            aHref.innerHTML = "Asignar";
            tr.appendChild(tdId);
            tr.appendChild(tdNombre);
            tr.appendChild(tdHref);
            tablaProyectos.appendChild(tr);
        }else{
			if(proyectos.length == 1){
				mensaje("Error","El proyecto: " + proyecto.titulo + " ha culminado");
			}
        }
    }
}

function generarPaginador(){
    let numeroPaginas = modelProyectos.last_page;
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
        if(data.target.response != undefined){
            let response = data.target.response;
            console.log(response);
            if(response != ""){
                let json = JSON.parse(response);
                modelProyectos = json;
                console.log(json);
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
    setTimeout(function(){
        mostrarResultados();
    },90);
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

function mensaje(titulo,contenido){
	let modal = $('#modal');
	let modal_titulo = $('#titulo')[0];
	let modal_mensaje = $('#mensaje')[0];
    modal.modal();
    modal.modal('open');
    modal_titulo.innerHTML = titulo;
    modal_mensaje.innerHTML = contenido;
}

