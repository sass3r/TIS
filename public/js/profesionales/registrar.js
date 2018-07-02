
var form_profesional;
var submit;
var checkBox;
var checked;
var modal_titulo;
var modal_mensaje;
var errorForm;
var modal_titulo;
var modal_titulo;
$(document).ready(function(){
    form_profesional = $("#form-prof");
    modal_titulo = $('#titulo')[0];
    modal_mensaje = $('#mensaje')[0];
    submit = $('#submit-profesional');
    errorForm = false;
    submit.click(function(){
     if(validarFormularioProfesional()){
        submitForm();
     }
     else{
       errorForm = true;

     }
    });
    $('select').material_select();
});

function validarFormularioProfesional(){
  let res = true;
  let nombreProfesional = $('#firstName');
  let apellidoPaternoProfesional = $('#patLastname');
  let apellidoMaternoProfesional = $('#matLastname');
  let ci = $('#ci');
  // let direccion = $('#address');
  let email = $('#email');
  let telefono = $('#phone');
  //
  let nombreProfesionalVal = nombreProfesional.val();
  let apellidoPaternoProfesionalVal = apellidoPaternoProfesional.val();
  let apellidoMaternoProfesionalVal = apellidoMaternoProfesional.val();
  let ciVal = ci.val();
  let telefonoVal = telefono.val();
  let emailVal = email.val();
  // let direccionVal = direccion.val();

  let iconoNombreProfesional = $('#verificar-nombre')[0];
  let iconoApellidoPaternoProfesional = $('#icono-apellidoPat')[0];
  let iconoApellidoMaternoProfesional = $('#icono-Mat')[0];
  let iconoCi = $('#icono-ci')[0];
  let iconoTelefono = $('#iconoMensaje')[0];
  let iconoEmail = $('#verificar-correo')[0];
  // let iconoDireccion = $('#iconoAddress');
  //
  let mensajeNombreProfesional = $('#mensaje-nombre')[0];
  let mensajeApellidoPaternoProfesional = $('#mensaje-apellido')[0];
  let mensajeApellidoMaternoProfesional = $('#apellidoMaterno')[0];
  let mensajeCi = $('#Mensaje-ci')[0];
  let mensajeTelefono = $('#menajeTelefono')[0];
  let mensajeEmail = ('#msjVacio')[0];
  // //let MensajeDireccion = $('#');
  //
  let validarCamposTexto = new RegExp('[a-zA-ZñíÁÍÚs]+');
  let validacion = validarCamposTexto.test(nombreProfesionalVal);
   if(validacion){
      res = res && true;
      iconoNombreProfesional.className = "material-icons prefix check";
      iconoNombreProfesional.innerHTML = "check";
      iconoNombreProfesional.style.display = "block";
      nombreProfesional[0].className = "validate valid";
      mensajeNombreProfesional.className = "text-ok";
  }else{
    res = res && false;
    iconoNombreProfesional.className = "material-icons sufix cancel";
    iconoNombreProfesional.innerHTML = "cancel";
    iconoNombreProfesional.style.display = "block";
    nombreProfesional[0].className = "validate invalid";
    mensajeNombreProfesional.className = "text-error";
  }
  // validacion de apellido paterno
  validacion = validarCamposTexto.test(apellidoPaternoProfesionalVal);
   if(validacion){
    res = res && true;
    iconoApellidoPaternoProfesional.className = "material-icons prefix check";
    iconoApellidoPaternoProfesional.innerHTML = "check";
    iconoApellidoPaternoProfesional.style.display = "block";
    apellidoPaternoProfesional[0].className = "validate valid";
    mensajeApellidoPaternoProfesional.className = "text-ok";
  }else{
    res = res && false;
    iconoApellidoPaternoProfesional.className = "material-icons sufix cancel";
    iconoApellidoPaternoProfesional.innerHTML = "cancel";
    iconoApellidoPaternoProfesional.style.display = "block";
    apellidoPaternoProfesional[0].className = "validate invalid";
    mensajeApellidoPaternoProfesional.className = "text-error";
  }
  // validacion de apellido materno
  validacion = validaApellidoMaterno(apellidoMaternoProfesionalVal);
  console.log("validacion apMat " + validacion);
   if(validacion){
      res = res && true;
      iconoApellidoMaternoProfesional.className = "material-icons prefix check";
      iconoApellidoMaternoProfesional.innerHTML = "check";
      iconoApellidoMaternoProfesional.style.display = "block";
      apellidoPaternoProfesional[0].className = "validate valid";
      mensajeApellidoMaternoProfesional.className = "text-ok";
  }else{
    res = res && false;
    iconoApellidoMaternoProfesional.className = "material-icons sufix cancel";
    iconoApellidoMaternoProfesional.innerHTML = "cancel";
    iconoApellidoMaternoProfesional.style.display = "block";
    apellidoMaternoProfesional[0].className = "validate invalid";
    mensajeApellidoMaternoProfesional.className = "text-error";
  }
  // validacion de carnet de identidad
  let validacionCi = new RegExp('[0-9]*[a-zA-Z]?');
  let validaNumero = validacionCi.test(ciVal);
  if(validaNumero){
      res = res && true;
      iconoCi.className = "material-icons prefix check";
      iconoCi.innerHTML = "check";
      iconoCi.style.display = "block";
      ci[0].className = "validate valid";
      mensajeCi.className = "text-ok";
  }else{
      res = res && false;
      iconoCi.className = "material-icons sufix cancel";
      iconoCi.innerHTML = "cancel";
      iconoCi.style.display = "block";
      ci[0].className = "validate invalid";
      mensajeCi.className = "text-error";
  }
  // validacion de telefono
  let validaTelefono = validarTelefono(telefonoVal);
  //console.log(validaTelefono);
  if(validaTelefono){
    console.log("validacion telefono " + validaTelefono);
    res = res && true;
    iconoTelefono.className = "material-icons prefix check";
    iconoTelefono.innerHTML = "check";
    iconoTelefono.style.display = "block";
    telefono[0].className = "validate valid";
    mensajeTelefono.className = "text-ok";
  }
  else{
    res = res && false;
    iconoTelefono.className = "material-icons sufix cancel";
    iconoTelefono.innerHTML = "cancel";
    iconoTelefono.style.display = "block";
    telefono[0].className = "validate invalid";
    mensajeTelefono.className = "text-error";
  }
  // validacion de correo electronico
  let validaCorreo = validaEmail(emailVal);
  if(validaCorreo){
     res = res && true;
     iconoEmail.className = "material-icons prefix check";
     iconoEmail.innerHTML = "check";
     iconoEmail.style.display = "block";
     email[0].className = "validate valid";
     mensajeEmail.className = "text-ok";
 }else{
   res = res && false;
   iconoEmail.className = "material-icons sufix cancel";
   iconoEmail.innerHTML = "cancel";
   iconoEmail.style.display = "block";
   email[0].className = "validate invalid";
   mensajeEmail.className = "text-error";
 }

  //validacion de selector para titulos academicos
  // if(select.val() != null){
  //     res = res && true;
  //     iconoSelect.className = "material-icons check";
  //     iconoSelect.innerHTML = "check";
  //     iconoSelect.style.display = "block";
  //     selectInput.className = "select-dropdown valid";
  //     mensajeSelect.className = "text-ok";
  // }else{
  //     res = res && false;
  //     iconoSelect.className = "material-icons cancel";
  //     iconoSelect.innerHTML = "cancel";
  //     iconoSelect.style.display = "block";
  //     selectInput.className = "select-dropdown invalid";
  //     mensajeSelect.className = "text-error";
  // }

  return res;
}
function validaApellidoMaterno(apellidoMaterno){
  let valida = false;
  let validaApMaterno = RegExp('^[a-zA-Z]*');
  if(apellidoMaterno.length != 0 && apellidoMaterno!= null){
    let validar = validaApMaterno.test(apellidoMaterno);
    if(validar){
      valida = true;
    }
  }else{
     valida = true;
  }
  return valida;
}
function validaEmail(correo){
  let valida = false;
  let expresion = new RegExp("^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$");
  if(correo.length != 0 || correo != null){
      let validar = expresion.test(correo);
      if(validar){
        valida = true;
      }
  }
  return valida;
}
function validarTelefono(telefono){
    let valida = false;
    let expresion = new RegExp('[0-9]*');
    let validar = expresion.test(telefono);

    if(telefono != null || telefono.length != 0){
      if(telefono.length >=7 &&telefono.length <=8){
        if(validar === true){
          valida = true;
        }
      }

    }
    else{
      valida = true;
    }

    return valida;
}
function submitForm(){
    console.log("enviando");
    var modal = $('#modal');
    var xmlHttpReq = new XMLHttpRequest();
    var formData = new FormData(document.forms.namedItem("form-prof"));
    console.log("formData : "+ formData);
    var action = "http://localhost:8000/profesionales/registrar";
    xmlHttpReq.open("POST",action,true);
    xmlHttpReq.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xmlHttpReq.onreadystatechange = function(respuesta) {
        if (xmlHttpReq.readyState == 4) {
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
    xmlHttpReq.send(formData);
}
function ValidaNombre(){
  let firstName = $('#firstName');
  let iconoNombre = $('#verificar-nombre')[0];
  let mensajeNombre = $('#mensaje-nombre')[0];
  if(errorForm){
      iconoNombre.className = "material-icons prefix check";
      iconoNombre.innerHTML = "cancel";
      iconoNombre.style.display = "none";
      firstName[0].className = "validate valid";
      mensajeNombre.className = "text-ok";
  }
}
function validatePatLastName(){
  let patLastName = $('#patLastname');
  let mensajeLastName = $('#mensaje-apellido')[0];
  let iconoLastName = $('#icono-apellidoPat')[0];
  if(errorForm){
    iconoLastName.className = "material-icons prefix check";
    iconoLastName.innerHTML = "cancel";
    iconoLastName.style.display = "none";
    patLastName[0].className = "validate valid";
    mensajeLastName.className = "text-ok";
  }
}
function validateMonLastName(){
  let matLastName = $('#matLastname');
  //let mensajeMatLastName = $('#Mensaje-ci');
  let iconoMatLastName = $('#icono-Mat')[0];
  if(errorForm){
    iconoMatLastName.className = "material-icons prefix check";
    iconoMatLastName.innerHTML = "cancel";
    iconoMatLastName.style.display = "none";
    matLastName[0].className = "validate valid";
    //mensajeMatLastName.className = "text-ok";
  }
}
function validateCi(){
  let ci = $('#ci');
  let mensajeCi = $('#Mensaje-ci');
  let iconoCi = $('#icono-ci');
  if(errorForm){
    iconoCi.className = "material-icons prefix check";
    iconoCi.innerHTML = "cancel";
    iconoCi.style.display = "none";
    ci[0].className = "validate valid";
    mensajeCi.className = "text-ok";
  }
}
function validaTelefono(){
   let telefono = $('#phone');
   let mensajeTelefono = $('#menajeTelefono');
   let iconoTefono = $('#iconoMensaje');
   if(errorForm){
     iconoTefono.className = "material-icons prefix check";
     iconoTefono.innerHTML = "cancel";
     iconoTefono.style.display = "none";
     telefono[0].className = "validate valid";
     mensajeTelefono.className = "text-ok";
   }
}
function validarDireccion(){
  let direccion = $('#address');
  // let mensajeDireccion =$('#');
  let iconoDescripcion = $('#iconoAddress');
  if(errorForm){
    iconoDescripcion.className = "material-icons prefix check";
    iconoDescripcion.innerHTML = "cancel";
    iconoDescripcion.style.display = "none";
    direccion[0].className = "validate valid";
    //direccion.className = "text-ok";
  }
}
function validaCorreo(){
  let correo = $('#email');
  let mensajeCorreo = $('#Mensaje-correo');
  let iconoCorreo = $('#verificar-correo');
  if(errorForm){
    iconoCorreo.className = "material-icons prefix check";
    iconoCorreo.innerHTML = "cancel";
    iconoCorreo.style.display = "none";
    correo[0].className = "validate valid";
    mensajeCorreo.className = "text-ok";
  }
}
