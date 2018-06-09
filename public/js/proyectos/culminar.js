var txtVal;
var proyect;
var formProyecto;
var buscarProyecto;
var modal;
var modal_titulo;
var modal_mensaje;
$(function() {
  modal = $('#modal');
  modal_titulo = $('#titulo')[0];
  modal_mensaje = $('#mensaje')[0];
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
           alert('Fecha invalida. La fecha no debe sobrepasar la fecha actual');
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
    },90);
}

function mostrarResultados(){
    console.log("mostrando resultados");
    let tablaProyectos = $('#tBody')[0];
    tablaProyectos.innerHTML = "";
    let proyectos = modelProyectos.data;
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
    }
}

function submitForm(){
    let proyectoVal = proyecto.val();
    var xmlHttpReq = new XMLHttpRequest();
    var formData = new FormData(document.forms.namedItem("autocomplete-profesional"));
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
                alert(mensaje);
                console.log(mensaje);
                modal_titulo.innerHTML = mensaje.titulo;
                modal_mensaje.innerHTML = mensaje.mensaje;
            }
        }
    }
    xmlHttpReq.send(formData);
}
