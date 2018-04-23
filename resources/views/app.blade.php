<!DOCTYPE html>
<html>
  <head>
  
    <!--Let browser know website is optimized for mobile-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <!--Import Google Icon Font-->
    <link href="{{ asset('css/material_icons.css') }}" rel="stylesheet">
    <!--Import materialize.css-->
    <link type="text/css" rel="stylesheet" href="{{ asset('css/materialize.min.css') }}"  media="screen,projection"/>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <script type="text/javascript" src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
    <!-- Compiled and minified JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/0.100.2/js/materialize.min.js"></script>
    
    <title>SAT</title>  

    </head>


  <body>
    <header>     
      <nav>
        <div class="nav-wrapper col s12 m12 l12 indigo darken-2">
          <a href="#" class="brand-logo left regular-text"><i class="material-icons">school</i>
              SAT  
          </a>
          
          <ul id="nav-mobile" class="right hide-on-med-and-down">
            <li><a href="/migraciones">Migrar Registros</a></li>
            <li><a href="/asigTribunal">Asignar tribunal</a></li>
            <li><a href="/gestorDatos">Gestor de datos</a></li>
            <!-- Dropdown Trigger -->
            <li><a class="dropdown-button" href="#!" data-activates="dropdown1"><i class="material-icons right">perm_identity</i></a></li>
          </ul>

        </div>
        <!-- Dropdown Structure -->
        <ul id="dropdown1" class="dropdown-content">
          <li><a href="#!" class="red-text">Editar cuenta</a></li>
          <li class="divider"></li>
          <li><a href="#!" class="red-text">Cerrar sesi&oacute;n</a></li>
        </ul>
      
      </nav>
    </header>

    @yield('content')
    
    <!--JavaScript at end of body for optimized loading-->
    <script type="text/javascript" src="{{ asset('js/jquery.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/materialize.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/migraciones/events.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/profesionales/events.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/profesionales/registrar.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/areas/registrar.js') }}"></script>
  
  </body>

    <br>
    <footer class="page-footer #d32f2f red darken-2">
      <div class="footer-copyright">
      	<div class="container">
      	  <a class="grey-text text-lighten-4 right" href="#!">© 2018 CS-UMSS</a>
      	</div>
      </div>
    </footer>

</html>
