@extends('app')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
@stop
@section('content')
  <main>
    <div class="row">
      <div class="mainPic col l12 m12 s12 ">
          <br><br><br><br><br>
          <center>
            <img src="images/main.png">
            <h1>Sistema de asignaci&oacute;n de tribunales para proyectos finales de grado</h1>
          </center>
      </div>
    </div>
  </main>

  <script type="text/javascript" src="{{ asset('js/sesiones/iniciarSesion.js') }}"></script>
@stop
