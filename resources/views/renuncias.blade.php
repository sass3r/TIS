@extends('app1')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  <link href="{{ asset('css/validaciones.css') }}" rel="stylesheet">
  <link href="{{ asset('css/autocompletado.css') }}" rel="stylesheet">
@stop
@section('content')

  <div id="modal" class="modal">
      <div class="modal-content">
        <h4 id="titulo">Titulo</h4>
        <p id="mensaje">Mensaje</p>
      </div>
      <div class="modal-footer">
        <a href="/renuncias" class="modal-action modal-close waves-effect btn-flat">Aceptar</a>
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

  <div class="main">
  	<div class="row">
      <div class="col l2"></div>
      <div class="col l8 s12 m12">
        {{csrf_field()}}<br><br>
        <h2>Profesionales renunciantes</h2>
          <div class="row">
            <div class="input-field col s11">
              <i class="material-icons prefix">search</i>
              <input type="text" name="profesional" id="autocomplete-profesional" onKeyUp="queryProfesional()" onchange="setProfesional()" class="autocomplete" autocomplete="off">
              <label for="autocomplete-profesional">Buscar profesional</label>
               <!--<i class="material-icons">add</i>-->
              <p class="mensaje" id="mensaje-profesional">Ingrese un nombre de profesional v&aacute;lido</p>
              <input id="id_profesional" type="number" name="profesional_id" style="display: none;"/>
            </div>

            <div class="col s1">
              <i class="material-icons cancel" id="verificar-profesional">cancel</i>
            </div>

          </div>
  	    <!--<div class="row">
  	      <div class="input-field col l9 s10 m10">
  	        <i class="material-icons prefix">search</i>
  	        <input type="text" name="profesional" id="idProf" class="autocomplete" autocomplete="off">
  	        <label for="autocomplete-profesional">Buscar profesional</label>
  	        <input id="id_profesional" type="number" name="profesional_id" style="display: none;"/>
  	      </div>
  	      <div class="col s2 m2">
  	        <a class="waves-effect col5 btn" id="botonBuscar">Buscar</a>
  	      </div>
  	    </div-->

            <div class="card horizontal grey lighten-5">
              <div class="card-stacked">
                <div class="card-content">
                  <table class="highlight responsive-table">
                    <div class="row">
                      <div class="col l9 s12 m12">
                        <h3>Renuncias registradas</h3>
                      </div>
                      <div class="col l3 s12 m12" id="numero"></div>
                      </div>
                    <thead>
                      <tr>
                        <th>ID</th>
                        <th>Proyecto</th>
                        <th>Estudiante</th>
                        <th>Fecha</th>
                      </tr>
                    </thead>

                    <tbody id="tBody">
                        <tr>
                          <td>
                          </td>
                          <td>
                          </td>
                          <td>
                          <div id="tableLoad" style="height: 50px; display: none;">
                              <div>
                              <img src="{{asset('images/loading.gif')}}"/>
                              </div>
                          </div>
                          </td>
                        </tr>
                    </tbody>
                  </table>

                  <form name="formAsignacion"style="display: none;">
                    {{csrf_field()}}
                    <input id="profesional" name="profesional_id" type="number">
                    <input id="proyecto" name="proyecto_id" type="number">
                  </form>

                  <div class="row">
                    <center>
                    <div class="col l12 m12 s12">
                      <ul class="pagination">
                      </ul>
                    </div>
                    </center>
                  </div>

                  <!--<div class="card-content">
                    <div class="row">
                      <div class="col l6 m6 s6">
                        <center>
                          <a class="waves-effect waves-blue btn" type="submit" id="submit" href="/" method="post">Asignar</a>
                        </center>
                      </div>
                      <div class="col l6 m6 s6">
                        <center>
                          <a class="waves-effect waves-blue btn col2" href="/gestorDatos">Cancelar</a>
                        </center>
                      </div>
                    </div>
                  </div>-->

                </div>
              </div>
            </div>
      </div>
      <script type="text/javascript" src="{{ asset('js/renuncias/renuncias.js') }}"></script>
@stop
