@extends('app1')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  <link href="{{ asset('css/autocompletado.css') }}" rel="stylesheet">
@stop
@section('content')

  <div id="modal" class="modal">
    <div class="modal-content">
      <h4 id="titulo">Titulo</h4>
      <p id="mensaje">Mensaje</p>
    </div>
    <div class="modal-footer">
      <a href="#" class="modal-action modal-close waves-effect btn-flat">Aceptar</a>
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
      <div class="col l7">
        {{csrf_field()}}<br><br>
        <h2>Registrar Renuncia de Tribunal</h2>

  	    <div class="row">
  	      <div class="input-field col l12 s12 m12">
  	        <i class="material-icons prefix">search</i>
  	        <input type="text" name="profesional" id="idProf" class="autocomplete" onkeydown="queryProfesional()" onchange="setProfesional()" autocomplete="off">
  	        <label for="autocomplete-profesional">Buscar profesional</label>
  	        <input id="id_profesional" type="number" name="profesional_id" style="display: none;"/>
  	      </div>
  	    </div>

        <div class="card horizontal grey lighten-5">
          <div class="card-stacked">
            <div class="card-content">             
              <div class="row">
                <h3>Proyectos asignados</h3>
                <table class="highlight responsive-table">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Proyecto</th>
                      <!--<th>Periodo</th>-->
                      <th>Renuncia</th>
                    </tr>
                  </thead>
                  <!--carlos considera js/tribunales/proyectos.js para ver como se agrega el boton-->
                  <tbody id="tBody">
                    <!--<td></td>
                    <td></td>
                    <td></td>
                    <td><a href="#" data-target="slide-out" class="sidenav-trigger btn">Renunciar<i class="material-icons">chevron_right</i></a></td>-->
                  </tbody>
                </table>
              </div> 

              <form name="formAsignacion" style="display: none;">
                {{csrf_field()}}
                <input id="profesional" name="profesional_id" type="number">
                <input id="proyecto" name="proyecto_id" type="number">
              </form>

              <div class="row">
                <center>
                  <div class="col l12 m12 s12">
                    <ul class="pagination">
                      <li class="disabled"><a href="#!"><i class="material-icons">chevron_left</i></a></li>
                      <li class="active"><a href="#!">1</a></li>
                      <li class="waves-effect"><a href="#!">2</a></li>
                      <li class="waves-effect"><a href="#!">3</a></li>
                      <!--<li class="waves-effect"><a href="#!">4</a></li>
                      <li class="waves-effect"><a href="#!">5</a></li>-->
                      <li class="waves-effect"><a href="#!"><i class="material-icons">chevron_right</i></a></li>
                    </ul>
                  </div>
                </center>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
<script type="text/javascript" src="{{ asset('js/proyectos/registrarRenuncia.js')}}"></script>
@stop
