
$(document).ready(function(){
    let submit_button = $('#submit-resp');
    
    submit_button.click(function(){
        enviarFormulario();
    });

    $('#form-resp').submit(function(event){
        event.preventDefault(); 
    });
});

function enviarFormulario(){
    let modal = $('#modal');
    let modal_titulo = $('#titulo')[0];
    let modal_mensaje = $('#mensaje')[0];
    if(validarFormulario()){
        console.log('submit');
        let action = $('#form-resp').attr('action');
        console.log(action);
        let xmlHttpReq = new XMLHttpRequest();
        let formData = new FormData(document.forms.namedItem("form-resp"));
        xmlHttpReq.open("POST",action,true);
        xmlHttpReq.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xmlHttpReq.onreadystatechange = function(respuesta) {
            if (xmlHttpReq.readyState == 4 && xmlHttpReq.status == 200) {
                let mensaje = respuesta.target.response;
                if(mensaje != undefined && mensaje != ""){
                    mensaje = JSON.parse(mensaje);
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
}

function validarFormulario(){
    let res = true;
    let nombreResponsable = $('#usrName');
    let mensajeNombre = $('#mensaje-nombre')[0];
    let iconoNombre = $('#verificar-nombre')[0];
    let correo = $('#email');
    let mensajeCorreo = $('#mensaje-correo')[0];
    let iconoCorreo = $('#verificar-correo')[0];
    let validarCamposTexto = new RegExp("[a-zA-ZñíÁÍÚs]+");
    let validarCorreo = new RegExp("^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$");
    let nombreVal = nombreResponsable.val();
    let correoVal = correo.val();
    let validacionNombre = validarCamposTexto.test(nombreVal);
    let validacionNombreVacio = (nombreVal == "");
    let validacionCorreo = validarCorreo.test(correoVal);
    let validacionCorreoVacio = (correoVal == "");
    let validacionTamNombre = (nombreVal.length >= 6);

    if(!validacionNombreVacio){
        if(validacionNombre){
            if(validacionTamNombre){
                res = res && true;
                iconoNombre.className = "material-icons check";
                iconoNombre.innerHTML = "check";
                iconoNombre.style.display = "block";
                nombreResponsable[0].className = "validate valid";
                mensajeNombre.className = "text-ok"; 
            }else{
                res = res && false;
                iconoNombre.className = "material-icons cancel";
                iconoNombre.innerHTML = "cancel";
                iconoNombre.style.display = "block";
                nombreResponsable[0].className = "validate invalid";
                mensajeNombre.className = "text-error";
                mensajeNombre.innerHTML = "Ingrese al menos 6 caracteres";
            }
        }else{
            res = res && false;
            iconoNombre.className = "material-icons cancel";
            iconoNombre.innerHTML = "cancel";
            iconoNombre.style.display = "block";
            nombreResponsable[0].className = "validate invalid";
            mensajeNombre.className = "text-error";
            mensajeNombre.innerHTML = "Nombre invalido";
        }
    }else{
        res = res && false;
        iconoNombre.className = "material-icons cancel";
        iconoNombre.innerHTML = "cancel";
        iconoNombre.style.display = "block";
        nombreResponsable[0].className = "validate invalid";
        mensajeNombre.className = "text-error";
        mensajeNombre.innerHTML = "Este campo es obligatorio";
    }

    if(!validacionCorreoVacio){
        if(validacionCorreo){
            res = res && true;
            iconoCorreo.className = "material-icons check";
            iconoCorreo.innerHTML = "check";
            iconoCorreo.style.display = "block";
            correo[0].className = "validate valid";
            mensajeCorreo.className = "text-ok";
        }else{
            res = res && false;
            iconoCorreo.className = "material-icons cancel";
            iconoCorreo.innerHTML = "cancel";
            iconoCorreo.style.display = "block";
            correo[0].className = "validate invalid";
            mensajeCorreo.className = "text-error";
            mensajeCorreo.innerHTML = "Ingrese una dirección de correo electrónico válida";
        }
    }else{
        res = res && false;
        iconoCorreo.className = "material-icons cancel";
        iconoCorreo.innerHTML = "cancel";
        iconoCorreo.style.display = "block";
        correo[0].className = "validate invalid";
        mensajeCorreo.className = "text-error";
        mensajeCorreo.innerHTML = "Este campo es obligatorio";
    }

    return res;
}
