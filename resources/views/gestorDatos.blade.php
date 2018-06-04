@extends('app')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
@stop
@section('content')
	<main>   
    <div class="row">
      <!--center><h1>Gestor de datos</h1></center><br-->
      <div class="col s12">
        <ul class="tabs">
          <li class="tab col s3"><a class="active" href="#profs">Profesionales</a></li>
          <li class="tab col s3"><a class="active" href="#areas">&Aacute;reas</a></li>
          <li class="tab col s3"><a class="active" href="#proyectos">Proyectos y asignaciones</a></li>
          <li class="tab col s3"><a class="active" href="#usuarios">Usuarios</a></li>
        </ul>
      </div>

      <div id="profs" class="col s12">
        <div class="row"><br>
          <div class="col l2"></div>
          <div class="col l8 m12 s12 ">
            
            <h2>Profesionales</h2><br>
            <div class="col l4 m12 s12">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/registrarProfesional">
                      <div class="card-content">
                        <center><i class="material-icons large">group_add</i></center>
                        <center>Registrar profesional</center>
                      </div>
                      <div class="card-action"></div>
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <div class="col l4 m12 s12">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/profesionales/asignar-area">
                      <div class="card-content">
                        <center><i class="material-icons large">how_to_reg</i></center>
                        <center>Asignar &aacute;rea a profesionales</center>
                      </div>
                      <div class="card-action"></div>
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <div class="col l4 m12 s12">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/profesionales/registrarRenuncia">
                      <div class="card-content">
                        <center><i class="material-icons large">add</i></center>
                        <center>Registrar renuncia</center>
                      </div>
                      <div class="card-action"></div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col l4 m12 s12">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/renuncias">
                      <div class="card-content">
                        <center><i class="material-icons large">assignment_turned_in</i></center>
                        <center>Renuncias de tribunales</center>
                      </div>
                      <div class="card-action"></div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            </div>
          </div>
        </div>
      </div>

      <div id="areas" class="col s12">
        <div class="row"><br>
          <div class="col l2"></div>
          <div class="col l8 m12 s12">
            <h2>&Aacute;reas</h2><br>

            <div class="col l4 m12 s12">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/areas/registrar">
                      <div class="card-content">
                        <center><i class="material-icons large">add</i></center>
                        <center>Registrar &aacute;rea</center>
                      </div>
                      <div class="card-action"></div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col l4 m12 s12">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/profesionales/asignar-area">
                      <div class="card-content">
                        <center><i class="material-icons large">how_to_reg</i></center>
                        <center>Asignar &aacute;rea a profesionales</center>
                      </div>
                      <div class="card-action"></div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div> 
        </div>
      </div>
      
      <div id="proyectos" class="col s12">
        <div class="row"><br>
          <div class="col l2"></div>
          <div class="col l8">
            <h2>Proyectos</h2><br>
            
            <div class="col l4 m12 s12">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/registrarCulminacionProyecto">
                      <div class="card-content">
                        <center><i class="material-icons large">assignment_turned_in</i></center>
                        <center>Registrar culminaci&oacute;n de proyecto</center>
                      </div>
                      <div class="card-action"></div>
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <div class="col l4 m12 s12">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/proyectosAsignados">
                      <div class="card-content">
                        <center><i class="material-icons large">assignment_turned_in</i></center>
                        <center>Proyectos asignados a tribunales</center>
                      </div>
                      <div class="card-action"></div>
                    </a>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>      
   

      <div id="usuarios" class="col s12">
        <div class="row"><br>
          <div class="col l2"></div>
          <div class="col l8">
            <h2>Usuarios</h2><br>
            
            <div class="col l4 m12 s12">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/profesionales/registrarRenuncia">
                      <div class="card-content">
                        <center><i class="material-icons large">add</i></center>
                        <center>Registrar renuncia</center>
                      </div>
                      <div class="card-action"></div>
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <div class="col l4 m12 s12">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/registrarUsuario">
                      <div class="card-content">
                        <center><i class="material-icons large">group_add</i></center>
                        <center>Registrar usuario</center>
                      </div>
                      <div class="card-action"></div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col l4 m12 s12">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/renuncias">
                      <div class="card-content">
                        <center><i class="material-icons large">assignment_turned_in</i></center>
                        <center>Renuncias de tribunales</center>
                      </div>
                      <div class="card-action"></div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            
            </div>
          </div>
        </div>  
      </div>
    </div>
  </main>

  <script>
    //var instance = M.Tabs.init(el, options);

    // Or with jQuery
    $(document).ready(function(){
      $('.tabs').tabs();
    });
  </script>  
@stop
