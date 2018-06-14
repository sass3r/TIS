@extends('app1')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  <link href="{{ asset('css/validaciones.css') }}" rel="stylesheet">
  <link href="{{ asset('css/jquery-ui.css') }}" rel="stylesheet">
@stop
@section('content')
  <div id="modal" class="modal">
    <div class="modal-content">
      <h4 id="titulo">Titulo</h4>
      <p id="mensaje">Mensaje</p>
    </div>
    <div class="modal-footer">
      <a href="#" class="modal-action modal-close waves-effect waves-green btn-flat">Aceptar</a>
    </div>
  </div>

	<div class="row">
    <div class="col l7 offset-l2 s12 m12">
        <div class="row"><br>
          <h2>&nbsp;&nbsp;&nbsp;Culminaci&oacute;n de proyecto</h2>
          <div class="input-field col s10 m10">
            <i class="material-icons prefix">search</i>
            <input id="idProy"  name="idProyecto" method="post" type="text" name="idProyecto" class="validate" data-length="200" required="Inserte el nombre del proyecto"/>
            <label for="idProy">Buscar proyecto</label>
            <!--o nombre del estudiante a buscar-->
          </div>
          <div class="col s2 m2">
            <a class="waves-effect col5 btn" id="botonBuscar">Buscar</a>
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
                          <!--<th>Estudiante</th>-->
                          <th>Asignar</th>
                      </tr>
                    </thead>

                    <tbody id="tBody"></tbody>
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
    <div class="col l3"><br>
      <ul id="slide-out sidenav-fixed" class="sidenav">
        <li><h3>Registrar culminaci&oacute;n</h3></li>
        <li><div class="divider"></div></li><br>
        <li><a>Proyecto</a></li>
        <li><ul id="proyecto">
          <li>Elija un proyecto de la lista</li>
        </ul></li>
        <br/>
        <li><a>Estudiante</a></li>
        <li><ul id="estudiante">
          <li>Elija un proyecto de la lista</li>
        </ul></li>
        <br/>
        <li><a>Tutor</a></li>
        <li><ul id="tutor">
          <li>Elija un proyecto de la lista</li>
        </ul></li>
        <br/>
        <li><a>Tribunal</a></li>
        <li><ul id="tribunal">
          <li>Elija un proyecto de la lista</li>
        </ul></li>
        <li><div class="divider"></div></li>
        <li class="row">
          <form class="col s12" name="formCulminacion">
            <div class="row">
              <div class="input-field col l12 m12 s12">
                {{csrf_field()}}
                <input type="number" id="proyId" name="idProyecto" style="display: none;">
                <input type="text" name="fechaDefensa" class="datepicker" id="datepicker">
                <label for="fechaDefensa">Fecha de defensa *</label>
                <p class="mensaje" id="mensaje-subarea">Fecha inv&aacute;lida</p>
              </div>
              <!--Registrar fecha del registro por debajo-->
            </div>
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
        </li>
      </ul>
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
  <script type="text/javascript" src="{{ asset('js/jquery-ui.js') }}"></script>
  <script type="text/javascript" src="{{ asset('js/proyectos/culminar.js') }}"></script>
@stop
