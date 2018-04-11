$(document).ready(function(){
    form_profesional = $("#form-prof");
    submit = $('#submit-profesional');

    form_profesional.keypress(function(e) {
        if (e.which == 13) {
            return false;
        }
    });

    submit.click(function(){
	form_profesional.submit();
    });
});
