var modelProyectoR = [];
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

$(document).ready(function(){
    profesionalAutocomplete = $('#autocomplete-profesional');
    modal = $('#modal');
    modal_titulo = $('#titulo')[0];
    modal_mensaje = $('#mensaje')[0];
    let botonBuscar = $('#botonBuscar');
    botonBuscar.click(function(){
      // let entradaTexto = $('#idProf');
      let entradaTextoVal = entradaTexto.val();
      let valida = entradaTextoVal.length > 6;
      if(valida){
        buscar(entradaTextoVal);
      }
    });
    //formRenuncia = $("#form-renuncia");
});

function buscarRenuncias(cadena){
    let url = "http://localhost:8000/renuncia/proyecto/" + cadena;
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(data) {
        if(xhttp.readyState == 4 && xhttp.status == 200){
            if(data.target.response != undefined){
                let response = data.target.response;
                console.log(response);
                if(response != ""){
                    let json = JSON.parse(response);
                    console.log(json);
                    modelProyectoR = json;
                }
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
    setTimeout(function(){
        mostrarResultados();
    },1000);
}

function mostrarResultados(){
    console.log("mostrando resultados");
    let tablaProyectos = $('#tBody')[0];
    tablaProyectos.innerHTML = "";
    let proyectos = modelProyectoR;
    console.log(proyectos);
    proyectosRenunciados = 0;
    for(let proyecto of proyectos){
        let tr = document.createElement('tr');
        let tdId  = document.createElement('td');
        let tdNombre = document.createElement('td');
        tdId.innerHTML = proyecto.id;
        tdNombre.innerHTML = proyecto.titulo;
        tr.appendChild(tdId);
        tr.appendChild(tdNombre);
        tablaProyectos.appendChild(tr);
        proyectosRenunciados = proyectosRenunciados + 1;
    }
    agregarNumero();
    if(modelProyectoR.length == 0){
        proyectosRenunciados = 0;
        agregarNumero();
        if(!mensajeMostrado){
            console.log("mostrando mensaje");
            modal.modal();
            modal.modal('open');
            modal_titulo.innerHTML = "Aviso";
            modal_mensaje.innerHTML = "No existen registros de renuncias del profesional"; 
            mensajeMostrado=true;
        }
    }
}

function agregarNumero() {
    let asignar = document.getElementById('numero');
    let num = document.createElement('p');
    asignar.innerHTML = "";
    num.innerText = "Numero de proyectos: "+ proyectosRenunciados;
    asignar.appendChild(num);
}

function queryProfesional(){
    termino = profesionalAutocomplete.val();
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
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
    setTimeoutProfesionales();
}

function setTimeoutProfesionales(){
    setTimeout(function(){
        profesionalAutocomplete.autocomplete({
            data: modelProfesionales,
        });
    },50);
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
    mensajeMostrado = false;
    buscarRenuncias(profesionalAutocomplete.val());
}
