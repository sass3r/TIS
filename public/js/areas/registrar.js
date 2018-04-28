var modelAreas;
$(document).ready(function(){
    var formAreas = $("#form-areas");
    var submit = $('#submit-area');
    var subarea = $('#subarea');
    var checkBox = $('.filled-in');
    var checked = false;

    formAreas.keypress(function(e) {
        if (e.which == 13) {
            return false;
        }
    });

    checkBox.click(function(){
        if(checked){
            checked = false;
            checkBox[0].checked = false;
            subarea[0].style = "display:none;";
        }else{ 
            checked = true;
            checkBox[0].checked = true;
            subarea[0].style = "display:block;";
        }
    });

    $('.chips-autocomplete').chips({
      autocompleteOptions: {
        data: {
          'Apple': null,
          'Microsoft': null,
          'Google': null
        }
      },
    });

    var elem = document.querySelector('.chips');
	var instance = M.Chips.getInstance(elem);
    instance.$input[0].onkeydown = function(){
        let val = instance.$input.val();
        search(val);
    };
	console.log(instance);

    submit.click(function(){
        var elem = document.querySelector('.chips');
	    var instance = M.Chips.getInstance(elem);
        console.log('submit form');
		console.log(instance)
        var dataChip = instance.chipsData[0];
        var key = dataChip.tag;
        var subarea_id = modelAreas[key].id;
        console.log(subarea_id);
        fieldSubarea = $('#subarea_id')[0];
        fieldSubarea.value = subarea_id;
        //formAreas.submit();
        submitForm();
    });

});

function submitForm(){
	    var modal = $('#modal');
        var xmlHttpReq = new XMLHttpRequest();
        var formData = new FormData(document.forms.namedItem("form-areas"));
        var action = "http://localhost:8000/areas/registrar";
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

function search(termino){
    let url = "http://localhost:8000/areas/search/";
    let xhttp = new XMLHttpRequest();
    url += termino;
    console.log(url);
    xhttp.onreadystatechange = function(data) {
        response = data.target.response;
		if(response !=""){ 
			response = JSON.parse(data.target.response);
			dataArray = response.data;
			procesarAreas(dataArray);
		}
    };
    xhttp.open("GET",url,true);
    xhttp.send();
    setTimeoutAreas();
}

function procesarAreas(areas){
    modelAreas = {};
    areas.forEach(function(area){
		model = {};
        nombre = area.nombre;
        id = area.id;
		model['id'] = id;
		model['text'] = nombre;
		modelAreas[nombre] = model;
    });
    console.log("procesarAreas");
    console.log(modelAreas);
}

function setTimeoutAreas(){
    setTimeout(function(){
        console.log("Timeout");
        console.log(modelAreas);
        $('.chips-autocomplete').chips({
          autocompleteOptions: {
            data: modelAreas,
          }
        });
    },50);
}
