var modelProfesional = [];
$(document).ready(function(){
    let botonBuscar = $('#botonBuscar');
    let entradaTexto = $('#idProf');
    let asignaBotones = $('.asigna.btn');
    botonBuscar.click(function(){
        buscar(entradaTexto.val());
    }); 
    for(let i=0;i<asignaBotones.length;i++){
        let boton = asignaBotones[i];
        let $boton = $(boton);
        let profId = $boton.attr('profId');
        let proyId = $boton.attr('proyId');
        $boton.click(function(){
            console.log("registrar tribunal "+profId);
            registrarTribunal(profId,proyId);
        });
    }

});

function registrarTribunal(profId,proyId){
    let inputProf = $('#profesional');
    let inputProy = $('#proyecto');
    inputProf.val(profId);
    inputProy.val(proyId);
    console.log(profId);
    console.log(proyId);
    submitForm();
}

function submitForm(){
    let modal = $('#modal');
    let modal_titulo = $('#titulo')[0];
    let modal_mensaje = $('#mensaje')[0];
    let formData = new FormData(document.forms.namedItem("formAsignacion"));
    let url = "http://localhost:8000/asignarTribunal";
    let xhttp = new XMLHttpRequest();
    xhttp.open("POST",url,true);
    xhttp.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhttp.onreadystatechange = function(respuesta) {
        if (xhttp.readyState == 4) {
            var mensaje = JSON.parse(respuesta.target.response);
            $.unblockUI();
            console.log('exito');
            modal.modal();
            modal.modal('open');
            console.log(mensaje);
            modal_titulo.innerHTML = mensaje.titulo;
            modal_mensaje.innerHTML = mensaje.mensaje;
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

function buscar(cadena){
    let url = "http://localhost:8000/profesionales/search/" + cadena;
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(data) {
        if(data.target.response != undefined){
            let response = data.target.response;
            console.log(response);
            if(response != ""){
                let json = JSON.parse(response);
                modelProfesional = json;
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
    let tablaProfesionales = $('#tBody')[0];
    tablaProfesionales.innerHTML = ""; 
    let profesionales = modelProfesional.data;
    let path = location.pathname
    let division = path.split('/');
    let proyId = division[2];
    console.log(profesionales);
    for(let profesional of profesionales){
        let tr = document.createElement('tr');
        let tdId  = document.createElement('td');
        let tdNombre = document.createElement('td');
        let tdButton = document.createElement('td');
        let button = document.createElement('button');
        let attrClass = document.createAttribute('class');
        attrClass.value = "asigna btn"
        let attrProy = document.createAttribute('proyId');
        attrProy.value = proyId;
        let attrProf = document.createAttribute('profId');
        attrProf.value = profesional.id;
        button.setAttributeNode(attrClass);
        button.setAttributeNode(attrProy);
        button.setAttributeNode(attrProf);
        tdButton.appendChild(button);
        tdId.innerHTML = profesional.id;
        tdNombre.innerHTML = profesional.nombre + " " + profesional.apellido_paterno + " " + profesional.apellido_materno;
        button.innerHTML = "Asignar";
        tr.appendChild(tdId);
        tr.appendChild(tdNombre);
        tr.appendChild(tdButton);
        tablaProfesionales.appendChild(tr);
    }

    let asignaBotones = $('.asigna.btn');
    for(let i=0;i<asignaBotones.length;i++){
        let boton = asignaBotones[i];
        let $boton = $(boton);
        let profId = $boton.attr('profId');
        let proyId = $boton.attr('proyId');
        $boton.click(function(){
            console.log("registrar tribunal "+profId);
            registrarTribunal(profId,proyId);
        });
    }
}

