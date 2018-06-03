@extends('app1')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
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
    <div class="col l4 offset-l4 s12 m12"><br>
      <div class="card grey lighten-5">
        <div class="card-content">
          <div class="container"><br>
            
            <!--p>* Campos requeridos</p-->
            <div class="row">
              <form class="col l12 m12 s12" name="form-usr" id="form-usr" method="post" autocomplete="on" action="{{ url('usuarios/registrar') }}">
                {{csrf_field()}}
                <h2>Registrar usuario</h2>
                <!--<div class="row">
                  <div class="input-field col l12 m12 s12">
                    <input id="nombUsr" name="nombUsr" method="post" type="text" class="validate" minlength="6">
                    <label for="nombUsr">Nombre de usuario (Opcional)</label>
                  </div>
                </div>-->
                
                <div class="row">
                  <div class="input-field col l12 m12 s12">
                    <input id="email"  method="post" type="email" name="email" class="validate" data-length="50" maxlength="50" autocomplete="on" >
                    <label for="email" data-error="wrong">Correo electr&oacute;nico</label>
                    <p class="mensaje" id="">Este campo es obligatorio</p>
                  </div>
                  <div class="col s1">
                    <i class="material-icons cancel" id="verificar-correo">cancel</i> 
                  </div>
                </div>
                  
                <div class="row">
                  <div class="input-field col l12 m12 s12">
                    <input id="contUsr" name="contUsr"  method="post" type="password" class="validate" minlength="6" >
                    <label for="contUsr">Contrase&ntilde;a</label>
                    <p class="mensaje" id="">Este campo es obligatorio</p>
                  </div>
                  <div class="col s1">
                        <i class="material-icons cancel" id="verificar-pass">cancel</i> 
                  </div>
                </div>
                
                <div class="row">
                  <div class="input-field col l12 m12 s12">
                    <input id="confCont" name="confCont"  method="post" type="password" class="validate" minlength="6">
                    <label for="confCont">Confirmar contrase&ntilde;a</label>
                    <p class="mensaje" id="">Este campo es obligatorio</p>
                  </div>

                  <div class="col s1">
                    <i class="material-icons cancel" id="verificar-conf-pass">cancel</i> 
                  </div>

                </div>
                <!--Add captcha-->
                
                <div class="row">
                  
                  <div class="col l6 m6 s6">
                    <center>
                      <button class="waves-effect waves-blue btn" type="submit" id="submit-usuario">Registrar</button>
                    </center>
                  </div>
                  
                  <div class="col l6 m6 s6">
                    <center>
                      <a class="waves-effect waves-blue btn" href="/gestorDatos">Cancelar</a><!--cambiar a /proyectos-->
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
  <!--<script type="text/javascript" src="{{ asset('js/usuarios/registrar.js') }}"></script>-->
  <script>
   
  </script>
@stop
