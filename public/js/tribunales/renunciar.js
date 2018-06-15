var motivo;
var opcionSeleccionada = undefined;
var mostrarTexto = false;
var errorFormulario;
var redireccion;
$(document).ready(function(){
    let opcionSalud = $('#salud');
    let opcionViaje = $('#viaje');
    let opcionSobrecarga = $('#sobrecarga');
    let opcionOtro = $('#otros');
    let entradaTexto = $('#entradaTexto');
    let motivoEntrada = $('#motivoEntrada');
    let profesional = $('#profId');
    let proyecto = $('#proyId');
    let motivo = $('#motivo');
    let path = location.pathname
    let division = path.split('/');
    let profId = division[3];
    let proyId = division[4];
    let enviarRenuncia = $('#enviar-renuncia');
    redireccion = '/oferta/'+proyId;
    let modalAccion = $('#modalAccion').attr('href',redireccion);
    profesional.val(profId);
    proyecto.val(proyId);

    $('#defaultForm').submit(function(event){
        event.preventDefault(); 
    });

    opcionSalud.change(function(){
        if(mostrarTexto){
            entradaTexto[0].style.display = "none";
            mostrarTexto = false;
        }
        motivo.val("renuncia por motivo de salud");
        activarOpcion(opcionSalud);
        correccionOpcion();
    });
    opcionViaje.change(function(){
        if(mostrarTexto){
            entradaTexto[0].style.display = "none";
            mostrarTexto = false;
        }
        motivo.val("renuncia por motivo de viaje");
        activarOpcion(opcionViaje);
        correccionOpcion();
    });
    opcionSobrecarga.change(function(){
        if(mostrarTexto){
            entradaTexto[0].style.display = "none";
            mostrarTexto = false;
        }
        motivo.val("renuncia por motivo de sobrecarga laboral");
        activarOpcion(opcionSobrecarga);
        correccionOpcion();
    });
    opcionOtro.change(function(){
        if(!mostrarTexto){
            entradaTexto[0].style.display = "block";
            mostrarTexto = true;
        }
        activarOpcion(opcionOtro);
        correccionOpcion();
    });

    motivoEntrada.change(function(){
        let razon = motivoEntrada.val();
        motivo.val(razon); 
        correccionOpcion();
    });

    enviarRenuncia.click(function(){
        console.log("Enviando Renuncia");
        if(validarOpcion()){ 
            submitForm(); 
        }else{
            console.log("existen errores");
            errorFormulario = true;
        }
    });
});

function activarOpcion(elemento){
    if(opcionSeleccionada != undefined)
        opcionSeleccionada[0].checked = false;
    elemento[0].checked = true;
    opcionSeleccionada = elemento;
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
    let modal = $('#modal');
    let modal_titulo = $('#titulo')[0];
    let modal_mensaje = $('#mensaje')[0];
    let xmlHttpReq = new XMLHttpRequest();
    let formData = new FormData(document.forms.namedItem("formRenuncia"));
    let action = "http://localhost:8000/profesionales/renuncia/registrar";
    xmlHttpReq.open("POST",action,true);
    xmlHttpReq.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xmlHttpReq.onreadystatechange = function(respuesta) { 
        if(xmlHttpReq.readyState == 4 && xmlHttpReq.status == 200){
            if(respuesta.target.response != undefined){
                var mensaje = JSON.parse(respuesta.target.response);
                $.unblockUI();
                console.log('exito');
                modal.modal();
                modal.modal('open');
                console.log(mensaje);
                modal_titulo.innerHTML = mensaje.titulo;
                modal_mensaje.innerHTML = mensaje.mensaje;
                setTimeout(function(){
                    location.pathname = redireccion; 
                },3000);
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
    xmlHttpReq.send(formData);
}

function validarOpcion(){
    let res = true;
    let motivoEntrada = $('#motivoEntrada');
    let iconoOpcion = $('#verificar-opcion')[0];
    let iconoEntrada = $('#verificar-entrada')[0];
    let mensajeEntrada = $('#mensaje-otro')[0];
    let mensajeOpcion = $('#mensaje-opcion')[0];
    if (opcionSeleccionada == undefined){
        res = res && false;
        iconoOpcion.className = "material-icons cancel";
        iconoOpcion.innerHTML = "cancel";
        iconoOpcion.style.display = "block";
        mensajeOpcion.className = "text-error";
    }else{
        res = res && true;
        iconoOpcion.className = "material-icons check";
        iconoOpcion.innerHTML = "check";
        iconoOpcion.style.display = "block";
        mensajeOpcion.className = "text-ok";
        if (opcionSeleccionada.attr('id') == "otros"){
            if(motivoEntrada.val() == ""){
                res = res && false;
                iconoEntrada.className = "material-icons cancel";
                iconoEntrada.innerHTML = "cancel";
                iconoEntrada.style.display = "block";
                mensajeEntrada.className = "text-error";
            }else{
                res = res && true;
                iconoEntrada.className = "material-icons check";
                iconoEntrada.innerHTML = "check";
                iconoEntrada.style.display = "block";
                mensajeEntrada.className = "text-ok"; 
            }
        }
    }
    return res;
}

function correccionOpcion(){
    let iconoOpcion = $('#verificar-opcion')[0];
    let mensajeOpcion = $('#mensaje-opcion')[0];
    if(errorFormulario){
        iconoOpcion.className = "material-icons check";
        iconoOpcion.innerHTML = "cancel";
        iconoOpcion.style.display = "none";
        mensajeOpcion.className = "text-ok";
    }
}

function correccionEntrada(){
    let iconoEntrada = $('#verificar-entrada')[0];
    let mensajeEntrada = $('#mensaje-otro')[0];
    if(errorFormulario){
        iconoEntrada.className = "material-icons prefix check";
        iconoEntrada.innerHTML = "cancel";
        iconoEntrada.style.display = "none";
        mensajeEntrada.className = "text-ok";
    }
}
