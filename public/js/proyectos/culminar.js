var txtVal;
var proyect;
var formProyecto;
var modal;
var modal_titulo;
var modal_mensaje;
$(function() {
  modal = $('#modal');
  modal_titulo = $('#titulo')[0];
  modal_mensaje = $('#mensaje')[0];
  $( "#datepicker" ).datepicker();
  console.log(modal);
    $('#enviar-culminacion').bind('click', function(){
        formProyecto = $('#culminacionP');
        txtVal =  $('#datepicker').val();
        proyecto = $('#idProy');
        
        if(isDate(txtVal)){
            submitForm();// una vz validado recien se entra a esta funcion
        }
       else
           alert('Fecha invalida. La fecha no debe sobrepasar la fecha actual');
    });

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
});


// $(document).ready(function(){
//     proyecto = $('#idProy');
//     buscar =$('#botonBuscar');
//     buscar.click(function(){
//       let proyectoVal = proyecto.val();
//       let valida = validarProyecto(proyectoVal);
//       if(valida){
//         alert("esta funcionando");
//       }
//       else{
//         aler("ingrese un proyecto valido");
//       }
//     });
// });
// function validarProyecto(proyectoVal){
//     let valida = false;
//     let expresion = new RegExp('[a-zA-Z]*');
//     let resultado = expresion.test(proyectoVal);
//     if(resultado){
//       valida = true;
//     }
//     return valida;
// }

function submitForm(){
    let proyectoVal = proyecto.val();
    // alert(proyectoVal);
    // alert(txtVal);

    //let action = $('.form-usr').attr('action');
    var xmlHttpReq = new XMLHttpRequest();
    var formData = new FormData(document.forms.namedItem("culminacionP"));
    var action = "http://localhost:8000/proyecto/terminado";
    xmlHttpReq.open("POST",action,true);
    xmlHttpReq.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xmlHttpReq.onreadystatechange = function(respuesta) {
        if(xmlHttpReq.readyState == 4 && xmlHttpReq.status == 200){
            if(respuesta.target.response != undefined && respuesta.target.response != "" ){
                let mensaje = JSON.parse(respuesta.target.response);
                // $.unblockUI();
                console.log('exito');
                console.log(modal);
                modal.modal();
                modal.modal('open');
                alert(mensaje);
                console.log(mensaje);
                modal_titulo.innerHTML = mensaje.titulo;
                modal_mensaje.innerHTML = mensaje.mensaje;
            }
        }
    }
    // $.blockUI({
    //     message: $('#block-div'),
    //     css: {
    //         border: 'none',
    //         backgroundColor: 'transparent',
    //         color: '#fff'
    //     }
    // });
    xmlHttpReq.send(formData);
}
