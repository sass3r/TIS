@extends('app1')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
@stop
@section('content')
  <div class="row">
    <div id="colLogo" class="col l12 m12 s12 ">
        <br><br><br><br><br>
        <center>
          <img src="images/main.png">
          <h1>Sistema de asignaci&oacute;n de tribunales para proyectos finales de grado</h1>
        </center>
    </div>
  @can ('acceder-pendiente')
  <div id="colNotificacion" style="display:none" class="col l2"><br>
    <ul id="slide-out sidenav-fixed" class="sidenav">
      <li><h3><span class="pendiente">Asignaciones Pendientes</span></h3></li>
      <li><div class="divider"></div></li><br>
      <ul id="proyectos-pendientes">

      </ul>
      <li><div class="divider"></div></li>
    </ul>
  </div>
  @endcan
  </div>
  <script type="text/javascript" src="{{ asset('js/proyectos/pendientes.js') }}"></script>
@stop
