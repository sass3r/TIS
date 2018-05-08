var form;
var submit_button;
var modal;
var modal_titulo;
var modal_mensaje;

$(document).ready(function(){
    form = $('.form-excel');
    submit_button = $('#submit');
    modal = $('#modal');
    modal_titulo = $('#titulo')[0];
    modal_mensaje = $('#mensaje')[0];

    $('select').formSelect();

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
                        var buffer = "No se pudo migrar los siguientes registros repetidos: <br/>";
                        repetidos.forEach(function(repetido){
                            buffer += repetido.repetido + "<br/>";
                        });
                        modal_mensaje.innerHTML = buffer;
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
    }
    });


});

function validarFormulario(){
    var res = true;
    var select = $('#option');
    var fichero = $('#excelFile')[0].files[0];
    var mensaje = {};
    modal.modal();

    if(select.val() == null){
        res = res && false;
        mensaje['mensaje']="Por favor, seleccione una categoría de migración";
		    modal.modal('open');
        modal_titulo.innerHTML = "Error";
        modal_mensaje.innerHTML = mensaje['mensaje'];
    }else{
        if(fichero == undefined){
            res = res && false;
            mensaje['mensaje']="Por favor, seleccione un archivo para la migración";
            modal.modal('open');
            modal_titulo.innerHTML = "Error";
            modal_mensaje.innerHTML = mensaje['mensaje'];
        }else{
            res = res && true;
            let nombreArchivo = fichero.name;
            let extension = obtenerExtension(nombreArchivo);
            if(extension == "xlsx"){
                res = res && true;
                if(fichero.size > 3145728){
                    res = res && false;
                    mensaje['mensaje'] = "El archivo enviado no debe exceder los 3 MB <br/> Por favor, inténtelo de nuevo";
                    modal.modal('open');
                    modal_titulo.innerHTML = "Error";
                    modal_mensaje.innerHTML = mensaje['mensaje'];
                }else{
                    res = res && true;
                }
            }else{
                res = res && false;
                mensaje['mensaje'] = "El archivo enviado no corresponde al formato Excel <br/> Por favor, inténtelo de nuevo";
                modal.modal('open');
                modal_titulo.innerHTML = "Error";
                modal_mensaje.innerHTML = mensaje['mensaje'];
            }

        }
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
