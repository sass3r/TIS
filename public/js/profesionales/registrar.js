var profName = document.getElementById("firstName");
    
var patLastname = document.querySelector("#patLastname").value;

var profMatLastname = document.querySelector("#matLastname").value;

var ci = document.querySelector("#ci").value;

var profPhone = document.querySelector("#phone").value;

var photoFile = document.querySelector("#photoFile").value;

//var photoFilePath = document.querySelector("#pFilePath").value;

var profEmail = document.querySelector("#email").value;

var pUsrName = document.querySelector("#usrName").value;

var passwd = document.querySelector("#password").value;

var confPasswd = document.querySelector("#confPasswd").value;

var profile = document.querySelector("#textarea1").value;

//the var isTeacher is true if checkbox is picked 

var isTeacher = document.querySelector("#filled-in-box").checked;

var codSis = document.querySelector("#codSis").value;

var isAssigned = document.querySelector("#esAsignado").checked;

var expresionAlf = /^[a-zA-Z]*$/;

var expresionAlfnum1 = /^[a-zA-Z]*$/;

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


function validateProf(){        
    /*validate professional's name*/
    if(profName == ""){
        alert("Nombre es un campo requerido");
        return false;
        
    } 
    else{
        var nameLength = profName.length;
        if (nameLength > 50) {
            document.querySelector("label[for = 'firstName']").innerHTML += "<br>Solo se admiten 50 caracteres.";
            return false;
        }

        if (!expresionAlf.test(profName)) {
            document.querySelector("label[for = 'firstName']").innerHTML += "<br>Solo se admiten caracteres alfab&eacute;ticos.");
            return false;
        }
    }

    /*validate professional's maternal lastname*/
    if(patLastname == ""){
        alert("Apellido paterno es un campo requerido");
        return false;
    }
    else{
        var plnLength = patLastname.length;
        if (nameLength > 25) {
            document.querySelector("label[for = 'patLastname']").innerHTML += "<br>Solo se admiten 25 caracteres.";
            return false;
        }

        if (!expresionAlf.test(patLastname)) {
            document.querySelector("label[for = 'patLastname']").innerHTML += "<br>Solo se admiten caracteres alfabeticos.");
            return false;
        }
    }

    /*validate professional's paternal lastname*/
    if(matLastname != ""){
        var mlnLength = matLastname.length;
        if (nameLength > 25) {
            document.querySelector("label[for = 'matLastname']").innerHTML += "<br>Solo se admiten 25 caracteres.";
            return false;
        }

        if (!expresionAlf.test(matLastname)) {
            document.querySelector("label[for = 'matLastname']").innerHTML += "<br>Solo se admiten caracteres alfabeticos.");
            return false;
        }
    }

    if(ci == ""){
        alert("CI es un campo requerido");
        return false;
    }else{
        var ciLength = ci.length;
        if (ciLength < 7) 
        {
            document.querySelector("label[for = ci]").innerHTML += "<br>Se requiere 7 n&uacute;meros como m&iacute;nimo";
            return false;
        }
        else if (ciLength > 15) 
        {
            document.querySelector("label[for = 'ci']").innerHTML += "<br>S&oacutelo se admiten 15 n&uacute;meros como m&acute;ximo";   
            return false; 
        }
    }

    if (profPhone != "") 
    {
        var phoneLength= profPhone.length;
        if (phoneLength < 7) 
        {
            document.querySelector("label[for = 'profPhone']").innerHTML += "<br>Se requiere 7 n&uacute;meros como m&iacute;nimo";
            return false;
        }
        else if (phoneLength > 8) 
        {
            document.querySelector("label[for = 'profPhone']").innerHTML += "<br>S&oacute;lo se admiten 8 n&uacute;meros como m&acute;ximo";    
            return false; 
        }
        
    }

    validatetitulo();

    if (profEmail == "") {

        alert("Correo electronico es un campo requerido");
        return false;

    }else{
        var expresionMail= /^\w+([./-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,4})+$/;
        if (!expresionMail.test(profEmail)) {
            //document.querySelector("label[for = 'profPhone']").innerHTML += "<br>S&oacute;lo se admiten caracteres";
            return false;
        }
    }

    if (pUsrName != "") {
        if (pUsrName.length < 6) {
            document.querySelector("label[for = 'pUsrName']").innerHTML += "<br>Se requiere 6 caracteres como m&iacute;nimo";
            return false;
        }
        
        if (!expresionAlf.test(pUsrName)) {
            document.querySelector("label[for = 'pUserName']").innerHTML += "<br>Solo se admiten caracteres alfabeticos.");
            return false;
        }
    }

    if (passwd == "") {
        
        alert("contraseña es un campo requerido");
        return false;
        
    }else{
        if (passwd.length < 6) {
            document.querySelector("label[for = 'passwd']").innerHTML += "<br>Se requiere 6 caracteres como m&iacute;nimo";
            return false;
        }
    }


    if (confPasswd == ""){
        alert("contraseña es un campo requerido");
        return false;
    }
    else{
        if (confPasswd.length < 6) {
        document.querySelector("label[for = 'confPasswd']").innerHTML += "<br>Se requiere 6 caracteres como m&iacute;nimo";
        return false;
    }

    if(isTeacher){
        
        var arrayCh = getCargaHoraria();
        
        if (codSis = "" || validateCargaHoraria() == false ) {
            document.querySelector("label[for = 'filled-in-box']").innerHTML += "<br>Por favor llene los campos: codigo SIS y carga horaria";
            return false;
        }
    }

    if (isTeacher && codSis == ""){
        alert("Codigo SIS es un campo requerido");
        return false;
    }
    
    else{

        if (codSis.length > 9) {
            document.querySelector("label[for = 'codSis]").innerHTML += "<br>Se requiere  caracteres como m&acute;ximo";
            return false;
        }
    }

    return true;

}

function validatetitulo(){                
    var t1 = document.getElementById('lic').checked;
    var t2 = document.getElementById('msc').checked;
    var t3 = document.getElementById('phd').checked;
               
    if (t1 == false && t2 == false && t3 == false) {
        alert("Seleccione un tipo de carga horaria");
        return false;
    }
}

function validateCargaHoraria(){   
    var ch1 = document.getElementById('tc').checked;
    var ch2 = document.getElementById('tp').checked;
    
    if (ch1 == false && ch2 == false) {
        alert("Seleccione un tipo de carga horaria");
        return false;
    }

    if (ch1 == true && ch2 == true) {
        alert("Seleccione solo un tipo de carga horaria");
        return false;
    }
}

function checkFile(){
    var input = document.getElementById('photoFile');
    var file = input.files[0];
    var fileSize= file.size;

    if (fileSize < 10) {
        alert("El tamaño del archivo debe ser menor a 10 Mb.");
        return false;
    }
}

function matchPasswds(){
    if (passwd == '' || confPasswd == '') {
        alert('Introduzca la clave en los campos: contraseña y confirmaci&oacute;n de contraseña.');
        return false
    }

    if (passwd !== confPasswd) {
        document.querySelector("label[for = 'passwd']").innerHTML += "<br>Las contraseñas no coinciden";
        return false;   
    }
}
