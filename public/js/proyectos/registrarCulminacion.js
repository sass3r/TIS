var modal;
var modal_titulo;
var modal_mensaje;
$(document).ready(function(){
    let path = location.pathname
    let division = path.split('/');
    let proyId = division[2];
    $('#culminacionForm').submit(function(event){
        event.preventDefault(); 
    });

    modal = $('#modal');
    modal_titulo = $('#titulo')[0];
    modal_mensaje = $('#mensaje')[0];

    $( "#datepicker" ).datepicker();

    $('#enviar-culminacion').bind('click', function(){
        formProyecto = $('#culminacionForm');
        txtVal = $('#datepicker').val();
        let today = moment().format('MM/DD/YYYY');
        console.log(txtVal);
        console.log(today); 
        proyecto = $('#idProy');
        if(txtVal != ""){
            if(validate_fechaMayorQue(today,txtVal)){
                mensaje('Error','Fecha invalida. La fecha no debe sobrepasar la fecha actual');
            }else{	
                submitForm();// una vz validado recien se entra a esta funcion
            }
        }
    });
    $('#proyId').val(proyId);

});

function validate_fechaMayorQue(fechaInicial,fechaFinal)

{

    valuesStart=fechaInicial.split("/");

    valuesEnd=fechaFinal.split("/");



    // Verificamos que la fecha no sea posterior a la actual

    var dateStart=new Date(valuesStart[2],(valuesStart[1]-1),valuesStart[0]);

    var dateEnd=new Date(valuesEnd[2],(valuesEnd[1]-1),valuesEnd[0]);

    if(dateStart>=dateEnd)

    {

        return 0;

    }

    return 1;

}

function isDate(txtDate){
    var currVal = txtDate;
    if(currVal == '')
        return false;

    var rxDatePattern = /^(\d{1,2})(\/|-)(\d{1,2})(\/|-)(\d{4})$/; //Declare Regex
    var dtArray = currVal.match(rxDatePattern); // is format OK?

    if (dtArray == null)
        return false;

    //Checks for mm/dd/yyyy format.
    dtDay = dtArray[1];
    dtMonth= dtArray[3];
    dtYear = dtArray[5];

    if (dtMonth < 1 || dtMonth > 12)
        return false;
    else if (dtDay < 1 || dtDay> 31)
        return false;
    else if ((dtMonth==4 || dtMonth==6 || dtMonth==9 || dtMonth==11) && dtDay ==31)
        return false;
    else if (dtMonth == 2)
    {
        var isleap = (dtYear % 4 == 0 && (dtYear % 100 != 0 || dtYear % 400 == 0));
        if (dtDay> 29 || (dtDay ==29 && !isleap))
            return false;
    }
    return true;
}


function submitForm(){
    var xmlHttpReq = new XMLHttpRequest();
    var formData = new FormData(document.forms.namedItem("formCulminacion"));
    let aceptarHref = $('#aceptarHref');
    var action = "http://localhost:8000/proyecto/terminado";
    xmlHttpReq.open("POST",action,true);
    xmlHttpReq.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xmlHttpReq.onreadystatechange = function(respuesta) {
        if(xmlHttpReq.readyState == 4 && xmlHttpReq.status == 200){
            if(respuesta.target.response != undefined && respuesta.target.response != "" ){
                let mensaje = JSON.parse(respuesta.target.response);
                console.log('exito');
                console.log(modal);
                modal.modal();
                modal.modal('open');
                console.log(mensaje);
                modal_titulo.innerHTML = mensaje.titulo;
                modal_mensaje.innerHTML = mensaje.mensaje;
                if(mensaje.codMensaje == 1){
                    aceptarHref.attr('href','/inicio');
                    setTimeout(function(){
                        location.pathname = "/inicio"
                    },5000);
                }
            }
        }
    }
    xmlHttpReq.send(formData);
}

function mensaje(titulo,contenido){
    let modal = $('#modal');
    let modal_titulo = $('#titulo')[0];
    let modal_mensaje = $('#mensaje')[0];
    modal.modal();
    modal.modal('open');
    modal_titulo.innerHTML = titulo;
    modal_mensaje.innerHTML = contenido;
}

