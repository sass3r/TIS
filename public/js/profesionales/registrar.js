
var form_profesional;
var submit;
var checkBox;
var checked;
var modal_titulo;
var modal_mensaje;
var errorForm;

$(document).ready(function(){
    form_profesional = $("#form-prof");
    submit = $('#submit-profesional');
    errorForm = false;
    submit.click(function(){
	   //form_profesional.submit();
       if(validateProf()){
            console.log('submit form');
            submitForm();
        }else{
            errorForm = true;
            console.log(errorForm);
        }
    });
});

function submitForm(){
    var modal = $('#modal');
    var xmlHttpReq = new XMLHttpRequest();
    var formData = new FormData(document.forms.namedItem("form-prof"));
    var action = "http://localhost:8000/profesionales/registrar";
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

function validateProf(){
    let res = true;
    let profName = $('#firstName').val();
    let profNameVal = profname.val();
    alert(profNameVal);
    /*
    let patLastname = $('#patLastname').val();
    let profMatLastname = $("#matLastname").val();
    let ci = $("#ci").val();
    var profPhone = $("#phone").val();
    let photoFile = $("#photoFile").val();
    //let photoFilePath = $("#pFilePath").value();
    let profEmail = $("#email").val();
    let pUsrName = $("#usrName").val();
    let passwd = $("#password").val();
    let confPasswd = $("#confPasswd").val();
    let profile = $("#textarea1").val();
    //the var isTeacher is true if checkbox is picked
    let isTeacher = document.querySelector("#filled-in-box").checked;
    let codSis = $("#codSis").val();
    let isAssigned = document.querySelector("#esAsignado").checked;
    let expresionAlf = /^[a-zA-Z]*$/;
    let expresionAlfnum1 = /^[a-zA-Z]*$/;
    //mensajes
    let mensajeVacio = $('#msjVacio')[0];
    let mensajeInvalido = $('#msjInvalido')[0];

    validate professional's name*/

    if(profNameVal == ""){
        res = res && false;
        iconoNombre.className = "material-icons sufix cancel";
        iconoNombre.innerHTML = "cancel";
        iconoNombre.style.display = "block";
        profName[0].className = "validate invalid";
        mensajeVacio.className = "text-error";
        //alert("Nombre es un campo requerido");
    }
    else{
        console.log(res);
        let nameLength = profName.length;

        if (nameLength < 51) {
            if (!expresionAlf.test(profName)) {
                /*
                document.querySelector("label[for = 'firstName']").innerHTML += "<br>Solo se admiten caracteres alfab&eacute;ticos.");
                return false;
                */
                res = res && false;
                iconoNombre.className = "material-icons sufix cancel";
                iconoNombre.innerHTML = "cancel";
                iconoNombre.style.display = "block";
                profName[0].className = "materialize-textarea validate invalid";
                mensajeInvalido.className = "text-error";

            }
            res = res && true;
            console.log(res);
            iconoNombre.className = "material-icons prefix check";
            iconoNombre.innerHTML = "check";
            iconoNombre.style.display = "block";
            profName[0].className = "validate valid";
            mensajeInvalido.className = "text-ok";
            //document.querySelector("label[for = 'firstName']").innerHTML += "<br>Solo se admiten 50 caracteres.";
        }
        else{
            res = res && false;
            console.log(res);
            iconoNombre.className = "material-icons sufix cancel";
            iconoNombre.innerHTML = "cancel";
            iconoNombre.style.display = "block";
            profName[0].className = "materialize-textarea validate invalid";
            mensajeInvalido.className = "text-error";
        }
    }
    //
    // /*validate professional's paternal lastname*/
    // if(patLastname == ""){
    //     res = res && true;
    //     iconoNombre.className = "material-icons sufix cancel";
    //     iconoNombre.innerHTML = "cancel";
    //     iconoNombre.style.display = "block";
    //     patLastname[0].className = "validate invalid";
    //     mensajeVacio.className = "text-error";
    //     /*
    //     alert("Apellido paterno es un campo requerido");
    //     return false;
    //     */
    // }
    //
    // else{
    //
    //     let plnLength = patLastname.length;
    //     if (nameLength > 25) {
    //         res = res && true;
    //         iconoNombre.className = "material-icons sufix cancel";
    //         iconoNombre.innerHTML = "cancel";
    //         iconoNombre.style.display = "block";
    //         patLastname[0].className = "validate invalid";
    //         mensajeInvalido.className = "text-error";
    //         /*document.querySelector("label[for = 'patLastname']").innerHTML += "<br>Solo se admiten 25 caracteres.";
    //         return false;
    //         */
    //     }else {
    //         console.log(res);
    //         iconoNombre.className = "material-icons prefix check";
    //         iconoNombre.innerHTML = "check";
    //         iconoNombre.style.display = "block";
    //         patLastname[0].className = "validate valid";
    //         mensajeInvalido.className = "text-ok";
    //     }
    //
    //     if (!expresionAlf.test(patLastname)) {
    //         /*document.querySelector("label[for = 'patLastname']").innerHTML += "<br>Solo se admiten caracteres alfabeticos.");
    //         return false;
    //         */
    //     }
    // }
    //
    // /*validate professional's maternal lastname*/
    //
    // if(matLastname != ""){
    //     let mlnLength = matLastname.length;
    //     if (nameLength < 25){
    //         /*document.querySelector("label[for = 'matLastname']").innerHTML += "<br>Solo se admiten 25 caracteres.";
    //         return false;
    //         */
    //         res = res && true;
    //         console.log(res);
    //         iconoNombre.className = "material-icons prefix check";
    //         iconoNombre.innerHTML = "check";
    //         iconoNombre.style.display = "block";
    //         matLastname[0].className = "validate valid";
    //         mensajeInvalido.className = "text-ok";
    //
    //     }else{
    //         res = res && false;
    //         iconoNombre.className = "material-icons sufix cancel";
    //         iconoNombre.innerHTML = "cancel";
    //         iconoNombre.style.display = "block";
    //         patLastname[0].className = "validate invalid";
    //         mensajeInvalido.className = "text-error";
    //     }
    //
    //      /*if (!expresionAlf.test(matLastname)){
    //         /*document.querySelector("label[for = 'matLastname']").innerHTML += "<br>Solo se admiten caracteres alfabeticos.");
    //         return false;
    //         */
    //     }
    // }
    //
    // if(ci != ""){
    //     let ciLength = ci.length;
    //     while(ciLength > 7 && ciLength < 15){
    //
    //     }
    //     if (ciLength > 7) {
    //         /*
    //         document.querySelector("label[for = ci]").innerHTML += "<br>Se requiere 7 n&uacute;meros como m&iacute;nimo";
    //         return false;
    //         */
    //         if (ciLength < 15) {
    //         /*
    //         document.querySelector("label[for = 'ci']").innerHTML += "<br>S&oacutelo se admiten 15 n&uacute;meros como m&acute;ximo";
    //         return false;
    //         */
    //         res = res && false;
    //         console.log(res);
    //         iconoNombre.className = "material-icons prefix check";
    //         iconoNombre.innerHTML = "check";
    //         iconoNombre.style.display = "block";
    //         ci[0].className = "validate valid";
    //         mensajeInvalido.className = "text-ok";
    //
    //         }else{
    //             res = res && false;
    //             iconoNombre.className = "material-icons sufix cancel";
    //             iconoNombre.innerHTML = "cancel";
    //             iconoNombre.style.display = "block";
    //             ci[0].className = "validate invalid";
    //             mensajeInvalido.className = "text-error";
    //         }
    //     }
    //
    //     /*alert("CI es un campo requerido");
    //     return false;
    //     */
    // }
    // else{
    //         res = res && false;
    //         iconoNombre.className = "material-icons sufix cancel";
    //         iconoNombre.innerHTML = "cancel";
    //         iconoNombre.style.display = "block";
    //         ci[0].className = "validate invalid";
    //         mensajeInvalido.className = "text-error";
    // }

    /*if (profPhone !== "") {
        let phoneLength = profPhone.length;
        if (phoneLength > 7) {
            if (phoneLength < 8) {
                res = res && true;
                console.log(res);
                iconoNombre.className = "material-icons prefix check";
                iconoNombre.innerHTML = "check";
                iconoNombre.style.display = "block";
                profPhone[0].className = "validate valid";
                mensajeInvalido.className = "text-ok";
            }
            else{
                res = res && false;
                iconoNombre.className = "material-icons sufix cancel";
                iconoNombre.innerHTML = "cancel";
                iconoNombre.style.display = "block";
                profPhone[0].className = "validate invalid";
                mensajeInvalido.className = "text-error";
                /*
                document.querySelector("label[for = 'profPhone']").innerHTML += "<br>S&oacute;lo se admiten 8 n&uacute;meros como m&acute;ximo";
                return false;

            }

        }
        else {
            res = res && false;
            iconoNombre.className = "material-icons sufix cancel";
            iconoNombre.innerHTML = "cancel";
            iconoNombre.style.display = "block";
            profPhone[0].className = "validate invalid";
            mensajeInvalido.className = "text-error";
            /*
            document.querySelector("label[for = 'profPhone']").innerHTML += "<br>Se requiere 7 n&uacute;meros como m&iacute;nimo";
            return false;

        }
    }*/


    /*if (profEmail != "") {
        let expresionMail= /^\w+([./-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,4})+$/;
        if (expresionMail.test(profEmail)) {
            res = res && true;
                console.log(res);
                iconoNombre.className = "material-icons prefix check";
                iconoNombre.innerHTML = "check";
                iconoNombre.style.display = "block";
                profPhone[0].className = "validate valid";
                mensajeInvalido.className = "text-ok";
            /*
            document.querySelector("label[for = 'profPhone']").innerHTML += "<br>S&oacute;lo se admiten caracteres";
            return false;

        }else{
            res = res && false;
            iconoNombre.className = "material-icons sufix cancel";
            iconoNombre.innerHTML = "cancel";
            iconoNombre.style.display = "block";
            profEmail[0].className = "validate invalid";
            mensajeVacio.className = "text-error";
        }
        /*
        //alert("Correo electronico es un campo requerido");
        //return false;

    }else{
        res = res && false;
        iconoNombre.className = "material-icons sufix cancel";
        iconoNombre.innerHTML = "cancel";
        iconoNombre.style.display = "block";
        profEmail[0].className = "validate invalid";
        mensajeVacio.className = "text-error";
    }
    */

/*
    if (pUsrName != "") {
        if (pUsrName.length > 6) {
            /*
            document.querySelector("label[for = 'pUsrName']").innerHTML += "<br>Se requiere 6 caracteres como m&iacute;nimo";
            return false;
            //ERROR!
            if (!expresionAlf.test(pUsrName)) {
                document.querySelector("label[for = 'pUserName']").innerHTML += "<br>Solo se admiten caracteres alfabeticos.");
                return false;
            }

        }
    }

    if (isTeacher){
        codSis == ""
    }else{
        alert("Codigo SIS es un campo requerido");
        return false;

        if (codSis.length > 9) {

            document.querySelector("label[for = 'codSis]").innerHTML += "<br>Se requiere  caracteres como m&acute;ximo";
            return false;

        }
    }
    else{

    }
*/
/*
    function validatetitulo(){
        let t1 = document.getElementById('lic').checked;
        let t2 = document.getElementById('msc').checked;
        let t3 = document.getElementById('phd').checked;

        if (t1 == false && t2 == false && t3 == false) {
            alert("Seleccione un tipo de carga horaria");
            return false;
        }
    }

        //function validateCargaHoraria(){
        let ch1 = document.getElementById('tc').checked;
        let ch2 = document.getElementById('tp').checked;

        if (ch1 == false && ch2 == false) {
            alert("Seleccione un tipo de carga horaria");
            return false;
        }

        if (ch1 == true && ch2 == true) {
            alert("Seleccione solo un tipo de carga horaria");
            return false;
        }
        //}

        //function checkFile(){
        let input = document.getElementById('photoFile');
        let file = input.files[0];
        let fileSize= file.size;

        if (fileSize < 10) {
            alert("El tamaño del archivo debe ser menor a 10 Mb.");
            return false;
        }
          }
*/
        //function matchPasswds(){
        // if (passwd !== '' && confPasswd !== '') {
        //     if (passwd === confPasswd) {
        //         res = res && true;
        //         console.log(res);
        //         iconoNombre.className = "material-icons prefix check";
        //         iconoNombre.innerHTML = "check";
        //         iconoNombre.style.display = "block";
        //         passwd[0].className = "validate valid";
        //         mensajeInvalido.className = "text-ok";
        //         /*
        //         document.querySelector("label[for = 'passwd']").innerHTML += "<br>Las contraseñas no coinciden";
        //         return false;
        //         */
        //     }else{
        //         res = res && false;
        //         iconoNombre.className = "material-icons sufix cancel";
        //         iconoNombre.innerHTML = "cancel";
        //         iconoNombre.style.display = "block";
        //         passwd[0].className = "validate invalid";
        //         mensajeInvalido.className = "text-error";
        //     }
        //
        // } else {
        //     res = res && false;
        //     iconoNombre.className = "material-icons sufix cancel";
        //     iconoNombre.innerHTML = "cancel";
        //     iconoNombre.style.display = "block";
        //     passwd[0].className = "validate invalid";
        //     mensajeVacio.className = "text-error";
        //      /*alert('Introduzca la clave en los campos: contraseña y confirmaci&oacute;n de contraseña.');
        //     return false
        //     */
        //     iconoNombre.className = "material-icons sufix cancel";
        //     iconoNombre.innerHTML = "cancel";
        //     iconoNombre.style.display = "block";
        //     confPasswd[0].className = "validate invalid";
        //     mensajeVacio.className = "text-error";
        //
        // }
