var modelCargaHoraria = [];
var tribunalMax=0;
var idTribunales=[];
var idProyectoFinal;
$(document).ready(function(){
    let botonBuscar = $('#botonBuscar');
    botonBuscar.click(function(){
      let entradaTexto = $('#idProf');
      let entradaTextoVal = entradaTexto.val();
      let valida = entradaTextoVal.length > 6;
      if(valida){
        buscar(entradaTextoVal);
      }
    });
});


function buscar(cadena){
    let url = "http://localhost:8000/cargahoraria/profesional/" + cadena;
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

    },90);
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
        tdId.innerHTML = proyecto.id;
        tdNombre.innerHTML = proyecto.titulo;
        tr.appendChild(tdId);
        tr.appendChild(tdNombre);
        tablaProyectos.appendChild(tr);
    }
}
