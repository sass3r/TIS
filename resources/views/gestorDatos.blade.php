@extends('app1')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
@stop
@section('content')
	<main>   
    <div class="row">
      <!--center><h1>Gestor de datos</h1></center><br-->
      <div class="col s12">
        <ul class="tabs">
          @can('acceder-tab-prof')
          <li class="tab col s3"><a class="active" href="#profs">Profesionales</a></li>
          @endcan
          @can('acceder-tab-areas')
          <li class="tab col s3"><a class="active" href="#areas">&Aacute;reas</a></li>
          @endcan
          @can('acceder-tab-proy')
          <li class="tab col s3"><a class="active" href="#proyectos">Proyectos y asignaciones</a></li>
          @endcan
          @can('acceder-tab-usr')
          <li class="tab col s3"><a class="active" href="#usuarios">Usuarios</a></li>
          @endcan
        </ul>
      </div>

      @can('acceder-tab-prof')
      <div id="profs" class="col l12 m12 s12">
        <div class="row"><br>
          <div class="col l2"></div>
          <div class="col l10 m10 s10"><h2>Profesionales</h2></div>
        </div>
        <div class="row">
          <div class="col l3"></div>
          <div class="col l8 m12 s12">
            @can('registrar-profesional')
            <div class="col l4 m9 offset-m1 s9 offset-s1">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/registrarProfesional">
                      <div class="card-content">
                        <center><i class="material-icons large">group_add</i></center>
                        <center>Registrar profesional</center>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            @endcan
            @can('asignar-areaprof')
            <div class="col l4 m9 offset-m1 s9 offset-s1">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/profesionales/asignar-area">
                      <div class="card-content">
                        <center><i class="material-icons large">how_to_reg</i></center>
                        <center>Asignar &aacute;rea a profesional</center>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            @endcan
            </div>
          </div>
        </div>
      </div>
      @endcan
      @can('acceder-tab-areas')
      <div id="areas" class="col s12">
        <div class="row">
          <div class="col l2"></div>
          <div class="col l10 m10 s10"><h2>&Aacute;reas</h2></div>
        </div>
        <div class="row">
          <div class="col l3"></div>
          <div class="col l8 m12 s12">
            @can('registrar-area')
            <div class="col l4 m9 offset-m1 s9 offset-s1">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/areas/registrar">
                      <div class="card-content">
                        <center><i class="material-icons large">add</i></center>
                        <center>Registrar &aacute;rea</center>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            @endcan
            @can('asignar-areaprof')
            <div class="col l4 m9 offset-m1 s9 offset-s1">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/profesionales/asignar-area">
                      <div class="card-content">
                        <center><i class="material-icons large">how_to_reg</i></center>
                        <center>Asignar &aacute;rea a profesional</center>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            @endcan
          </div> 
        </div>
      </div>
      @endcan
      @can('acceder-tab-proy') 
      <div id="proyectos" class="col s12">
        <div class="row">
          <div class="col l2"></div>
          <div class="col l10 m10 s10 "><h2>Proyectos y asignaciones</h2></div>
        </div>
        <div class="row">
          <div class="col l2"></div>
          <div class="col l8">
            @can('registrar-culminacion') 
            <div class="col l4 m9 offset-m1 s9 offset-s1">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/registrarCulminacionProyecto">
                      <div class="card-content">
                        <center><i class="material-icons large">assignment_turned_in</i></center>
                        <center>Registrar culminaci&oacute;n de proyecto</center>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            @endcan
            @can('ver-asignacion')
            <div class="col l4 m9 offset-m1 s9 offset-s1">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/proyectosAsignados">
                      <div class="card-content">
                        <center><i class="material-icons large">library_books</i></center>
                        <center>Proyectos asignados a profesional</center>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            @endcan
            @can('ver-renuncias') 
            <div class="col l4 m9 offset-m1 s9 offset-s1">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/renuncias">
                      <div class="card-content">
                        <center><i class="material-icons large">unsubscribe</i></center>
                        <center>Renuncias de tribunal</center><br>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            @endcan
            
            <!--@can('registrar-renuncia')
            <div class="col l4 m12 s12">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/profesionales/registrarRenuncia">
                      <div class="card-content">
                        <center><i class="material-icons large">add</i></center>
                        <center>Registrar renuncia</center>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            @endcan-->
          </div>
        </div>
      </div>
      @endcan      
   
      @can('acceder-tab-usr')
      <div id="usuarios" class="col s12">
        <div class="row">
          <div class="col l2"></div>
          <div class="col l10 m10 s10 "><h2>Usuarios</h2> </div>
        </div>
        <div class="row">
          <div class="col l3"></div>
          <div class="col l8">
            @can('registrar-usuario')
            <div class="col l4 m9 offset-m1 s9 offset-s1">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/registrarUsuario">
                      <div class="card-content">
                        <center><i class="material-icons large">account_box</i></center>
                        <center>Registrar usuario</center><br>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            @endcan

            @can('registrar-responsable')
            <div class="col l4 m9 offset-m1 s9 offset-s1">
              <div class="row">
                <div class="col s12">
                  <div class="card grey lighten-4">
                    <a href="/registrarResponsable">
                      <div class="card-content">
                        <!--center><i class="material-icons large">mail_outline</i></center>-->
                        <center><i class="material-icons large">contact_mail</i></center>
                        <center>Registrar responsable de notificaciones</center>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            @endcan
            
            </div>
          </div>
        </div>  
      </div>
      @endcan
    </div>
  </main>

  <script>
    $(document).ready(function(){
      $('.tabs').tabs();
    });
  </script>  
@stop
