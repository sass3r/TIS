var motivo;
var opcionSeleccionada = undefined;
var mostrarTexto = false;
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
    let modalAccion = $('#modalAccion').attr('href','/oferta/'+proyId);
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
    });
    opcionViaje.change(function(){
        if(mostrarTexto){
            entradaTexto[0].style.display = "none";
            mostrarTexto = false;
        }
        motivo.val("renuncia por motivo de viaje");
        activarOpcion(opcionViaje);
    });
    opcionSobrecarga.change(function(){
        if(mostrarTexto){
            entradaTexto[0].style.display = "none";
            mostrarTexto = false;
        }
        motivo.val("renuncia por motivo de sobrecarga laboral");
        activarOpcion(opcionSobrecarga);
    });
    opcionOtro.change(function(){
        if(!mostrarTexto){
            entradaTexto[0].style.display = "block";
            mostrarTexto = true;
        }
        activarOpcion(opcionOtro);
    });

    motivoEntrada.change(function(){
        let razon = motivoEntrada.val();
        motivo.val(razon); 
    });

    enviarRenuncia.click(function(){
        console.log("Enviando Renuncia");
        submitForm(); 
    });
});

function activarOpcion(elemento){
    if(opcionSeleccionada != undefined)
        opcionSeleccionada[0].checked = false;
    elemento[0].checked = true;
    opcionSeleccionada = elemento;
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
