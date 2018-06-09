@extends('app')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  <link href="{{ asset('css/validaciones.css') }}" rel="stylesheet">
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
@stop
@section('content')
<div id="modal" class="modal">
  <div class="modal-content">
    <h4 id="titulo">Titulo</h4>
    <p id="mensaje">Mensaje</p>
  </div>
  <div class="modal-footer">
    <a href="registrarCulminacionProyecto" class="modal-action modal-close waves-effect btn">Aceptar</a>
  </div>
</div>

  <div class="row">
    <div class="col l6 offset-l3 s12 m12"><br>
      <div class="card grey lighten-5">
        <div class="card-content">
          <div class="container">
            <br>
            <h2>Registrar culminaci&oacute;n de proyecto</h2>
            <!--p>* Campos requeridos</p-->
              <div class="row">
                <form class="col l11 m12 s12" name="culminacionP" id="culminacionP" method="post" autocomplete="on" action="{{ url('proyecto/terminado') }}">
                  {{csrf_field()}}

                  <div class="row">
    			          <div class="col s12">
                      <div class="row">
                        <div class="input-field col s11">
                          <i class="material-icons prefix">search</i>
                          <input type="text" name="profesional" id="autocomplete-profesional" onKeyDown="queryProfesional()" onchange="correccionProfesional()" class="autocomplete" autocomplete="off">
                          <label for="autocomplete-profesional">Buscar profesional</label>
                           <!--<i class="material-icons">add</i>-->
                          <p class="mensaje" id="mensaje-profesional">Ingrese un nombre de profesional v&aacute;lido</p>
                          <input id="id_profesional" type="number" name="profesional_id" style="display: none;"/>
                        </div>

                        <div class="col s1">
                          <i class="material-icons cancel" id="verificar-profesional">cancel</i>
                        </div>

                      </div>
      			        </div>
      		        </div>


                  <div class="row">
                    <div class="input-field col l12 m12 s12">
                      <input type="text" name="fechaDefensa" class="datepicker" id="datepicker">
                      <label for="fechaDefensa">Fecha de defensa *</label>
                      <p class="mensaje" id="mensaje-subarea">Fecha invalida</p>
                    </div>
                    <!--Registrar fecha del registro por debajo-->
                  </div><br><br>

                  <div class="row">
                    <div class="col l6 m6 s6">
                      <center>
                        <a class="waves-effect waves-blue btn" id="enviar-culminacion">Registrar</a>
                      </center>
                    </div>
                    <div class="col l6 m6 s6">
                      <center>
                        <a class="waves-effect waves-blue btn" href="/gestorDatos">Cancelar</a>
                        <!--cambiar a /proyectos-->
                      </center>
                    </div>
                  </div>
                </form>

              </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <script type="text/javascript" src="{{ asset('js/proyectos/culminar.js') }}"></script>
@stop
