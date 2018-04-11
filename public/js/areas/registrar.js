$(document).ready(function(){
    form_areas = $("#form-areas");
    submit = $('#submit-areas');

    form_areas.keypress(function(e) {
        if (e.which == 13) {
            return false;
        }
    });

    submit.click(function(){
	form_areas.submit();
    });
});
