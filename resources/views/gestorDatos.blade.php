@extends('app')
@section('head')
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
@stop
@section('content')
	<main>
    <div class="container">
      <br><br><br>
      <center><h4>Gestor de datos</h4></center>
      <br><br>
      <div class="row">
        <div class="col l4 m4 s12">
          <div class="row">
            <div class="col s12">
              <div class="card grey lighten-4">
                <div class="card-content">
                  <center><i class="material-icons large">add</i></center>
                  <center><a href="/areas/registrar">Registrar &aacute;rea</a></center>
                </div>
                <div class="card-action">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col l4 m4 s12">
          <div class="row">
              <div class="col s12">
                <div class="card grey lighten-4">
                  <div class="card-content">
                    <center><i class="material-icons large">group_add</i></center>
                    <center><a href="/registrarProfesional">Registrar profesional</a></center>
                  </div>
                <div class="card-action">
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col l4 m4 s12">
          <div class="row">
            <div class="col s12">
              <div class="card grey lighten-4">
                <div class="card-content">
                  <center><i class="material-icons large">check</i></center>
                  <center><a href="/profesionales/asignar-area">Asignar &aacute;rea a profesionales</a></center>
                </div>
                <div class="card-action">
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </main>
@stop
