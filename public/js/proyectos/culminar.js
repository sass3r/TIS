var txtVal;
var proyect;
var formProyecto;
var buscarProyecto;
var modal;
var modal_titulo;
var modal_mensaje;
var paginaActual;
var busquedaUrl = undefined;
var detallesProyecto = [];
$(function() {
  modal = $('#modal');
  modal_titulo = $('#titulo')[0];
  modal_mensaje = $('#mensaje')[0];
  let botonBuscar = $('#botonBuscar');
  let entradaTexto = $('#idProy');
  botonBuscar.click(function(){
      //buscar(entradaTexto.val());
      verificarProyectoTerminado(entradaTexto.val());
  });
  $( "#datepicker" ).datepicker();
  console.log(modal);
    $('#enviar-culminacion').bind('click', function(){
        formProyecto = $('#autocomplete-profesional');
        buscarproyecto = $('#autocomplete-area');
        txtVal =  $('#datepicker').val();
        proyecto = $('#idProy');

        if(isDate(txtVal)){
            submitForm();// una vz validado recien se entra a esta funcion
        }
       else
           mensaje('Error','Fecha invalida. La fecha no debe sobrepasar la fecha actual');
});

    function isDate(txtDate){
        var currVal = txtDate;
        if(currVal == '')
            return false;

        var rxDatePattern = /^(\d{1,2})(\/|-)(\d{1,2})(\/|-)(\d{4})$/; //Declare Regex
        var dtArray = currVal.match(rxDatePattern); // is format OK?

        if (dtArray == null)
            return false;

        //Checks for mm/dd/yyyy format.
        dtDay = dtArray[1];
        dtMonth= dtArray[3];
        dtYear = dtArray[5];

        if (dtMonth < 1 || dtMonth > 12)
            return false;
        else if (dtDay < 1 || dtDay> 31)
            return false;
        else if ((dtMonth==4 || dtMonth==6 || dtMonth==9 || dtMonth==11) && dtDay ==31)
            return false;
        else if (dtMonth == 2)
        {
            var isleap = (dtYear % 4 == 0 && (dtYear % 100 != 0 || dtYear % 400 == 0));
            if (dtDay> 29 || (dtDay ==29 && !isleap))
                    return false;
        }
        return true;
    }
});

function verificarProyectoTerminado(cadena){
    let url = "http://localhost:8000/verificar/culminado/" + cadena;
    console.log(url);
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(data) {
        if(data.target.response != undefined){
            let response = data.target.response;
            console.log(response);
            if(response != ""){
                let json = JSON.parse(response);
                console.log(json);
                if(json.culminado == "true"){
				              mensaje("Advertencia","El proyecto: " + cadena + " ha culminado");
                }else{
                    buscar(cadena);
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
                    paginaActual = 1;
                    mostrarResultados();
                    limpiarPaginador();
                    generarPaginador();
                    resaltarNumeroPagina(paginaActual,true);
                }
            }
        }
    };
    xhttp.open("GET",urlPagina,true);
    xhttp.send();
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
        let icono = document.createElement('i');
        let iClass = document.createAttribute('class');
		aClass.value = "btn";
        attrHref.value = "#";
        aHref.setAttributeNode(attrHref);
        aHref.setAttributeNode(aClass);
        tdId.innerHTML = proyecto.id;
        tdNombre.innerHTML = proyecto.titulo;
        aHref.innerHTML = "Detalles";
        iClass.value = "material-icons";
        icono.innerHTML = "chevron_right";
        icono.setAttributeNode(iClass);
        aHref.appendChild(icono);
        tdHref.appendChild(aHref);
        tr.appendChild(tdId);
        tr.appendChild(tdNombre);
        tr.appendChild(tdHref);
        tablaProyectos.appendChild(tr);
        $(aHref).click(function(){
          obtenerDetalles(proyecto.id);
          $('#proyId').val(proyecto.id);
        });
    }
}

function obtenerDetalles(idProyecto){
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
                mostrarDetalles();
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

function generarPaginador(){
    let totalResultados = modelProyectos.totalResultados;
    let numeroResultados = modelProyectos.numeroResultados;
    let numeroPaginas = totalResultados/numeroResultados;
    let paginas = (numeroPaginas >= 10) ? 10 : numeroPaginas;
    //paginas = (totalResultados >= 15) ? paginas : 1;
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
    },500);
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

function submitForm(){
    let proyectoVal = proyecto.val();
    var xmlHttpReq = new XMLHttpRequest();
    var formData = new FormData(document.forms.namedItem("formCulminacion"));
    var action = "http://localhost:8000/proyecto/terminado";
    xmlHttpReq.open("POST",action,true);
    xmlHttpReq.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xmlHttpReq.onreadystatechange = function(respuesta) {
        if(xmlHttpReq.readyState == 4 && xmlHttpReq.status == 200){
            if(respuesta.target.response != undefined && respuesta.target.response != "" ){
                let mensaje = JSON.parse(respuesta.target.response);
                console.log('exito');
                console.log(modal);
                modal.modal();
                modal.modal('open');
                console.log(mensaje);
                modal_titulo.innerHTML = mensaje.titulo;
                modal_mensaje.innerHTML = mensaje.mensaje;
            }
        }
    }
    xmlHttpReq.send(formData);
}
