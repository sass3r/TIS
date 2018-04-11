$(document).ready(function(){
    window.profesional = $('#autocomplete-profesional');
    window.area = $('#autocomplete-area');
    form_asignar = $("#form-asignar");
    submit = $('#submit');

    form_asignar.keypress(function(e) {
        if (e.which == 13) {
            return false;
        }
    });

    submit.click(function(){
	profesional_id = window.model_profesional[window.profesional.val()];
	area_id = window.model_area[window.area.val()];
	field_profesional = $('#id_profesional');
	field_area = $('#id_area');
	field_profesional.val(profesional_id);
	field_area.val(area_id);
	form_asignar.submit();
    });
});

function queryProfesional(){
    termino = window.profesional.val();
    search_profesional(termino);
}

function queryArea(){
    termino = window.area.val();
    search_area(termino);
}

function search_profesional(termino){
   window.model_profesional = {};
   var xhttp = new XMLHttpRequest();
   var url = "http://localhost:8000/profesionales/search/" + termino;
   xhttp.onreadystatechange = function(data) {
       result = data.target.response;
       window.result = result;
       window.result = JSON.parse(window.result);
       data_array = window.result.data;
       data_array.forEach(function(profesional){
           nombre = profesional.nombre + " " + profesional.apellido_paterno;
           id = profesional.id
           window.model_profesional[nombre] = id;
       
       });

    };
    xhttp.open("GET",url,true);
    xhttp.send();
    setTimeout(function(){
       window.profesional.autocomplete({
          data: window.model_profesional,
        });
    },50);
}


function search_area(termino){
   window.model_area = {};
   var xhttp = new XMLHttpRequest();
   var url = "http://localhost:8000/areas/search/" + termino;
   xhttp.onreadystatechange = function(data) {
       console.log("ajax cambio de estado");
       console.log(data.target.response);
       result = data.target.response;
       window.result = result;
       window.result = JSON.parse(window.result);
       data_array = window.result.data;
       data_array.forEach(function(area){
           nombre = area.nombre;
           id = area.id
           window.model_area[nombre] = id;
           console.log(nombre);
           console.log(id);
       
       });

    };
    xhttp.open("GET",url,true);
    xhttp.send();
    setTimeout(function(){
       window.area.autocomplete({
          data: window.model_area,
        });
    },50);
}
