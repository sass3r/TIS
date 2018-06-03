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
    @yield('content')
  </body>
  <footer class="page-footer ">
    <div class="footer-copyright">
      <div>
        <a class="grey-text text-lighten-5">&nbsp;&nbsp;&nbsp;&nbsp;© 2018 CS-UMSS</a>
      </div>
    </div>
  </footer>
</html>
