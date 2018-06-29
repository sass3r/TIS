var form;
var submit_button;
var modal;
var modal_titulo;
var modal_mensaje;
var errorForm;

$(document).ready(function(){
    form = $('.form-excel');
    submit_button = $('#submit');
    modal = $('#modal');
    modal_titulo = $('#titulo')[0];
    modal_mensaje = $('#mensaje')[0];
    errorForm = false;
    $('select').material_select();
    //let caret = $('.caret');
    //caret[0].style.display = "none";

    submit_button.click(function(){
        if(validarFormulario()){
            console.log('submit');
            var archivoExcel = $('#excelFile')[0].files[0];
            var action = $('.form-excel').attr('action');
            console.log(action);
            var xmlHttpReq = new XMLHttpRequest();
            var formData = new FormData(document.forms.namedItem("form-file"));
            xmlHttpReq.open("POST",action,true);
            xmlHttpReq.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xmlHttpReq.onreadystatechange = function(respuesta) {
                if (xmlHttpReq.readyState == 4) {
                    console.log(respuesta);
                    if(respuesta.target.response != undefined){
                        var mensaje = JSON.parse(respuesta.target.response);
                        var repetidos = mensaje.repetidos;
                        $.unblockUI();
                        console.log('exito');
                        modal.modal();
                        modal.modal('open');
                        console.log(mensaje);
                        modal_titulo.innerHTML = mensaje.titulo;
                        modal_mensaje.innerHTML = mensaje.mensaje;
                        if(repetidos != undefined){
                            if(repetidos.length > 0){
                                modal_titulo.innerHTML = "Error";
                                var buffer = "El archivo ya ha sido migrado en el sistema anteriormente";
                                /*repetidos.forEach(function(repetido){
                                    buffer += repetido.repetido + "<br/>";
                                });
                                */
                                modal_mensaje.innerHTML = buffer;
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
            errorForm = true;
        }
    });
});

function validarFormulario(){
    let res = true;
    let select = $('#option');
    let selectInput = $('.select-dropdown')[0];
    let archivoInput = $('#file-path')[0];
    let archivo = $('#excelFile')[0].files[0];
    let iconoSelect = $('#verificar-categoria')[0];
    let iconoArchivo = $('#verificar-archivo')[0];
    let mensajeSelect = $('#mensaje-categoria')[0];
    let mensajeArchivo = $('#mensaje-archivo')[0];
    let mensajePeso = $('#mensaje-peso')[0];
    let mensajeExtension = $('#mensaje-extension')[0];
    let mensaje = {};

    if(select.val() != null){
        res = res && true;
        iconoSelect.className = "material-icons check";
        iconoSelect.innerHTML = "check";
        iconoSelect.style.display = "block";
        selectInput.className = "select-dropdown valid";
        mensajeSelect.className = "text-ok";
    }else{
        res = res && false;
        iconoSelect.className = "material-icons cancel";
        iconoSelect.innerHTML = "cancel";
        iconoSelect.style.display = "block";
        selectInput.className = "select-dropdown invalid";
        mensajeSelect.className = "text-error";
    }

    if(archivo != undefined){
        let nombreArchivo = archivo.name;
        let extension = obtenerExtension(nombreArchivo);
        if(extension == "xlsx"){
            res = res && true;
            if(archivo.size < 3145728){
                res = res && true;
                iconoArchivo.className = "material-icons check";
                iconoArchivo.innerHTML = "check";
                iconoArchivo.style.display = "block";
                archivoInput.className = "file-path validate valid";
                mensajeArchivo.className = "text-ok";
                mensajePeso.className = "text-ok";
                mensajeExtension.className = "text-ok";
            }else{
                res = res && false;
                iconoArchivo.className = "material-icons cancel";
                iconoArchivo.innerHTML = "cancel";
                iconoArchivo.style.display = "block";
                archivoInput.className = "file-path validate invalid";
                mensajeArchivo.className = "text-ok";
                mensajeExtension.className = "text-ok";
                mensajePeso.className = "text-error";
            }
        }else{
            res = res && false;
            iconoArchivo.className = "material-icons cancel";
            iconoArchivo.innerHTML = "cancel";
            iconoArchivo.style.display = "block";
            archivoInput.className = "file-path validate invalid";
            mensajeArchivo.className = "text-ok";
            mensajePeso.className = "text-ok";
            mensajeExtension.className = "text-error";
        }
    }else{
        res = res && false;
        iconoArchivo.className = "material-icons cancel";
        iconoArchivo.innerHTML = "cancel";
        iconoArchivo.style.display = "block";
        archivoInput.className = "file-path validate invalid";
        mensajeArchivo.className = "text-error";
        mensajeExtension.className = "text-ok";
        mensajePeso.className = "text-ok";
    }
    return res;
}

function obtenerExtension(nombreArchivo){
    let pos = nombreArchivo.indexOf('.') + 1;
    var extension = nombreArchivo.substring(pos);
    return extension;
}

function cambio(){
    let select = $('#option');
    let value = select.val();
    let url = "http://localhost:8000/";
    url += value;
    form.attr('action',url);
}

function correccionSelect(){
    let selectInput = $('.select-dropdown')[0];
    let iconoSelect = $('#verificar-categoria')[0];
    let mensajeSelect = $('#mensaje-categoria')[0];
    if(errorForm){
        iconoSelect.className = "material-icons check";
        iconoSelect.innerHTML = "cancel";
        iconoSelect.style.display = "none";
        selectInput.className = "select-dropdown valid";
        mensajeSelect.className = "text-ok";
    }
}

function correccionArchivo(){
    let archivoInput = $('#file-path')[0];
    let iconoArchivo = $('#verificar-archivo')[0];
    let mensajeArchivo = $('#mensaje-archivo')[0];
    let mensajePeso = $('#mensaje-peso')[0];
    let mensajeExtension = $('#mensaje-extension')[0];
    if(errorForm){
        iconoArchivo.className = "material-icons check";
        iconoArchivo.innerHTML = "cancel";
        iconoArchivo.style.display = "none";
        archivoInput.className = "file-path validate valid";
        mensajeArchivo.className = "text-ok";
        mensajePeso.className = "text-ok";
        mensajeExtension.className = "text-ok";
    }
}
