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
      <a href="/areas/registrar" class="modal-action modal-close waves-effect btn">Aceptar</a>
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
  
  <div class="row">
    <div class="col l6 offset-l3 s12 m12"><br>
      <div class="card grey lighten-5">
        <div class="card-content">
          <div class="container"> 
            <br>
            <h5>Registrar profesional</h5>
            <!--p>* Campos requeridos</p-->
              <div class="row">

                <form class="col m12 s12" name="form-prof" id="form-prof" method="post" autocomplete="on" action="{{ url('profesionales/registrar') }}">
                  
                  {{csrf_field()}}
                  
                  <div class="row">
                    <div class="input-field col s12">
                      <input id="firstName" name="nomProf" method="post" type="text" class="validate" autocomplete="on" data-length="50" maxlength="50" spellcheck="true" onchange="validateProf()">
                      <label for="firstName">Nombre(s) *</label>
                      <p class="mensaje" id="msjInvalido">Ingrese un nombre v&aacute;lido</p>
                      <p class="mensaje" id="msjVacio">Este campo es obligatorio</p>
                    </div>
                    <div class="col s1">
                      <i class="material-icons cancel" id="verificar-nombre">cancel</i> 
                    </div>
                  </div>
      
                  <div class="row">
                    <div class="input-field col s6">
                      <input id="patLastname" method="post" type="text" class="validate" name="apellido_paterno" autocomplete="on" data-length="25" maxlength="25" spellcheck="true" onchange="validateProf()">
                      <label for="patLastname">Apellido Paterno *</label>
                      <p class="mensaje" id="msjVacio">Este campo es obligatorio</p>
                    </div>
                    <div class="col s1">
                      <i class="material-icons cancel" id="verificar-apellidoPat">cancel</i> 
                    </div>


                    <div class="input-field col s6">
                      <input id="matLastname" method="post" type="text" class="validate" name="apellido_materno" data-length="25" maxlength="25" spellcheck="true" autocomplete="on" onchange="validateProf()">
                      <label for="matLastName">Apellido Materno</label>
                    </div>
                    <div class="col s1">
                      <i class="material-icons cancel" id="verificar-apellidoMat">cancel</i> 
                    </div>

                  </div>

                  <div class="row">
                    <div class="input-field col s6">
                      <input id="ci" method="post" type="text" oninput="validateProf()" class="validate" name="ci" data-length="15" maxlength="15" autocomplete="on">
                      <label for="ci">Carnet de identidad *</label>
                      <p class="mensaje" id="">Este campo es obligatorio</p>
                    </div>
                    <div class="col s1">
                          <i class="material-icons cancel" id="verificar-ci">cancel</i> 
                    </div>

                    <div class="input-field col s6">
                      <input id="phone" method="post" type="text" oninput="validateProf()" class="validate" name="phone" data-length="8" minlength="7" maxlength="8" autocomplete="on">
                      <label for="phone">Tel&eacute;fono</label>                    
                    </div>
                    <div class="col s1">
                          <i class="material-icons cancel" id="verificar-nombre">cancel</i> 
                    </div>

                  </div>
                    
                  <div class="row">
                    <div class="input-field col s12">
                      <input id="address" method="post" type="text" class="validate" name="direccion" data-length="50" maxlength="50" autocomplete="on">
                      <label for="address">Direcci&oacute;n</label>
                    </div>
                    <div class="col s1">
                          <i class="material-icons cancel" id="verificar-nombre">cancel</i> 
                    </div>

                  </div>

                  <div class="row">
                    <div class="input-field col s12" >
                      <select multiple method="post" id="titulo" name="grado_academico">
                        <option value="" disabled selected>T&iacute;tulos acad&eacute;micos * (Elecci&oacute;n m&uacute;ltiple)</option>
                        <option value="lic" id="lic">Licenciatura e ingenier&iacute;a/Lic.</option>
                        <option value="msc" id="msc">Masterado/MSc.</option>
                        <!--option value="msc">Masterado en ingenieria/MEng </option-->
                        <option value="phd" id="phd">Doctorado/PhD.</option>
                        <label for="titulo">T&iacute;tulos *</label>
                      </select>
                    </div>
                  </div>
                    
                  <div class="row">
                    <div class="file-field input-field col s12">
                  
                      <div class="waves-effect waves-blue btn">
                        <span>Cargar fotograf&iacute;a</span>
                          <input id="photoFile" onclick="checkFile();" method="post" type="file" name="fotografia" autocomplete="on">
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
                    
                  <div class="row">
                    <div class="input-field col s12">
                      <input id="email"  method="post" type="email" name="email" class="validate" data-length="50" maxlength="50" autocomplete="on" >
                      <label for="email" data-error="wrong">Correo Electr&oacute;nico *</label>
                      <p class="mensaje" id="">Este campo es obligatorio</p>
                    </div>
                    <div class="col s1">
                          <i class="material-icons cancel" id="verificar-correo">cancel</i> 
                    </div>
                  </div>
                    
                  <div class="row">
                    <div class="input-field col s10">
                      <input id="usrName" name="nombre_cuenta" method="post" type="text" class="validate" minlength="6">
                      <label for="usrName">Nombre de usuario</label>
                    </div>
                    
                  </div>
                  
                  <div class="row">
                    <div class="input-field col s8">
                      <input id="password" name="password"  method="post" type="password" class="validate" minlength="6" >
                      <label for="password">Contrase&ntilde;a *</label>
                      <p class="mensaje" id="">Este campo es obligatorio</p>
                    </div>
                    <div class="col s1">
                          <i class="material-icons cancel" id="verificar-pass">cancel</i> 
                    </div>

                  </div>
                  
                  <div class="row">
                    <div class="input-field col s8">
                      <input id="confPasswd" name="confPasswd"  method="post" type="password" class="validate" minlength="6">
                      <label for="confPasswd">Confirmar contrase&ntilde;a *</label>
                      <p class="mensaje" id="">Este campo es obligatorio</p>
                    <div class="col s1">
                          <i class="material-icons cancel" id="verificar-conf-pass">cancel</i> 
                    </div>

                  </div>

                  <div class="row">
                    <div class="input-field col s10">
                      <textarea id="textarea1" class="materialize-textarea" name="perfil"></textarea>
                      <label for="textarea1">Perfil</label>
                    </div>
                    <div class="col s1">
                          <i class="material-icons cancel" id="verificar-nom-usr">cancel</i> 
                    </div>
                  </div>

                    
                  <div class="row">
                    <div class="col s12">
                      <div class="card">
                        <div class="card-content white-text">
                          <input type="checkbox"  method="post" class="filled-in" id="filled-in-box" checked="checked" name="docente" />
                          <label for="filled-in-box">El profesional imparte docencia en esta universidad</label> 

                          <div class="row">
                            <div class="input-field col s5">
                              <input id="codSis"  method="post" name="cod_sis" method="post" type="text" class="validate" data-length="9" maxlength="9">
                              <label for="codSis">C&oacute;digo SIS</label>
                              <p class="mensaje" id="">Este campo es obligatorio</p>
                            </div>
                            <div class="col s1">
                              <i class="material-icons cancel" id="verificar-nom-usr">cancel</i> 
                            </div>
                          </div>
                          
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <!-- Switch /-->
                    <div class="switch">
                      <label>
                      <h6 class="col s10">Habilitado para asignaci&oacute;n de tribunal</h6>
                      <input type="checkbox" id="esAsignado" name="estado" method="post">
                      <span class="lever"></span>
                      </label>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col l6 m6 s6">
                      <center>
                        <a class="waves-effect waves-blue btn" id="submit-profesional">Añadir</a>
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
  </div>
  <script type="text/javascript" src="{{ asset('js/profesionales/registrar.js') }}"></script>

@stop
