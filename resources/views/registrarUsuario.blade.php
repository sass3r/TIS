@extends('app1')
@section('head')
<link href="{{ asset('css/validaciones.css') }}" rel="stylesheet">
@stop
@section('content')
@extends('app')
@section('head')
<link href="{{ asset('css/validaciones.css') }}" rel="stylesheet">
@stop
@section('content')

<!--<div id="modal" class="modal">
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
  </div>-->
  
  <div class="row">
    <div class="col l6 offset-l3 s12 m12"><br>
      <div class="card grey lighten-5">
        <div class="card-content">
          <div class="container"> 
            <br>
            <h5>Registrar usuario</h5>
            <!--p>* Campos requeridos</p-->
              <div class="row">

                <form class="col m12 s12" name="form-usr" id="form-usr" method="post" autocomplete="on" action="{{ url('usuarios/registrar') }}">
                  
                  {{csrf_field()}}
                  
                  <div class="row">
                    <div class="input-field col s10">
                      <input id="usrName" name="nombre_cuenta" method="post" type="text" class="validate" minlength="6">
                      <label for="usrName">Nombre de usuario</label>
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
                  //Add captcha

                  <div class="row">
                    <div class="col l6 m6 s6">
                      <center>
                        <a class="waves-effect waves-blue btn" id="submit-usuario">Registrar</a>
                      </center>
                    </div>
                    <div class="col l6 m6 s6">
                      <center>
                        <a class="waves-effect waves-blue btn" href="/gestorDatos">Cancelar</a>
                        //cambiar a /proyectos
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
  <!--<script type="text/javascript" src="{{ asset('js/usuarios/registrar.js') }}"></script>-->
  <script>
   
  </script>

@stop
