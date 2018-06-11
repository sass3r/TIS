@extends('app2')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  <link href="{{ asset('css/validaciones.css') }}" rel="stylesheet">
@stop
@section('content')
  <main>
    <!--div class="parallax-container">
      <div class="parallax">-->
        <div class="row">
          <div class="row">
            <div class="col l12 m12 s12"><br>
              <h1>&nbsp;SAT | Sistema de asignaci&oacute;n de tribunales para proyectos finales de grado</h1>
            </div>
          </div>
          <br><br>
          <div class="mainPic col l12 m12 s12 ">
                <div class="row">
                  <div class="col l5 offset-l1 m12 s12"><br><br>
                    <img src="images/main.png">  
                  </div>
                  <div class="col l4 m12 s12">
                    <div class="card-panel grey lighten-4">
                      <div class="card-content">
                        <div class="container"> <br>
                          <!--p>* Campos requeridos</p-->
                          <div class="row">
                            <h2 class="col">Iniciar sesi&oacute;n</h2>
                            <form class="col m12 s12" name="form-login" id="form-login" method="post" autocomplete="on" action="{{ url('') }}">
                              {{csrf_field()}}
                              <div class="row">
                                <div class="input-field col s12">
                                  <input id="correo" type="email" class="validate">
                                  <label for="correo">Correo electr&oacute;nico (o nombre de usuario)</label>
                                </div>
                              </div>

                              <div class="row">
                                <div class="input-field col l12 m12 s12">
                                  <input id="loginCont" type="password" class="validate">
                                  <label for="loginCont">Contraseña</label>
                                </div>
                              </div>

                              <div class="row">
                                <div class="col l12 m12 s12">
                                  <a href="recupCuenta">¿Olvid&oacute; su contraseña?</a>
                                </div>
                              </div><br>

                              <div class="row">
                                <div class="col l12 m6 s6">
                                  <center>
                                    <a class="waves-effect waves-blue btn" href="inicio" id="validar-sesion">Acceder</a>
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
              <br>
              <!--div class="col l12 m12 s12">
                <center>
                  <a class="waves-effect waves-blue btn col2" href="inicio">Iniciar sesi&oacute;n</a>
                  <br><i class="material-icons">expand_more  </i>
                </center>
              </div-->
          </div>
        </div> 
      <!--/div>
    </div>-->   
  </main>
@stop
