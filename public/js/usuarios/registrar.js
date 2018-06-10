$(document).ready(function(){
    let submit_button = $('#submit-usuario');

    $('select').material_select();
    $('#form-usr').submit(function(event){
        event.preventDefault(); 
    });

    submit_button.click(function(){
        enviarFormulario();
    });
});

function enviarFormulario(){
    let modal = $('#modal');
    let modal_titulo = $('#titulo')[0];
    let modal_mensaje = $('#mensaje')[0];
    if(validarFormulario() == true){
        console.log('submit');
        //let action = $('.form-usr').attr('action');
        let action = "http://localhost:8000/usuarios/registrar";
        console.log(action);
        let xmlHttpReq = new XMLHttpRequest();
        let formData = new FormData(document.forms.namedItem("form-usr"));
        xmlHttpReq.open("POST",action,true);
        xmlHttpReq.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xmlHttpReq.onreadystatechange = function(respuesta) {
            if (xmlHttpReq.readyState == 4) {
                if(xmlHttpReq.status == 200){
                    let mensaje = respuesta.target.response;
                    if(mensaje !== undefined && mensaje != ""){
                        $.unblockUI();
                        console.log('exito');
                        modal.modal();
                        modal.modal('open');
                        mensaje = JSON.parse(mensaje);
                        console.log(mensaje);
                        modal_titulo.innerHTML = mensaje.titulo;
                        modal_mensaje.innerHTML = mensaje.mensaje;
                    }
                }else{
                    let mensaje = respuesta.target.response;
                    console.log(xmlHttpReq.readyState);
                    console.log(xmlHttpReq.status);
                    if(mensaje !== undefined && mensaje != ""){
                        mensaje = JSON.parse(mensaje);
                        if(mensaje.email != undefined){ 
                            $.unblockUI();
                            modal.modal();
                            modal.modal('open');
                            console.log("Error email ya registrado");
                            modal_titulo.innerHTML = "Error";
                            modal_mensaje.innerHTML = "El email proporcionado ya existe en la base de datos";
                        }
                    }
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
    }else{
        console.log("formulario invalido");
    }
}

function validarFormulario(){
    let res = true;
    let nombreUsuario = $('#usrName');
    let mensajeNombre = $('#mensaje-nombre')[0];
    let iconoNombre = $('#verificar-nombre')[0];
    let correo = $('#email');
    let mensajeCorreo = $('#mensaje-correo')[0];
    let iconoCorreo = $('#verificar-correo')[0];
    let rol = $('#option');
    let mensajeRol = $('#mensaje-rol')[0];
    let iconoRol = $('#verificar-rol')[0];
    let password = $('#password');
    let mensajePassword = $('#mensaje-password')[0];
    let iconoPassword = $('#verificar-pass')[0];
    let passwordConf = $('#confPasswd');
    let mensajePasswordConf = $('#mensaje-conf-pass')[0];
    let iconoPasswordConf = $('#verificar-conf-pass')[0];
    let validarCamposTexto = new RegExp("[a-zA-ZñíÁÍÚs]+");
    let validarCorreo = new RegExp("^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$");
    let validarPasswd = new RegExp("^(?=\\w*\\d)(?=\\w*[A-Z])(?=\\w*[a-z])\\S{8,16}$");
    let nombreVal = nombreUsuario.val();
    let correoVal = correo.val();
    let passwordVal = password.val();
    let rolVal = rol.val();
    let passwordConfVal = passwordConf.val();
    let validacionNombre = validarCamposTexto.test(nombreVal);
    let validacionNombreVacio = (nombreVal == "");
    let validacionCorreo = validarCorreo.test(correoVal);
    let validacionCorreoVacio = (correoVal == "");
    let validacionTamNombre = (nombreVal.length >= 6);
    let validacionPasswd = validarPasswd.test(passwordVal);
    let validacionPasswdVacio = (passwordVal == "");
    let validacionPasswordConf = validarPasswd.test(passwordConfVal);
    let validacionPasswdConfVacio = (passwordConfVal == "");
    let validacionConfirmacion = (passwordVal == passwordConfVal);
    let validacionRol = (rolVal != null);

    if(!validacionNombreVacio){
        if(validacionNombre){
            if(validacionTamNombre){
                res = res && true;
                iconoNombre.className = "material-icons check";
                iconoNombre.innerHTML = "check";
                iconoNombre.style.display = "block";
                nombreUsuario[0].className = "validate valid";
                mensajeNombre.className = "text-ok"; 
            }else{
                res = res && false;
                iconoNombre.className = "material-icons cancel";
                iconoNombre.innerHTML = "cancel";
                iconoNombre.style.display = "block";
                nombreUsuario[0].className = "validate invalid";
                mensajeNombre.className = "text-error";
                mensajeNombre.innerHTML = "Ingrese al menos 6 caracteres";
            }
        }else{
            res = res && false;
            iconoNombre.className = "material-icons cancel";
            iconoNombre.innerHTML = "cancel";
            iconoNombre.style.display = "block";
            nombreUsuario[0].className = "validate invalid";
            mensajeNombre.className = "text-error";
            mensajeNombre.innerHTML = "Nombre invalido";
        }
    }else{
        res = res && false;
        iconoNombre.className = "material-icons cancel";
        iconoNombre.innerHTML = "cancel";
        iconoNombre.style.display = "block";
        nombreUsuario[0].className = "validate invalid";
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


    if(validacionRol){
        res = res && true;
        iconoRol.className = "material-icons check";
        iconoRol.innerHTML = "check";
        iconoRol.style.display = "block";
        rol[0].className = "validate valid";
        mensajeRol.className = "text-ok";
    }else{
        res = res && false;
        iconoRol.className = "material-icons cancel";
        iconoRol.innerHTML = "cancel";
        iconoRol.style.display = "block";
        rol[0].className = "validate invalid";
        mensajeRol.className = "text-error";
    }

    if(!validacionPasswdVacio){
        if(validacionPasswd){
            res = res && true;
            iconoPassword.className = "material-icons check";
            iconoPassword.innerHTML = "check";
            iconoPassword.style.display = "block";
            password[0].className = "validate valid";
            mensajePassword.className = "text-ok";
        }else{
            res = res && false;
            iconoPassword.className = "material-icons cancel";
            iconoPassword.innerHTML = "cancel";
            iconoPassword.style.display = "block";
            password[0].className = "validate invalid";
            mensajePassword.className = "text-error";
            mensajePassword.innerHTML = "La contraseña debe tener entre 8 y 16 caracteres, al menos un dígito, una minúscula y una mayúscula.";
        }
    }else{
        res = res && false;
        iconoPassword.className = "material-icons cancel";
        iconoPassword.innerHTML = "cancel";
        iconoPassword.style.display = "block";
        password[0].className = "validate invalid";
        mensajePassword.className = "text-error"; 
        mensajePassword.innerHTML = "Este campo es obligatorio";
    }

    if(!validacionPasswdVacio){
        if(validacionConfirmacion){
            res = res && true;
            iconoPasswordConf.className = "material-icons check";
            iconoPasswordConf.innerHTML = "check";
            iconoPasswordConf.style.display = "block";
            passwordConf[0].className = "validate valid";
            mensajePasswordConf.className = "text-ok";
        }else{
            res = res && false;
            iconoPasswordConf.className = "material-icons cancel";
            iconoPasswordConf.innerHTML = "cancel";
            iconoPasswordConf.style.display = "block";
            passwordConf[0].className = "validate invalid";
            mensajePasswordConf.className = "text-error";
            mensajePasswordConf.innerHTML = "Las contraseñas no coinciden";
        }
    }else{
        res = res && false;
        iconoPasswordConf.className = "material-icons cancel";
        iconoPasswordConf.innerHTML = "cancel";
        iconoPasswordConf.style.display = "block";
        passwordConf[0].className = "validate invalid";
        mensajePasswordConf.className = "text-error";
        mensajePasswordConf.innerHTML = "Este campo es obligatorio";
    }

    return res;
}
