var profesionalAutocomplete;
var areaAutocomplete;
var formAsignar;
var submit;
var modelProfesionales = {};
var modelAreas = {};
var response;
var errorForm;

$(document).ready(function(){
    profesionalAutocomplete = $('#autocomplete-profesional');
    areaAutocomplete = $('#autocomplete-area');
    formAsignar = $("#form-asignar");
    submit = $('#submit');
    errorForm = false;

    formAsignar.keypress(function(e) {
        if (e.which == 13) {
            return false;
        }
    });

    submit.click(function(){
        if(validarFormulario()){
            errorForm = false;
            profesionalId = modelProfesionales[profesionalAutocomplete.val()];
            areaId = modelAreas[areaAutocomplete.val()];
            fieldProfesional = $('#id_profesional');
            fieldArea = $('#id_area');
            fieldProfesional.val(profesionalId);
            fieldArea.val(areaId);
            submitForm();
        }else{
            errorForm = true;
        }
    });
});

function submitForm(){
    let modal = $('#modal');
    let modal_titulo = $('#titulo')[0];
    let modal_mensaje = $('#mensaje')[0];
    let xmlHttpReq = new XMLHttpRequest();
    let formData = new FormData(document.forms.namedItem("form-asignacion"));
    let action = "http://localhost:8000/profesionales/asignar-area";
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

function queryProfesional(){
    termino = profesionalAutocomplete.val();
    search(termino,"profesionales");
}

function queryArea(){
    termino = areaAutocomplete.val();
    search(termino,"areas");
}

function search(termino,modelo){
    let url = "http://localhost:8000/";
    let xhttp = new XMLHttpRequest();
    if(modelo == "profesionales")
        url += "profesionales/search/";
    if(modelo == "areas")
        url += "areas/search/";
    url += termino;
    console.log(url);
    xhttp.onreadystatechange = function(data) {
        if(xhttp.readyState == 4 && xhttp.status == 200){
            if(data.target.response != undefined){
                response = JSON.parse(data.target.response);
                dataArray = response.data;
                console.log(dataArray);
                if(modelo == "areas")
                    procesarAreas(dataArray);
                if(modelo == "profesionales")
                    procesarProfesionales(dataArray);
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();

    if(modelo == "areas")
        setTimeoutAreas();
    if(modelo == "profesionales")
        setTimeoutProfesionales();
}

function setTimeoutAreas(){
    setTimeout(function(){
        console.log("Timeout");
        console.log(modelAreas);
        areaAutocomplete.autocomplete({
            data: modelAreas,
        });
    },50);
}

function setTimeoutProfesionales(){
    setTimeout(function(){
        profesionalAutocomplete.autocomplete({
            data: modelProfesionales,
        });
    },50);
}

function procesarAreas(areas){
    modelAreas = {};
    areas.forEach(function(area){
        nombre = noTilde(area.nombre);
        id = area.id;
        modelAreas[nombre] = id;
    });
    console.log("procesarAreas");
    console.log(modelAreas);
}

function procesarProfesionales(profesionales){
    modelProfesionales = {};
    profesionales.forEach(function(profesional){
        nombre = profesional.nombre + " " + profesional.apellido_paterno + " " + profesional.apellido_materno;
        id = profesional.id;
        modelProfesionales[nombre] = id;
    });
}

function noTilde(cadena) {
    if (cadena.normalize != undefined) {
        cadena = cadena.normalize ("NFKD");
    }
    return cadena.replace (/[\u0300-\u036F]/g, "");
}

function validarFormulario(){
    let res = true;
    let profesionalAutocomplete = $('#autocomplete-profesional');
    let areaAutocomplete = $('#autocomplete-area');
    let iconoProfesional = $('#verificar-profesional')[0];
    let iconoArea = $('#verificar-area')[0];
    let mensajeProfesional = $('#mensaje-profesional')[0];
    let mensajeArea = $('#mensaje-area')[0];
    let validarCamposTexto = new RegExp('[a-zA-ZñíÁÍÚs]+');
    let profesionalValue = profesionalAutocomplete.val();
    let areaValue = areaAutocomplete.val();
    let validacionProfesional = validarCamposTexto.test(profesionalValue);
    let validacionArea = validarCamposTexto.test(areaValue);
    if(validacionProfesional && verificarSeleccionValida("profesional",profesionalValue)){
        res = res && true;
        iconoProfesional.className = "material-icons check";
        iconoProfesional.innerHTML = "check";
        iconoProfesional.style.display = "block";
        profesionalAutocomplete[0].className = "validate valid";
        mensajeProfesional.className = "text-ok";
    }else{
        res = res && false;
        iconoProfesional.className = "material-icons cancel";
        iconoProfesional.innerHTML = "cancel";
        iconoProfesional.style.display = "block";
        profesionalAutocomplete[0].className = "validate invalid";
        mensajeProfesional.className = "text-error";
    }

    if(validacionArea && verificarSeleccionValida("area",areaValue)){
        res = res && true;
        iconoArea.className = "material-icons check";
        iconoArea.innerHTML = "check";
        iconoArea.style.display = "block";
        areaAutocomplete[0].className = "validate valid";
        mensajeArea.className = "text-ok";
    }else{
        res = res && false;
        iconoArea.className = "material-icons cancel";
        iconoArea.innerHTML = "cancel";
        iconoArea.style.display = "block";
        areaAutocomplete[0].className = "validate invalid";
        mensajeArea.className = "text-error";
    }
    return res;

}

function verificarSeleccionValida(modelo,clave){
    let res = false;
    if(modelo == "area"){
        let areaId = modelAreas[clave];
        if(areaId != undefined)
            res = true;
    }
    if(modelo == "profesional"){
        let profesionalId = modelProfesionales[clave];
        if(profesionalId != undefined)
            res = true;
    }
    return res;
}

function correccionProfesional(){
    let iconoProfesional = $('#verificar-profesional')[0];
    let profesionalAutocomplete = $('#autocomplete-profesional');
    let mensajeProfesional = $('#mensaje-profesional')[0];
    if(errorForm){
		iconoProfesional.className = "material-icons cancel";
        iconoProfesional.innerHTML = "cancel";
        iconoProfesional.style.display = "none";
        profesionalAutocomplete[0].className = "validate valid";
        mensajeProfesional.className = "text-ok";
    }
}

function correccionArea(){
    let iconoArea = $('#verificar-area')[0];
    let areaAutocomplete = $('#autocomplete-area');
    let mensajeArea = $('#mensaje-area')[0];
    if(errorForm){
		iconoArea.className = "material-icons cancel";
        iconoArea.innerHTML = "cancel";
        iconoArea.style.display = "none";
        areaAutocomplete[0].className = "validate valid";
        mensajeArea.className = "text-ok";
    }
}
