<!DOCTYPE html>
<html>
  <head>
    <!--Let browser know website is optimized for mobile-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <!--Import Google Icon Font-->
    <link href="{{ asset('css/material_icons.css') }}" rel="stylesheet">
    <!--Import materialize.css-->
    <link type="text/css" rel="stylesheet" href="{{ asset('css/materialize.min.css') }}"  media="screen,projection"/>

    <link href="{{ asset('fonts/fontawesome/css/fontawesome.css') }}" rel="stylesheet">
    <script type="text/javascript" src="{{ asset('js/jquery.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/materialize.js') }}"></script>
    <script type="text/javascript" src="{{ asset('js/jquery.blockUI.js') }}"></script>
    @yield('head')
    <title>SAT</title>

  </head>
  <body>
    <header>
      <nav>
        <div class="nav-wrapper col l12 m12  s12  indigo darken-2">
          <a href="#" class="brand-logo left regular-text">SAT</a>
        </div>
       </nav>
    </header>

    @yield('content')

  </body>
  <br>
  <footer class="page-footer #d32f2f red darken-2">
    <div class="footer-copyright">
      <div class="">
        <a class="grey-text text-lighten-4" href="#!">&nbsp;&nbsp;&nbsp;&nbsp;© 2018 CS-UMSS</a>
      </div>
    </div>
  </footer>
</html>
