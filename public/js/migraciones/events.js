$(document).ready(function(){
    //alert("this works");
    var form = $('.form-excel');
    var submit_button = $('#submit-button');
    var dropdown_btn = $('.dropdown-button.btn');
    var import_area = $('.import-area');
    var import_profesional = $('.import-profesional');
    var proyecto_informatica = $('.proyecto-informatica');
    var proyecto_sistemas = $('.proyecto-sistemas');

    import_area.click(function(){
        dropdown_btn.html("Areas");
        form.attr('action','http://localhost:8000/import-area');
    });

    import_profesional.click(function(){ 
        dropdown_btn.html("Profesionales");
        form.attr('action','http://localhost:8000/import-profesional');
    });

    proyecto_informatica.click(function(){
        dropdown_btn.html("Proyectos Informatica");
        form.attr('action','http://localhost:8000/proyecto-informatica'); 
    });

    proyecto_sistemas.click(function(){
        dropdown_btn.html("Proyectos Sistemas");
        form.attr('action','http://localhost:8000/proyecto-sistemas'); 
    });

    submit_button.click(function(){
        form.submit(); 
    });
});
