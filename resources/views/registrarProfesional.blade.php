@extends('app1')
@section('head')
  <link href="{{ asset('css/validaciones.css') }}" rel="stylesheet">
@stop
@section('content')
<div id="modal" class="modal">
  <div class="modal-content">
    <h4 id="titulo">Titulo</h4>
    <p id="mensaje">Mensaje</p>
  </div>
  <div class="modal-footer">
    <a href="/profesionales/asignar-area" class="modal-action modal-close waves-effect waves-green btn-flat">Aceptar</a>
  </div>
</div>


  <div id="block-div" style="height: 50px; display: none;">
      <div>
      <img src="{{asset('images/spin.png')}}" style="animation: fa-spin 1s infinite steps(12);"/>
      </div>
      <div>
      <strong>Cargando...</strong>
      </div>
  </div>

  <div  class="row">
     <div class="col l6 offset-l3 s12 m12"><br>
       <div class="card grey lighten-5">
         <div class="card-content">
           <div class="container">
             <br>
             <h2>Registrar profesional</h2>
             <!--p>* Campos requeridos</p-->
               <div class="row">
                 <form class="col m12 s12" name="form-prof" id="form-prof" method="post" autocomplete="on" action="{{ url('profesionales/registrar') }}">

                   {{csrf_field()}}

                  <!-- formulario nombre -->
                  <div class="row">
                    <div class="input-field col s11">
                      <input id="firstName" name="nomProf" method="post" type="text"  pattern="[a-zA-Z]*" class="validate"  data-length="50" maxlength="50" spellcheck="true" onchange="ValidaNombre()" >
                      <label for="firstName">Nombre(s) *</label>
                      <p class="mensaje" id="mensaje-nombre">Este campo es obligatorio</p>
                      <p class="mensaje" id="s">Sólo se admiten caracteres alfabéticos</p>
                    </div>
                    <div class="col s1">
                      <i class="material-icons cancel" id="verificar-nombre">cancel</i>
                    </div>
                  </div>
                  <!-- formulario  apellidos paterno y materno  -->
                  <div class="row">
                    <div class="input-field col s5">
                      <input id="patLastname" method="post" type="text" pattern="[a-zA-Z]*" class="validate" name="apellido_paterno" autocomplete="on" data-length="25" maxlength="25" spellcheck="true" onchange="validatePatLastName">
                      <label for="patLastname">Apellido Paterno *</label>
                      <p class="mensaje" id="mensaje-apellido">Este campo es obligatorio</p>
                      <p class="mensaje" id="mensaje-nombre">Sólo se admiten caracteres alfabéticos</p>
                    </div>
                    <div class="col s1">
                      <i class="material-icons cancel" id="icono-apellidoPat">cancel</i>
                    </div>


                    <div class="input-field col s5">
                        <input id="matLastname" method="post" type="text" pattern="^[a-zA-Z]*" class="validate" name="apellido_materno" data-length="25" maxlength="25" spellcheck="true" autocomplete="on" onchange="validateMonLastName()">
                      <label for="matLastName">Apellido Materno</label>
                      <p class="mensaje" id="apellidoMaterno">Este campo es obligatorio</p>
                      <p class="mensaje" id="mensaje-nombre">Sólo se admiten caracteres alfabéticos</p>
                    </div>
                    <div class="col s1">
                      <i class="material-icons cancel" id="icono-Mat">cancel</i>
                    </div>

                  </div>
                  <!-- formulario ci y telefono -->
                  <div class="row">
                    <div class="input-field col s5">
                      <input id="ci" method="post" type="text" pattern="[0-9]*[a-zA-Z]?" class="validate" name="ci" data-length="15" maxlength="15" autocomplete="on" onchange="validateCi()"/>
                      <label for="ci">Carnet de identidad *</label>
                      <p class="mensaje" id="Mensaje-ci">Este campo es obligatorio</p>
                      <p class="mensaje" id="ciInvalido">Sólo se admiten caracteres numéricos</p>
                    </div>
                    <div class="col s1">
                          <i class="material-icons cancel" id="icono-ci">cancel</i>
                    </div>

                    <div class="input-field col s5">
                      <input id="phone" method="post" type="text" pattern="[0-9]*" class="validate" name="phone" data-length="8" minlength="7" maxlength="8" autocomplete="on" onchange="validaTelefono()">
                      <label for="phone">Tel&eacute;fono</label>
                      <p class="mensaje" id="menajeTelefono">Sólo se admiten caracteres numéricos</p>
                    </div>
                    <div class="col s1">
                        <i class="material-icons cancel" id="iconoMensaje">cancel</i>
                    </div>
                  </div>

                  <!-- formulario direccion -->
                  <div class="row">
                    <div class="input-field col m11 s11">
                      <input id="address" method="post" type="text" class="validate" name="direccion" data-length="50" maxlength="50" autocomplete="on" onchange="validarDireccion()">
                      <label for="address">Direcci&oacute;n</label>
                      <!-- no debe insertar valores como < > * + = % $ @!~ o demas caracteres esperciales-->
                    </div>
                    <div class="col s1">
                          <i class="material-icons cancel" id="iconoAddress">cancel</i>
                    </div>

                  </div>
                  <!-- selector de titulo profesional -->
                  <div class="row">
                    <div class="input-field col s11" >
                      <select method="post" id="titulo" name="grado_academico">
                        <option value="" disabled selected>T&iacute;tulos acad&eacute;micos (Elecci&oacute;n m&uacute;ltiple)</option>
                        <option value="Lic." >Licenciatura e ingenier&iacute;a/Lic.</option>
                        <option value="Msc." >Masterado/MSc.</option>

                        <option value="Dr." >Doctorado/PhD.</option>
                        <option value="Ing.">Ingenieria/Ing.</option>
                        <option value="Msc. Lic." >Masterado-Licenciatura /Msc.Lic.</option>
                        <option value="Msc. Ing." >Masterado-Ingeniero/Msc.Ing.</option>
                        <option value="Sr.">Señor/Sr.</option>

                        <label for="titulo">T&iacute;tulos acad&eacute;micos*</label>
                      </select>
                      <p class="mensaje" id="mensaje-archivo">Seleccione el t&iacute;tulo de mayor grado</p>
                    </div>
                  </div>

                  <!--formulario de fotografia-->
                  <div class="row">
                    <div class="file-field input-field col s11">
                      <div class="waves-effect waves-blue btn">
                        <span>Cargar fotograf&iacute;a</span>
                          <input id="photoFile" method="post" type="file" name="fotografia" autocomplete="on">
                      </div>

                      <div class="file-path-wrapper">
                        <!--<span>Elegir archivo</span>-->
                        <input class="file-path validate" type="text" id="pFilePath" autocomplete="on">
                      </div>
                      <div class="col s1">
                          <i class="material-icons cancel" id="verificar-filePhoto">cancel</i>
                      </div>

                    </div>
                  </div>
                  <!-- formulario de correo electronico -->
                  <div class="row">
                    <div class="input-field col s11">
                      <input id="email"  method="post" type="email" name="email" class="validate" data-length="50" maxlength="50" autocomplete="on" onchange="validaCorreo()">
                      <label for="email" data-error="wrong">Correo Electr&oacute;nico *</label>
                      <p class="mensaje" id="Mensaje-correo">Este campo es obligatorio</p>
                      <p class="mensaje" id="Mensaje-correo">Sólo se admiten caracteres alfanuméricos, especiales (@,-,—,·)</p>
                    </div>
                    <div class="col s1">
                          <i class="material-icons cancel" id="verificar-correo">cancel</i>
                    </div>
                  </div>
                  <!-- formulario de perfil de usuario -->
                  <!--div class="row">
                    <div class="input-field col s10">
                      <textarea id="textarea1" class="materialize-textarea" name="perfil"></textarea>
                      <label for="textarea1">Perfil</label>
                    </div>
                    <div class="col s1">
                          <i class="material-icons cancel" id="verificar-nom-usr">cancel</i>
                    </div>
                  </div-->
                  <!-- formulario de si el docente imparte docencia en la universidad -->
                  <div class="row">
                    <div class="col s12">
                      <div class="card">
                        <div class="card-content white-text">
                          <input type="checkbox"  method="post" class="filled-in" id="filled-in-box" checked="checked" name="docente" />
                          <label for="filled-in-box">El profesional imparte docencia en esta universidad</label>

                          <div class="row">
                            <div class="input-field col s5">
                              <input id="codSis"  method="post" name="cod_sis" method="post" type="text" pattern="[0-9]*" class="validate" data-length="9" maxlength="9" required>
                              <label for="codSis">C&oacute;digo SIS</label>
                              <p class="mensaje" id="mensaje">Este campo es obligatorio</p>
                              <p class="mensaje" id="mensajeCod">Sólo se admiten caracteres numéricos</p>
                            </div>
                            <div class="col s1">
                              <i class="material-icons cancel" id="verificar-nom-usr">cancel</i>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!--div class="row">
                     Switch
                    <div class="switch">
                      <label>
                      <h6 class="col s10">Habilitado para asignaci&oacute;n de tribunal</h6>
                      <input type="checkbox" id="esAsignado" name="estado" method="post">
                      <span class="lever"></span>
                      </label>
                    </div>
                  </div -->

                  <div class="row">
                    <div class="col l6 m6 s6">
                      <center>
                        <a id="submit-profesional" class="waves-effect waves-blue btn" >Registrar</a>
                      </center>
                    </div>
                    <div class="col l6 m6 s6">
                      <center>
                        <a class="waves-effect waves-blue btn" href="/gestorDatos">Cancelar</a>
                      </center>
                    </div>
                  </div>

                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
  </div>
  <script src="{{ asset('js/profesionales/registrar.js') }}"></script>
  <script>
    /*$(document).ready(function(){
      $('select').formSelect();
    });*/
  </script>
  <script src="{{ asset('js/migraciones/events.js') }}"></script>
@stop
