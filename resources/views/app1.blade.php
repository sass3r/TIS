<!DOCTYPE html>
<html lang="es">
  <head>
    <!--Let browser know website is optimized for mobile-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <!--Import Google Icon Font-->
    <link href="{{ asset('css/material_icons.css') }}" rel="stylesheet">
    <!--Import materialize.css-->
    <link type="text/css" rel="stylesheet" href="{{ asset('css/materialize.min.css') }}"  media="screen,projection"/>
    <link href="{{ asset('fonts/fontawesome/css/fontawesome.css') }}" rel="stylesheet">
    <script src="{{ asset('js/jquery.js') }}"></script>
    <script src="{{ asset('js/materialize-select.js') }}"></script>
    <script src="{{ asset('js/jquery.blockUI.js') }}"></script>
    @yield('head')
    <title>SAT</title>
  </head>

  <body>
    <header>
      <nav>
        <div class="nav-wrapper col l12 m12  s12  indigo darken-2">
          <a href="#" class="brand-logo left regular-text">SAT</a>
          <ul id="nav-mobile" class="right hide-on-med-and-down">
            <!--li><a href="/trial1">abreme</a></li-->
            @can ('opcion-inicio')
            <li><a href="/">Inicio</a></li>
            @endcan
	       		@can ('migrar-registros')
            <li><a href="/migraciones">Migrar registros</a></li>
      			@endcan
      			@can ('asignar-tribunal')
            <li><a href="/asigTribunal">Asignar tribunal</a></li>
      			@endcan
      			@can ('acceder-gestor')
            <li><a href="/gestorDatos">Gestor de datos</a></li>
			      @endcan
            @can ('opcion-login')

            <li><a class="dropdown-button" href="#dropdown1" data-activates="dropdown1">{{Auth::user()->name}}<i class="material-icons right">perm_identity</i></a></li>
            <li>
              <a class="dropdown-button" href="#dropdown1" data-activates="dropdown1">{{$nombreUsuario}}
              <i class="material-icons right">perm_identity</i>
              </a>
            </li>
            @endcan
          </ul>
        </div>

        <!-- Dropdown Structure -->
        <ul id="dropdown1" class="dropdown-content">
          <li><a href="#!" class="red-text">Editar cuenta</a></li>
          <li class="divider"></li>
          <li><a href="auth/logout" class="red-text">Cerrar sesi&oacuten</a></li>
        </ul>
       </nav>
    </header>
    @yield('content')
  </body> <br>
  <footer class="page-footer #d32f2f red darken-2">
    <div class="footer-copyright">
      <div>
        <a class="grey-text text-lighten-4" href="#!">&nbsp;&nbsp;&nbsp;&nbsp;© 2018 CS-UMSS</a>
      </div>
    </div>
  </footer>
</html>
 