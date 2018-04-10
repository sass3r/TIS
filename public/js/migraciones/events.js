$(document).ready(function(){
    //alert("this works");
    var form = $('.form-excel');
    var submit_button = $('#submit-button');
    var dropdown_btn = $('.dropdown-button.btn');
    var import_area = $('.import-area');
    var import_profesional = $('.import-profesional');
    var import_proyecto = $('.import-proyecto');

    import_area.click(function(){
        dropdown_btn.html("Areas");
        form.attr('action','http://localhost:8000/import-area');
    });

    import_profesional.click(function(){ 
        dropdown_btn.html("Profesionales");
        form.attr('action','http://localhost:8000/import-profesional');
    });

    import_proyecto.click(function(){
        dropdown_btn.html("Proyectos");
        form.attr('action','http://localhost:8000/import-proyecto'); 
    });

    submit_button.click(function(){
        form.submit(); 
    });
});
