var profesionalAutocomplete;
var modelProfesional = [];
var modelProfesionales = [];
var modelProfesionalesSearch;
var tribunalMax=0;
var idTribunales=[];
var idProyectoFinal;
var busquedaUrl;
var paginaActual;
var mensajeMostrado=false;

$(document).ready(function(){
    profesionalAutocomplete = $('#autocomplete-profesional');
    let asignaBotones = $('.asigna.btn');
    let path = location.pathname
    let division = path.split('/');
    let proyId = division[2];
    idProyectoFinal = proyId;
    for(let i=0;i<asignaBotones.length;i++){
        let boton = asignaBotones[i];
        let $boton = $(boton);
        let profId = $boton.attr('profId');
        let proyId = $boton.attr('proyId');
        let profNombre = $boton.attr('profNombre');
        $boton.click(function(){
            console.log("registrar tribunal "+profNombre);
            registrarTribunal(profId,proyId,profNombre);
        });
    }
    verificarEstudianteTutor();
    verificarTribunal();
    $('#proyecto').val(proyId);
    obtenerOferta(proyId,1,false);
});

function obtenerOferta(proyId,pagina,mostrarPagina){
    let url = "http://localhost:8000/obtenerOferta/" + proyId;
    busquedaUrl = url;
    let urlPagina = url + '/' + pagina;
    let xhttp = new XMLHttpRequest();
    let totalResultados;
    xhttp.onreadystatechange = function(data) {
        if(xhttp.readyState == 4 && xhttp.status == 200){
            console.log("funcion asincrona");
            console.log(data);
            if(data.target.response != undefined){
                let response = data.target.response;
                console.log(response);
                if(response != ""){
                    let json = JSON.parse(response);
                    modelProfesionales = json;
                    totalResultados = json.totalResultados;
                    console.log(json);
                    mostrarOferta(pagina,mostrarPagina);
                }
            }
        }
    };
    xhttp.open("GET",urlPagina,true);
    xhttp.send();
    activarEspera();
}

function mostrarOferta(pagina,mostrarPagina){
    paginaActual = pagina;
    mostrarResultados(modelProfesionales.propuesta,"tablaOferta");
    if(!mostrarPagina){
        limpiarPaginador();
        generarPaginador();
        resaltarNumeroPagina(paginaActual,true);
    }
}

function limpiarPaginador(){
    let paginador = $('.pagination')[0];
    paginador.innerHTML = "";
}

function limpiarResultadosBusqueda(){
    let tablaBusqueda = $('#tBody')[0];
    tablaBusqueda.innerHTML = "";
}

function generarPaginador(){
    let numeroPaginas = modelProfesionales.totalResultados/10;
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
    limpiarResultadosBusqueda();
    obtenerOferta(idProyectoFinal,numeroPagina,true);
    resaltarNumeroPagina(paginaActual,false);
    resaltarNumeroPagina(numeroPagina,true);
    paginaActual = numeroPagina;
}

function resaltarNumeroPagina(idPagina,activar){
    let li = $('#'+idPagina)[0];
    if(activar){
        li.className = "waves-effect active";
    }else{
        li.className = "waves-effect";
    }
}

function registrarTribunal(profId,proyId,profNombre){
    let inputProy = $('#proyecto');
    inputProy.val(proyId);
    idProyectoFinal=proyId;
    console.log(profId);
    if(tribunalMax<4){
        if (!idTribunales.includes(profId)) {
            idTribunales.push(profId);
            console.log(idTribunales);
            aderirTribunal(profNombre,profId);
            tribunalMax = tribunalMax+1;
        }
        else {
            mensaje("Error","El profesional ya está asignado");
        }
    }
    else {
        mensaje("Error","Alcanzó la cantidad máxima de asignaciones posibles");
    }
    //submitForm();
}

function verificarEstudianteTutor(){
    let estudiante = $('#estudiante')[0];
    let tutor = $('#tutor')[0];
    let estudianteInner = estudiante.innerHTML;
    let tutorInner = tutor.innerHTML;
    let verificacionEstudiante = (estudianteInner == "undefined");
    let verificacionTutor = (tutorInner == "undefined undefined undefined");
    if(verificacionEstudiante || verificacionTutor){
        if(verificacionEstudiante && verificacionTutor){
            mensaje("Advertencia","El proyecto a asignar no cuenta con un estudiante y tutor");
        }else{
            if(verificacionEstudiante){
                mensaje("Advertencia","El proyecto a asignar no cuenta con un estudiante");
            }
            if(verificacionTutor){
                mensaje("Advertencia","El proyecto a asignar no cuenta con un tutor");
            }
        }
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

function aderirTribunal(profNombre,profId){
    console.log("aderir profesional");
    let profTag = document.createElement("p");
    let profClass = document.createAttribute("class");
    let iconoEliminar = document.createElement("i");
    let iconoClass = document.createAttribute("class");
    let iconoIdAttr = document.createAttribute("id");
    let div = document.createElement("div");
    let divClass = document.createAttribute("class");
    let divId = document.createAttribute("id");
    let cont = document.getElementsByClassName(".tribunales")[0];
    let iconoId = "eliminar"+profId;
    let itemId = "prof" + profId;
    iconoClass.value = "col s2 material-icons minus-circle";
    iconoIdAttr.value = iconoId;
    iconoEliminar.innerHTML = "do_not_disturb_on";
    divClass.value = "row";
    divId.value = itemId;
    div.setAttributeNode(divClass);
    div.setAttributeNode(divId);
    iconoEliminar.setAttributeNode(iconoClass);
    iconoEliminar.setAttributeNode(iconoIdAttr);
    console.log(profId);
    profClass.value="col s10";
    profTag.setAttributeNode(profClass);
    profTag.innerText=profNombre;
    div.appendChild(profTag);
    div.appendChild(iconoEliminar);
    cont.appendChild(div);
    $(iconoEliminar).click(function(){
        console.log("eliminar prof id " + profId);
        eliminarProf(itemId,profId);
    });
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
        data: modelProfesionalesSearch,
    });
}

function procesarProfesionales(profesionales){
    modelProfesionalesSearch = {};
    profesionales.forEach(function(profesional){
        nombre = profesional.nombre + " " + profesional.apellido_paterno + " " + profesional.apellido_materno;
        id = profesional.id;
        modelProfesionalesSearch[nombre] = id;
    });
}

function setProfesional(){
    if(validarAutoComplete()){
        console.log("valido");
        verificarProfesionalRenunciante(profesionalAutocomplete.val());
        mensajeMostrado = false;
    }else{
        console.log("invalido");
    }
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
    if(modelProfesionalesSearch != undefined){
        let profesional = modelProfesionalesSearch[clave];
        if(profesional != undefined)
            res = true;
    }
    return res;
}

function eliminarProf(itemId,profId){
    $('#'+itemId).remove();
    idTribunales.splice(idTribunales.indexOf(profId),1);
    tribunalMax = tribunalMax - 1;
    console.log(idTribunales);
}

function verificarTribunal(){
    let tribunales = $(".tribunalMember");
    tribunalMax = tribunales.length;
    for(let i = 0;i < tribunalMax;i++){
        let elementoTribunal = tribunales[i];
        let idTribunal = $(elementoTribunal).attr('idprof');
        let nombreTribunal = elementoTribunal.innerHTML;
        console.log(idTribunal);
        console.log(nombreTribunal);
        idTribunales.push(idTribunal);
    }
    console.log(tribunalMax);
    console.log(idTribunales);
    if(tribunales.length == 4){
        $("#botonEnviar").prop("disabled",true);
        console.log("boton deshabilitado");
    }
}

function subirFormulario(){
    if (idTribunales.length < 3) {
        mensaje("Error","Se requiere un mínimo de tres (3) tribunales");
    }
    else {
        let inputProf = $('#tribunalform');
        inputProf.val(idTribunales.toString());
        submitForm();
    }
}

function submitForm(){
    let modal = $('#modal');
    let modal_titulo = $('#titulo')[0];
    let aceptarHref = $('#aceptarHref');
    let modal_mensaje = $('#mensaje')[0];
    let formData = new FormData(document.forms.namedItem("formAsignacion"));
    let url = "http://localhost:8000/asignarTribunal";
    let xhttp = new XMLHttpRequest();
    xhttp.open("POST",url,true);
    xhttp.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhttp.onreadystatechange = function(respuesta) { 
        if(xhttp.readyState == 4 && xhttp.status == 200){
            var mensaje = JSON.parse(respuesta.target.response);
            $.unblockUI();
            console.log('exito');
            modal.modal();
            modal.modal('open');
            console.log(mensaje);
            modal_titulo.innerHTML = mensaje.titulo;
            modal_mensaje.innerHTML = mensaje.mensaje;
            if(mensaje.codMensaje == 1){
                aceptarHref.attr('href','/inicio');
                setTimeout(function(){
                    location.pathname = "/inicio"
                },5000);
            }
        }
    }
    $.blockUI({
        message: $('#block-div'),
        css: {
            border: 'none',
            backgroundColor: 'transparent',
            color: '#fff'
        }
    });
    xhttp.send(formData);
}

function verificarProfesionalRenunciante(cadena){
    let path = location.pathname
    let division = path.split('/');
    let proyId = division[2];
    let url = "http://localhost:8000/verificar/renuncia/" + cadena + "/" + proyId;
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
                    if(json.renunciante){	
                        if(!mensajeMostrado){
                            mensaje("Advertencia","El profesional: " + cadena + " renunció al proyecto, no está habilitado para la asignación");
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
    let tbody = $('#tablaOferta');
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
    let url = "http://localhost:8000/profesionales/search/" + cadena;
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(data) {
        if(xhttp.readyState == 4 && xhttp.status == 200){
            if(data.target.response != undefined){
                let response = data.target.response;
                console.log(response);
                if(response != ""){
                    let json = JSON.parse(response);
                    modelProfesional = json;
                    console.log(json);
                    let profesionales = modelProfesional.data;
                    if(profesionales.length != 0){
                        mostrarResultados(modelProfesional.data,"tBody");
                    }else{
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
    xhttp.open("GET",url,true);
    xhttp.send();
}

function mostrarResultados(listaProfesionales,idTabla){
    console.log("mostrando resultados");
    let tablaProfesionales = $('#'+idTabla)[0];
    tablaProfesionales.innerHTML = "";
    let profesionales = listaProfesionales;
    let path = location.pathname
    let division = path.split('/');
    let proyId = division[2];
    console.log(profesionales);
    for(let profesional of profesionales){
        let tr = document.createElement('tr');
        let tdId  = document.createElement('td');
        let tdNombre = document.createElement('td');
        let tdButton = document.createElement('td');
        let tdArea = document.createElement('td');
        let tdNumProy = document.createElement('td');
        let button = document.createElement('button');
        let trIdAttr = document.createAttribute('id');
        let tdAreaAttr = document.createAttribute('id');
        let tdNumAttr = document.createAttribute('id');
        let attrClass = document.createAttribute('class');
        trIdAttr.value = "tr"+profesional.id;
        tdAreaAttr.value = "area"+profesional.id;
        tdNumAttr.value = "proyc"+profesional.id;
        attrClass.value = "asigna btn"
        let attrProy = document.createAttribute('proyId');
        attrProy.value = proyId;
        let attrProf = document.createAttribute('profId');
        attrProf.value = profesional.id;
        let attrNomProf = document.createAttribute('profNombre');
        attrNomProf.value = profesional.nombre + " " + profesional.apellido_paterno + " " + profesional.apellido_materno;
        tr.setAttributeNode(trIdAttr);
        tr.setAttributeNode(trIdAttr);
        button.setAttributeNode(attrClass);
        button.setAttributeNode(attrProy);
        button.setAttributeNode(attrProf);
        button.setAttributeNode(attrNomProf);
        tr.setAttributeNode(trIdAttr);
        tdArea.setAttributeNode(tdAreaAttr);
        tdNumProy.setAttributeNode(tdNumAttr);
        tdButton.appendChild(button);
        tdId.innerHTML = profesional.id;
        tdNombre.innerHTML = profesional.nombre + " " + profesional.apellido_paterno + " " + profesional.apellido_materno;
        button.innerHTML = "Asignar";
        let tutor = document.getElementById("tutor").innerText;
        if(tutor == tdNombre.innerText){
            mensaje("Advertencia","El profesional: "+tutor +" es tutor del proyecto | No está habilitado para la asignación")
        }
        else {
            tr.appendChild(tdId);
            tr.appendChild(tdNombre);
            tr.appendChild(tdArea);
            tr.appendChild(tdNumProy);
            tr.appendChild(tdButton);
            obtenerDetallesProfesional(profesional.id,idTabla);
        }
        tablaProfesionales.appendChild(tr);
    }

    let asignaBotones = $('.asigna.btn');
    for(let i=0;i<asignaBotones.length;i++){
        let boton = asignaBotones[i];
        let $boton = $(boton);
        let profId = $boton.attr('profId');
        let proyId = $boton.attr('proyId');
        let profNombre = $boton.attr('profNombre');
        $boton.click(function(){
            console.log("registrar tribunal "+profId);
            registrarTribunal(profId,proyId,profNombre);
        });
    }
}

function escribirColumna(idTabla,idTr,idTd,valor){
    $('#'+idTabla).find('#'+idTr).find('#'+idTd).html(valor);
}

function obtenerDetallesProfesional(idProfesional,idTabla){
    let url = "http://localhost:8000/tribunales/detalles/" + idProfesional;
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
                    let idTr = "tr"+idProfesional;
                    let tdAreaId = "area"+idProfesional;
                    let tdProyId = "proyc"+idProfesional;
                    escribirColumna(idTabla,idTr,tdProyId,json.numeroProyectos);
                    let areas = json.areas;
                    let nombreAreas = "";
                    for(area in areas){
                        if (area <=3)
                            nombreAreas += areas[area].indice + ",";
                    }
                    escribirColumna(idTabla,idTr,tdAreaId,nombreAreas);
                }
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
}
