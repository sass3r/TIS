@extends('app')
@section('head')
<link href="{{ asset('css/validaciones.css') }}" rel="stylesheet">
@stop
@section('content')
  <div id="modal" class="modal">
    <div class="modal-content">
      <h4 id="titulo">Titulo</h4>
      <p id="mensaje">Mensaje</p>
    </div>
    <div class="modal-footer">
      <a href="#!" class="modal-action modal-close waves-effect waves-green btn-flat">Aceptar</a>
    </div>
  </div>

  <div id="modal-text" class="modal modal-fixed-footer">
    <div class="modal-content">
      <h4 id="titulo">Titulo</h4>
      <p id="mensaje">Mensaje</p>
    </div>
    <div class="modal-footer">
      <a href="#!" class="modal-action modal-close waves-effect waves-green btn-flat">Aceptar</a>
    </div>
  </div>

  <div id="block-div" style="height: 50px; display: none;">
      <div>
      <img src="{{asset('images/spin.png')}}" style="animation: fa-spin 1s infinite steps(12);"/>
      </div>
      <div>
      <strong>Por favor espere...</strong>
      </div>
  </div>

  <div class="row">
    <div class="col l6 offset-l3 s12 m12">
      <br>
      <div class="card">
        <div class="card-content">
          <div class="container">
            <br><br>
            <h4>Migrar registros</h4>
            <br>
            <form class="form-excel" name="form-file" method="post" action="{{ url('proyecto-informatica') }}" enctype="multipart/form-data">

              {{csrf_field()}}

              <div class="row">
                <div class="input-field col s12 m12">
                  <select id="option" onchange="cambio()">
                    <option value="" disabled selected>Seleccione categor&iacute;a</option>
                    <option value="import-area"><a href="#!">&Aacute;reas</a></option>
                    <option value="import-profesional"><a href="#!">Profesionales</a></option>
                    <option value="proyecto-sistemas"><a href="#!">Proyectos Sistemas</a></option>
                    <option value="proyecto-informatica"><a href="#!">Proyectos Inform&aacute;tica</a></option>
                  </select>
                </div>
              </div>

              <div class="row">
                <div class="file-field input-field col s12 m12">
                  <div class="btn ">
                    <span id="btn-text">Archivo</span>
                    <input type="file" id="excelFile" name="excel"  class="validate">
                  </div>

                  <div class="file-path-wrapper">
                    <input class="file-path validate" type="text" placeholder= "Elija el archivo para la migraci&oacute;n" required aria-required="true">
                  </div>
                </div>
              </div>
              <br>

            </form>
          </div>
        </div>

        <div class="card-content grey lighten-4">
          <div class="row">
            <div class="col l8 offset-l1 s6 m6">
              <a class="waves-effect waves-red btn" type="submit" id="submit" method="post">Migrar</a>
            </div>

            <div class="col2  s6 m6">
              <a class="waves-effect waves-red btn col2" href="/">Cancelar</a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <script type="text/javascript" src="{{ asset('js/migraciones/events.js') }}"></script>
@stop
