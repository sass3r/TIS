var modeloAreas;
var formularioAreas;
var enviar;
var subarea;
var caja;
var comprobado;
var modalTitulo;
var modalMensaje;
var errorFormulario;

$(document).ready(function(){
    formularioAreas = $("#formulario-areas");
    enviar = $('#enviar-area');
    subarea = $('#subarea');
    caja = $('#verificacionSubarea');
    modalTitulo = $('#titulo')[0];
    modalMensaje = $('#mensaje')[0];
    comprobado = false;
    errorFormulario = false;
    caja[0].checked = false;

    formularioAreas.keypress(function(e) {
        if (e.which == 13) {
            return false;
        }
    });

    caja.click(function(){
        if(comprobado){
            comprobado = false;
            caja[0].checked = false;
            subarea[0].style = "display:none;";
        }else{
            comprobado = true;
            caja[0].checked = true;
            subarea[0].style = "display:block;";
        }
    });

    $('.chips-autocomplete').chips({
        autocompleteOptions: {
            data: {}
        },
    });

    let elemento = document.querySelector('.chips');
    let instancia = M.Chips.getInstance(elemento);

    instancia.$input[0].onchange = correccionSubArea;
    instancia.$input[0].onkeydown = function(){
        let valor = instancia.$input.val();
        search(valor);
    };

    console.log(instancia);

    enviar.click(function(){
        if(validarFormulario()){
            let elemento = document.querySelector('.chips');
            let instancia = M.Chips.getInstance(elemento);
            console.log('enviar formulario');
            console.log(instancia)
            var datoChip = instancia.chipsData[0];
            if(datoChip != undefined){
                var llave = datoChip.tag;
                var area_id = modeloAreas[llave].id;
                console.log('area_id');
                console.log(area_id);
                let campoArea = $('#id_area');
                campoArea.val(area_id);
            }
            enviarFormulario();
        }else{
            errorFormulario = true;
        }
    });

});

function enviarFormulario(){
    var modal = $('#modal');
    var xmlHttpReq = new XMLHttpRequest();
    var datosFormulario = new FormData(document.forms.namedItem("formulario-areas"));
    var accion = "http://localhost:8000/areas/registrar";
    xmlHttpReq.open("POST",accion,true);
    xmlHttpReq.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xmlHttpReq.onreadystatechange = function(respuesta) {
        if(xmlHttpReq.readyState == 4 && xmlHttpReq.status == 200){
            if(respuesta.target.response != undefined && respuesta.target.response != "" ){
                let mensaje = JSON.parse(respuesta.target.response);
                $.unblockUI();
                console.log('exito');
                modal.modal();
                modal.modal('open');
                console.log(mensaje);
                modalTitulo.innerHTML = mensaje.titulo;
                modalMensaje.innerHTML = mensaje.mensaje;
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
    xmlHttpReq.send(datosFormulario);
}

function search(termino){
    let url = "http://localhost:8000/areas/search/";
    let xhttp = new XMLHttpRequest();
    url += termino;
    console.log(url);
    xhttp.onreadystatechange = function(data) {
        if(xhttp.readyState == 4 && xhttp.status == 200){
            respuesta = data.target.response;
            if(respuesta != undefined && respuesta !=""){
                respuesta = JSON.parse(respuesta);
                arregloDatos = respuesta.data;
                procesarAreas(arregloDatos);
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
    setTimeoutAreas();
}

function procesarAreas(areas){
    modeloAreas = {};
    areas.forEach(function(area){
        modelo = {};
        nombre = area.nombre;
        id = area.id;
        modelo['id'] = id;
        modelo['text'] = nombre;
        modeloAreas[nombre] = modelo;
    });
    console.log("procesarAreas");
    console.log(modeloAreas);
}

function setTimeoutAreas(){
    setTimeout(function(){
        console.log("Timeout");
        console.log(modeloAreas);
        $('.chips-autocomplete').chips({
            autocompleteOptions: {
                data: modeloAreas,
            }
        });
    },50);
}

function validarFormulario(){
    let elemento = document.querySelector('.chips');
    let instancia = M.Chips.getInstance(elemento);
    let respuesta = true;
    let areaNombre = $('#arName');
    let areaNombreValor = areaNombre.val();
    let descripcion = $('#textarea1');
    let descripcionValor = descripcion.val();
    let iconoNombre = $('#verificar-nombre')[0];
    let mensajeNombre = $('#mensaje-nombre')[0];
    let iconoDescripcion = $('#verificar-descripcion')[0];
    let mensajeDescripcion = $('#mensaje-descripcion')[0];
    let iconoSubArea = $('#verificar-subarea')[0];
    let mensajeSubArea = $('#mensaje-subarea')[0];
    let areaPadre = instancia.chipsData[0];
    let validarCamposTexto = new RegExp('[a-zA-ZñíÁÍÚs]+');

    let validacion = validarCamposTexto.test(areaNombreValor);
    if(validacion){
        respuesta = respuesta && true;
        iconoNombre.className = "material-icons prefix check";
        iconoNombre.innerHTML = "check";
        iconoNombre.style.display = "block";
        areaNombre[0].className = "validate valid";
        mensajeNombre.className = "text-ok";
    }else{
        respuesta = respuesta && false;
        iconoNombre.className = "material-icons sufix cancel";
        iconoNombre.innerHTML = "cancel";
        iconoNombre.style.display = "block";
        areaNombre[0].className = "validate invalid";
        mensajeNombre.className = "text-error";
    }

    validacion = validarCamposTexto.test(descripcionValor);
    if(validacion){
        respuesta = respuesta && true;
        iconoDescripcion.className = "material-icons prefix check";
        iconoDescripcion.innerHTML = "check";
        iconoDescripcion.style.display = "block";
        descripcion[0].className = "materialize-textarea validate valid";
        mensajeDescripcion.className = "text-ok";
    }else{
        respuesta = respuesta && false;
        iconoDescripcion.className = "material-icons sufix cancel";
        iconoDescripcion.innerHTML = "cancel";
        iconoDescripcion.style.display = "block";
        descripcion[0].className = "materialize-textarea validate invalid";
        mensajeDescripcion.className = "text-error";
    }

    if(comprobado){
        if(areaPadre == undefined){
            respuesta = respuesta && false;
            iconoSubArea.className = "material-icons prefix cancel";
            iconoSubArea.innerHTML = "cancel";
            iconoSubArea.style.display = "block";
            mensajeSubArea.className = "text-error";
        }else{
            respuesta = respuesta && true;
            iconoSubArea.className = "material-icons prefix check";
            iconoSubArea.innerHTML = "check";
            iconoSubArea.style.display = "block";
            mensajeSubArea.className = "text-ok";
        }
    }else{
        respuesta = respuesta && true;
        iconoSubArea.style.display = "none";
        mensajeSubArea.className = "text-ok";
    }

    return respuesta;
}

function correccionNombre(){
    let areaNombre = $('#arName');
    let iconoNombre = $('#verificar-nombre')[0];
    let mensajeNombre = $('#mensaje-nombre')[0];
    if(errorFormulario){
        iconoNombre.className = "material-icons prefix check";
        iconoNombre.innerHTML = "cancel";
        iconoNombre.style.display = "none";
        areaNombre[0].className = "validate valid";
        mensajeNombre.className = "text-ok";
    }
}

function correccionDescripcion(){
    let descripcion = $('#textarea1');
    let iconoDescripcion = $('#verificar-descripcion')[0];
    let mensajeDescripcion = $('#mensaje-descripcion')[0];
    if(errorFormulario){
        iconoDescripcion.className = "material-icons prefix check";
        iconoDescripcion.innerHTML = "cancel";
        iconoDescripcion.style.display = "none";
        descripcion[0].className = "materialize-textarea validate valid";
        mensajeDescripcion.className = "text-ok";
    }
}

function correccionSubArea(){
    let iconoSubArea = $('#verificar-subarea')[0];
    let mensajeSubArea = $('#mensaje-subarea')[0];
    if(errorFormulario){
        iconoSubArea.className = "material-icons prefix check";
        iconoSubArea.innerHTML = "cancel";
        iconoSubArea.style.display = "none";
        mensajeSubArea.className = "text-ok";
    }
}
