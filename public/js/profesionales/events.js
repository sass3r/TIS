var profesionalAutocomplete;
var areaAutocomplete;
var formAsignar;
var submit;
var modelProfesionales;
var modelAreas;
var response;

$(document).ready(function(){
    profesionalAutocomplete = $('#autocomplete-profesional');
    areaAutocomplete = $('#autocomplete-area');
    formAsignar = $("#form-asignar");
    submit = $('#submit');

    formAsignar.keypress(function(e) {
        if (e.which == 13) {
            return false;
        }
    });

    submit.click(function(){
        profesionalId = modelProfesionales[profesionalAutocomplete.val()];
        areaId = modelAreas[areaAutocomplete.val()];
        fieldProfesional = $('#id_profesional');
        fieldArea = $('#id_area');
        fieldProfesional.val(profesionalId);
        fieldArea.val(areaId);
        formAsignar.submit();
    });
});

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
        response = JSON.parse(data.target.response);
        dataArray = response.data;
        console.log(dataArray);
        if(modelo == "areas")
            procesarAreas(dataArray);
        if(modelo == "profesionales")
            procesarProfesionales(dataArray);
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
        nombre = profesional.nombre;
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
