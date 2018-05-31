@extends('app')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
@stop
@section('content')
  <main>
    <div class="row">
      <div class="mainPic col l5 offset-l1 m12 s12 ">
          <br><br><br><br><br>
          <center>
            <img src="images/main.png">
            <h1>Sistema de asignaci&oacute;n de tribunales para proyectos finales de grado</h1>
          </center>
          <br><br>
          <!--<div class="col l12 m12 s12">
            <center>
              <a class="waves-effect waves-blue btn col2" href="/iniciarSesion">Iniciar sesi&oacute;n</a>
            </center>
          </div>-->
      </div>
    

      <div class="col l4 offset-l1 m12 s12">
        <br><br><br>
        <div class="card-panel grey lighten-5">
          <div class="card-content">
            <div class="container"> 
              
              <h2>Iniciar sesi&oacute;n</h2>
              <!--p>* Campos requeridos</p-->
                <div class="row">
                  <form class="col m12 s12" name="form-prof" id="form-prof" method="post" autocomplete="on" action="{{ url('') }}">
                    
                    {{csrf_field()}}
                    <div class="row">
                      <div class="input-field col s12">
                        <input id="email" type="email" class="validate">
                        <label for="email">Email</label>
                      </div>
                    </div>

                    <div class="row">
                      <div class="input-field col l12 m12 s12">
                        <input id="password" type="password" class="validate">
                        <label for="password">Contraseña</label>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col l12 m6 s6">
                        <center>
                          <a class="waves-effect waves-blue btn" id="validar-sesion">Acceder</a>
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
  </main>
    
@stop
