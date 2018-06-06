var modelAreas;
var formAreas;
var submit;
var subarea;
var checkBox;
var checked;
var modal_titulo;
var modal_mensaje;
var errorForm;
//var elem;
//var instance;

$(document).ready(function(){
    formAreas = $("#form-areas");
    submit = $('#submit-area');
    subarea = $('#subarea');
    checkBox = $('.filled-in');
    modal_titulo = $('#titulo')[0];
    modal_mensaje = $('#mensaje')[0];
    checked = false;
    errorForm = false;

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
            data: {}
        },
    });

    let elem = document.querySelector('.chips');
    let instance = M.Chips.getInstance(elem);

    instance.$input[0].onchange = correccionSubArea;
    instance.$input[0].onkeydown = function(){
        let val = instance.$input.val();
        search(val);
    };

    console.log(instance);

    submit.click(function(){
        if(validarFormulario()){
            let elem = document.querySelector('.chips');
            let instance = M.Chips.getInstance(elem);
            console.log('submit form');
            console.log(instance)
            var dataChip = instance.chipsData[0];
            if(dataChip != undefined){
                var key = dataChip.tag;
                var area_id = modelAreas[key].id;
                console.log('area_id');
                console.log(area_id);
                fieldArea = $('#id_area');
                fieldArea.val(area_id);
            }
            submitForm();
        }else{
            errorForm = true;
        }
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
        if(xmlHttpReq.readyState == 4 && xmlHttpReq.status == 200){
            if(respuesta.target.response != undefined && respuesta.target.response != "" ){
                let mensaje = JSON.parse(respuesta.target.response);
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

function search(termino){
    let url = "http://localhost:8000/areas/search/";
    let xhttp = new XMLHttpRequest();
    url += termino;
    console.log(url);
    xhttp.onreadystatechange = function(data) {
        if(xhttp.readyState == 4 && xhttp.status == 200){
            response = data.target.response;
            if(response != undefined && response !=""){ 
                response = JSON.parse(response);
                dataArray = response.data;
                procesarAreas(dataArray);
            }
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

function validarFormulario(){
    let elem = document.querySelector('.chips');
    let instance = M.Chips.getInstance(elem);
    let res = true;
    let areaName = $('#arName');
    let areaNameVal = areaName.val();
    let descripcion = $('#textarea1');
    let descripcionVal = descripcion.val();
    let iconoNombre = $('#verificar-nombre')[0];
    let mensajeNombre = $('#mensaje-nombre')[0];
    let iconoDescripcion = $('#verificar-descripcion')[0];
    let mensajeDescripcion = $('#mensaje-descripcion')[0];
    let iconoSubArea = $('#verificar-subarea')[0];
    let mensajeSubArea = $('#mensaje-subarea')[0];
    let areaPadre = instance.chipsData[0];
    let validarCamposTexto = new RegExp('[a-zA-ZñíÁÍÚs]+');

    let validacion = validarCamposTexto.test(areaNameVal);
    if(validacion){
        res = res && true;
        iconoNombre.className = "material-icons prefix check";
        iconoNombre.innerHTML = "check";
        iconoNombre.style.display = "block";
        areaName[0].className = "validate valid";
        mensajeNombre.className = "text-ok";
    }else{
        res = res && false;
        iconoNombre.className = "material-icons sufix cancel";
        iconoNombre.innerHTML = "cancel";
        iconoNombre.style.display = "block";
        areaName[0].className = "validate invalid";
        mensajeNombre.className = "text-error";
    }

    validacion = validarCamposTexto.test(descripcionVal);
    if(validacion){
        res = res && true;
        iconoDescripcion.className = "material-icons prefix check";
        iconoDescripcion.innerHTML = "check";
        iconoDescripcion.style.display = "block";
        descripcion[0].className = "materialize-textarea validate valid";
        mensajeDescripcion.className = "text-ok";
    }else{
        res = res && false;
        iconoDescripcion.className = "material-icons sufix cancel";
        iconoDescripcion.innerHTML = "cancel";
        iconoDescripcion.style.display = "block";
        descripcion[0].className = "materialize-textarea validate invalid";
        mensajeDescripcion.className = "text-error";
    }

    if(checked){
        if(areaPadre == undefined){
            res = res && false;
            iconoSubArea.className = "material-icons prefix cancel";
            iconoSubArea.innerHTML = "cancel";
            iconoSubArea.style.display = "block";
            mensajeSubArea.className = "text-error";
        }else{
            res = res && true;
            iconoSubArea.className = "material-icons prefix check";
            iconoSubArea.innerHTML = "check";
            iconoSubArea.style.display = "block";
            mensajeSubArea.className = "text-ok";
        }
    }else{
        res = res && true;
        iconoSubArea.style.display = "none";
        mensajeSubArea.className = "text-ok";
    }

    return res;
}

function correccionNombre(){
    let areaName = $('#arName');
    let iconoNombre = $('#verificar-nombre')[0];
    let mensajeNombre = $('#mensaje-nombre')[0];
    if(errorForm){
        iconoNombre.className = "material-icons prefix check";
        iconoNombre.innerHTML = "cancel";
        iconoNombre.style.display = "none";
        areaName[0].className = "validate valid";
        mensajeNombre.className = "text-ok";
    }
}

function correccionDescripcion(){
    let descripcion = $('#textarea1');
    let iconoDescripcion = $('#verificar-descripcion')[0];
    let mensajeDescripcion = $('#mensaje-descripcion')[0];
    if(errorForm){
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
    if(errorForm){
        iconoSubArea.className = "material-icons prefix check";
        iconoSubArea.innerHTML = "cancel";
        iconoSubArea.style.display = "none";
        mensajeSubArea.className = "text-ok";
    }
}
