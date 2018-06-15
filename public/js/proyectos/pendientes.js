var modeloPendientes = [];
var colLogo; 
var colNotificacion;
$(document).ready(function(){
    colLogo = $('#colLogo');
    colNotificacion = $('#colNotificacion');
    obtenerPendientes();
});

function obtenerPendientes(){
    let url = "http://localhost:8000/proyecto/pendientes/";
    console.log(url);
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(data) {
        if(xhttp.readyState == 4 && xhttp.status == 200){
            if(data.target.response != undefined){
                let response = data.target.response;
                console.log(response);
                if(response != ""){
                    modeloPendientes = JSON.parse(response);
                    console.log(modeloPendientes);
                    if(modeloPendientes.length > 0){
                        colLogo[0].className = "col l10 m10 s10";
                        mostrarResultados();
                    }
                }
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
}

function mostrarResultados(){
    let ulProyectosPendientes = $('#proyectos-pendientes')[0];
    let pendientes = modeloPendientes;
    colNotificacion[0].style.display = "block";
    for(let pendiente in pendientes){
        let li = document.createElement('li');
        let a = document.createElement('a');
        let aHrefAttr = document.createAttribute('href');
        let numero = parseInt(pendiente)+1;
        aHrefAttr.value = "oferta/"+pendientes[pendiente].id;
        a.setAttributeNode(aHrefAttr);
        a.innerHTML = "Proyecto Pendiente #"+numero;
        li.appendChild(a);
        ulProyectosPendientes.appendChild(li);
    }
}

