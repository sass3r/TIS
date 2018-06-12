var modelProfesional = [];
var tribunalMax=0;
var idTribunales=[];
var idProyectoFinal;
$(document).ready(function(){
    let botonBuscar = $('#botonBuscar');
    let entradaTexto = $('#idProf');
    let asignaBotones = $('.asigna.btn');
    botonBuscar.click(function(){
        //buscar(entradaTexto.val());
        verificarProfesionalRenunciante(entradaTexto.val());
    });
    for(let i=0;i<asignaBotones.length;i++){
        let boton = asignaBotones[i];
        let $boton = $(boton);
        let profId = $boton.attr('profId');
        let proyId = $boton.attr('proyId');
        let profNombre = $boton.attr('profNombre');
        $boton.click(function(){
            console.log("registrar tribunal "+profNombre);
            registrarTribunal(profId,proyId,profNombre);
        });
    }
	verificarEstudianteTutor();
    verificarTribunal();
});

function registrarTribunal(profId,proyId,profNombre){
    let inputProy = $('#proyecto');
    inputProy.val(proyId);
    idProyectoFinal=proyId;
    console.log(profId);
    if(tribunalMax<4){
      if (!idTribunales.includes(profId)) {
        idTribunales.push(profId);
        console.log(idTribunales);
        aderirTrubunal(profNombre,profId);
        tribunalMax = tribunalMax+1;
      }
      else {
        mensaje("Error","Profesional ya Asignado");
      }
    }
    else {
      mensaje("Error","Tribunales maximos");
    }
    //submitForm();
}

function verificarEstudianteTutor(){
	let estudiante = $('#estudiante')[0];
	let tutor = $('#tutor')[0];
	let estudianteInner = estudiante.innerHTML;
	let tutorInner = tutor.innerHTML;
	let verificacionEstudiante = (estudianteInner == "undefined");
	let verificacionTutor = (tutorInner == "undefined undefined undefined");
	if(verificacionEstudiante || verificacionTutor){
		if(verificacionEstudiante && verificacionTutor){
			mensaje("Advertencia","El proyecto a asignar no cuenta con un estudiante y tutor");
		}else{
			if(verificacionEstudiante){
				mensaje("Advertencia","El proyecto a asignar no cuenta con un estudiante");
			}
			if(verificacionTutor){
				mensaje("Advertencia","El proyecto a asignar no cuenta con un tutor");
			}
		}
	}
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

function aderirTrubunal(profNombre,profId){
    console.log("aderir profesional");
    let profTag = document.createElement("p");
    let profClass = document.createAttribute("class");
    let iconoEliminar = document.createElement("i");
    let iconoClass = document.createAttribute("class");
    let iconoIdAttr = document.createAttribute("id");
    let div = document.createElement("div");
    let divClass = document.createAttribute("class");
    let divId = document.createAttribute("id");
    let cont = document.getElementsByClassName(".tribunales")[0];
    let iconoId = "eliminar"+profId;
    iconoClass.value = "col s2 material-icons minus-circle";
    iconoIdAttr.value = iconoId;
    iconoEliminar.innerHTML = "do_not_disturb_on";
    divClass.value = "row";
    divId.value = profId;
    div.setAttributeNode(divClass);
    div.setAttributeNode(divId);
    iconoEliminar.setAttributeNode(iconoClass);
    iconoEliminar.setAttributeNode(iconoIdAttr);
    console.log(profId);
    profClass.value="col s10";
    profTag.setAttributeNode(profClass);
    profTag.innerText=profNombre;
    div.appendChild(profTag);
    div.appendChild(iconoEliminar);
    cont.appendChild(div);
	$(iconoEliminar).click(function(){
		console.log("eliminar prof id " + profId);
		eliminarProf(profId,iconoId);
	});
}
function eliminarProf(id,iconoId){
    $('#'+id).remove();
    //$('#'+iconoId).remove();
    idTribunales.splice(idTribunales.indexOf(id),1);
    tribunalMax = tribunalMax - 1;
    console.log(idTribunales);

}
function verificarTribunal(){
    let tribunales = $(".tribunalMember");
    tribunalMax = tribunales.length;
    for(let i = 0;i < tribunalMax;i++){
        let elementoTribunal = tribunales[i];
        let idTribunal = $(elementoTribunal).attr('idprof');
        let nombreTribunal = elementoTribunal.innerHTML;
        console.log(idTribunal);
        console.log(nombreTribunal);
        idTribunales.push(idTribunal);
    }
    console.log(tribunalMax);
    console.log(idTribunales);
    if(tribunales.length == 4){
		$("#botonEnviar").prop("disabled",true);
		console.log("boton deshabilitado");
    }
}
function subirFormulario(){
    if (idTribunales.length < 3) {
      mensaje("Error","minimo 3 tribunales");
    }
    else {
      let inputProf = $('#tribunalform');
      inputProf.val(idTribunales.toString());
      submitForm();
    }
    //pasar el formulario
}

function submitForm(){
    let modal = $('#modal');
    let modal_titulo = $('#titulo')[0];
    let modal_mensaje = $('#mensaje')[0];
    let formData = new FormData(document.forms.namedItem("formAsignacion"));
    let url = "http://localhost:8000/asignarTribunal";
    let xhttp = new XMLHttpRequest();
    xhttp.open("POST",url,true);
    xhttp.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    xhttp.onreadystatechange = function(respuesta) {
        if (xhttp.readyState == 4) {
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
    xhttp.send(formData);
}

function verificarProfesionalRenunciante(cadena){
    let path = location.pathname
    let division = path.split('/');
    let proyId = division[2];
    let url = "http://localhost:8000/verificar/renuncia/" + cadena + "/" + proyId;
    console.log(url);
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(data) {
        if(data.target.response != undefined){
            let response = data.target.response;
            console.log(response);
            if(response != ""){
                let json = JSON.parse(response);
                console.log(json);
                if(json.renunciante){
				    mensaje("Advertencia","El profesional: " + cadena + " renuncio al proyecto no esta habilitado para la asignacion");
                }else{
                    buscar(cadena);
                }
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
}

function buscar(cadena){
    let url = "http://localhost:8000/profesionales/search/" + cadena;
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(data) {
        if(data.target.response != undefined){
            let response = data.target.response;
            console.log(response);
            if(response != ""){
                let json = JSON.parse(response);
                modelProfesional = json;
                console.log(json);
            }
        }
    };
    xhttp.open("GET",url,true);
    xhttp.send();
    setTimeout(function(){
        mostrarResultados();
    },1000);
}

function mostrarResultados(){
    console.log("mostrando resultados");
    let tablaProfesionales = $('#tBody')[0];
    tablaProfesionales.innerHTML = "";
    let profesionales = modelProfesional.data;
    let path = location.pathname
    let division = path.split('/');
    let proyId = division[2];
    console.log(profesionales);
    for(let profesional of profesionales){
        let tr = document.createElement('tr');
        let tdId  = document.createElement('td');
        let tdNombre = document.createElement('td');
        let tdButton = document.createElement('td');
        let button = document.createElement('button');
        let attrClass = document.createAttribute('class');
        attrClass.value = "asigna btn"
        let attrProy = document.createAttribute('proyId');
        attrProy.value = proyId;
        let attrProf = document.createAttribute('profId');
        attrProf.value = profesional.id;
        let attrNomProf = document.createAttribute('profNombre');
        attrNomProf.value = profesional.nombre + " " + profesional.apellido_paterno + " " + profesional.apellido_materno;
        button.setAttributeNode(attrClass);
        button.setAttributeNode(attrProy);
        button.setAttributeNode(attrProf);
        button.setAttributeNode(attrNomProf);
        tdButton.appendChild(button);
        tdId.innerHTML = profesional.id;
        tdNombre.innerHTML = profesional.nombre + " " + profesional.apellido_paterno + " " + profesional.apellido_materno;
        button.innerHTML = "Asignar";
        let tutor = document.getElementById("tutor").innerText;
        if(tutor == tdNombre.innerText){
          mensaje("Advertencia","El profesional: "+tutor +" es tutor del proyecto | No está habilitado para la asignación")
        }
        else {
          tr.appendChild(tdId);
          tr.appendChild(tdNombre);
          tr.appendChild(tdButton);
        }
        tablaProfesionales.appendChild(tr);
    }

    let asignaBotones = $('.asigna.btn');
    for(let i=0;i<asignaBotones.length;i++){
        let boton = asignaBotones[i];
        let $boton = $(boton);
        let profId = $boton.attr('profId');
        let proyId = $boton.attr('proyId');
        let profNombre = $boton.attr('profNombre');
        $boton.click(function(){
            console.log("registrar tribunal "+profId);
            registrarTribunal(profId,proyId,profNombre);
        });
    }
}
