var form = $('.form-excel');

$(document).ready(function(){
    var submit_button = $('#submit');
	var modal = $('#modal');
    var modal_titulo = $('#titulo')[0];
    var modal_mensaje = $('#mensaje')[0];

    $('select').material_select();

    submit_button.click(function(){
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
                        var buffer = "";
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
    });
});

function cambio(){
    let select = $('#option');
    let value = select.val();
    let url = "http://localhost:8000/";
    url += value;
    form.attr('action',url); 
}
