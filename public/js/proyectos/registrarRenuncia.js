var modelCargaHoraria = [];
var tribunalMax=0;
var idTribunales=[];
var idProyectoFinal;
var idProfesional;
var entradaTexto;
var termino;
$(document).ready(function(){
    let botonBuscar = $('#botonBuscar');
    entradaTexto = $('#idProf');
    $('select').material_select();
    botonBuscar.click(function(){
      let entradaTextoVal = entradaTexto.val();
      console.log(entradaTextoVal);
      let valida = entradaTextoVal.length > 6;
      if(valida){
        buscar(entradaTextoVal);
      }
    });
});

function buscar(cadena){
    let url = "http://localhost:8000/carga/profesional/" + cadena;
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(data) {
        if(data.target.response != undefined){
            let response = data.target.response;
            console.log(response);
            if(response != ""){
                let json = JSON.parse(response);
                modelCargaHoraria = json;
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

function mostrarResultados(){
    console.log("mostrando resultados");
    let tablaProyectos = $('#tBody')[0];
    tablaProyectos.innerHTML = "";
    let proyectos = modelCargaHoraria;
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
        attrHref.value = "renuncia/"+idProfesional+"/"+proyecto.id;
        aHref.setAttributeNode(attrHref);
        aHref.setAttributeNode(aClass);
        tdHref.appendChild(aHref);
        aHref.innerHTML = "Renuncia";
        tdId.innerHTML = proyecto.id;
        tdNombre.innerHTML = proyecto.titulo;
        tr.appendChild(tdId);
        tr.appendChild(tdNombre);
        tr.appendChild(tdHref);
        tablaProyectos.appendChild(tr);
    }

}
function queryProfesional(){
    termino = entradaTexto.val();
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
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
    setTimeoutProfesionales();
}
function procesarProfesionales(profesionales){
    modelProfesionales = {};
    profesionales.forEach(function(profesional){
        nombre = profesional.nombre + " " + profesional.apellido_paterno + " " + profesional.apellido_materno;
        id = profesional.id;
        modelProfesionales[nombre] = id;
    });
}
function setTimeoutProfesionales(){
    setTimeout(function(){
        entradaTexto.autocomplete({
            data: modelProfesionales,
        });
    },50);
}
function setProfesional(){
  buscar(entradaTexto.val());
  idProfesional = modelProfesionales[entradaTexto.val()];
}
