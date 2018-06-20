@extends('app1')
@section('head')
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
<link href="{{ asset('css/validaciones.css') }}" rel="stylesheet">
@stop
@section('content')
<div id="modal" class="modal">
  <div class="modal-content">
    <h4 id="titulo">Titulo</h4>
    <p id="mensaje">Mensaje</p>
  </div>
  <div class="modal-footer">
    <a href="/asigTribunal" class="modal-action modal-close waves-effect waves-green btn-flat">Aceptar</a>
  </div>
</div>

<div class="row">
  <div class="col l8 offset-l2 s12 m12">
    <div class="row"><br>
      <h2>&nbsp;&nbsp;&nbsp;Asignaci&oacute;n de tribunal</h2>
      <div class="input-field col s10 m10">
        <i class="material-icons prefix">search</i>
        <input id="idProy"  name="idProyecto" method="post" type="text" name="idProyecto" class="validate" required="Inserte el nombre del proyecto"/>
        <label for="idProy">Buscar proyecto</label>
        <!--o nombre del estudiante a buscar-->
        <p class="mensaje" id="mensaje-proyecto">Ingrese un nombre de proyecto v&aacute;lido</p>
      </div>
      <div class="col s2 m2">
        <a class="waves-effect col5 btn" id="botonBuscar">Buscar</a>
      </div>
      <div class="col s4 m4">
                        <p>Criterios de busqueda:</p>
						<p>
						  <input type="radio" class="filled-in" id="buscarProy"/>
						  <label for="buscarProy">Buscar por proyecto</label
						</p>
						<p>
						  <input type="radio" class="filled-in" id="buscarEst"/>
						  <label for="buscarEst">Buscar por estudiante</label>
						</p>
      </div>

      <div class="col s12 m12">
        <div class="card horizontal grey lighten-5">
          <div class="card-stacked">
            <div class="card-content s12 m12">
              <h3>Proyectos encontrados</h3>
              <table class="highlight responsive-table" id="tablaProyectos">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Proyecto</th>
                    <th>Estudiante</th>
                    <th>Asignar</th>
                  </tr>
                </thead>
                <tbody id="tBody">
                </tbody>
              </table>
            </div>
            <div>
              <table>
                <tr id="plantillaCarga">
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
              </table>
            </div>

            <div class="row">
              <div class="col l12 s12 m12">
                <ul class="pagination">
                  <!--<li class="disabled"><a href="#!"><i class="material-icons">chevron_left</i></a></li>-->
                  <!--<li class="active"><a href="#!">1</a></li>
                    <li class="waves-effect"><a href="#!">2</a></li>
                    <li class="waves-effect"><a href="#!">3</a></li>-->
                    <!--<li class="waves-effect"><a href="#!">4</a></li>
                      <li class="waves-effect"><a href="#!">5</a></li>-->
                      <!--<li class="waves-effect"><a href="#!"><i class="material-icons">chevron_right</i></a></li>-->
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--div class="fixed-action-btn">
  <a class="btn-floating btn-large red">Subir
  <i class="large material-icons">mode_edit</i>
  </a>
  <ul>
  <li><a class="btn-floating red"><i class="material-icons">insert_chart</i></a></li>
  <li><a class="btn-floating yellow darken-1"><i class="material-icons">format_quote</i></a></li>
  <li><a class="btn-floating green"><i class="material-icons">publish</i></a></li>
  <li><a class="btn-floating blue"><i class="material-icons">attach_file</i></a></li>
  </ul>
  </div-->
<script type="text/javascript" src="{{ asset('js/tribunales/proyectos.js') }}"></script>
@stop
