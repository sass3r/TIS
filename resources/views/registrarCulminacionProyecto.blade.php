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

  <div class="main">
    <div class="row">
      <div class="col l2"></div>
      <div class="col l7">
        {{csrf_field()}}<br><br>
        <h2>Registrar culminaci&oacute;n de proyecto</h2>
        <!--<div class="row">
          <div class="input-field col l9 s10 m10">
            <i class="material-icons prefix">search</i>
            <input type="text" name="profesional" id="idProf" class="autocomplete" onkeydown="queryProfesional()" onchange="correccionProfesional()" autocomplete="off">
            <label for="autocomplete-profesional">Buscar profesional</label>
            <input id="id_profesional" type="number" name="profesional_id" style="display: none;"/>
          </div>
          <div class="col s2 m2">
            <a class="waves-effect col5 btn" id="botonBuscar">Buscar</a>
          </div>
        </div>-->

        <div class="card horizontal grey lighten-5">
          <div class="card-stacked">
            <div class="card-content">             
              <div class="row">
                <h3>Proyectos registrados</h3>
                <table class="highlight responsive-table">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Proyecto</th>
                      <th>Culminaci&oacute;n</th>
                    </tr>
                  </thead>
                  <tbody id="tBody">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><a href="#" data-target="slide-out" class="sidenav-trigger btn">Detalles<i class="material-icons">chevron_right</i></a></td>
                  </tbody>
                </table>
              </div> 

              <form name="formCulminacion" style="display: none;">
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

      <div class="col l3"><br>
        <ul id="slide-out sidenav-fixed" class="sidenav">
          <li><h3>Registrar culminaci&oacute;n</h3></li>
          <li><div class="divider"></div></li><br>
          <li><a href="#!">Proyecto</a></li>
          <li>Elija un proyecto de la lista</li><br>
          <li><a href="#!">Estudiante</a></li>
          <li>Elija un proyecto de la lista</li><br>
          <li><a href="#!">Tutor(es)</a></li>
          <li>Elija un proyecto de la lista</li><br>
          <li><a href="#!">Tribunales</a></li>
          <li>Elija un proyecto de la lista</li><br>
          <li><div class="divider"></div></li>
          <li class="row">
          {{csrf_field()}}
            <form class="col s12">
              <div class="row">
                <div class="input-field col l12 m12 s12">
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
  </div>
</div>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script type="text/javascript" src="{{ asset('js/proyectos/culminar.js') }}"></script>
@stop

<!--<div class="row">
    <div class="col l6 offset-l3 s12 m12"><br><br>
      <h2>Registrar culminaci&oacute;n de proyecto</h2>
      <div class="card grey lighten-5">
        <div class="card-content">
          <div class="container">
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
                          <i class="material-icons">add</i>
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
                    <div class="col l6 m6 s6">
                      <center>
                        <a class="waves-effect waves-blue btn" id="enviar-culminacion">Registrar</a>
                      </center>
                    </div>
                    <div class="col l6 m6 s6">
                      <center>
                        <a class="waves-effect waves-blue btn" href="/gestorDatos">Cancelar</a>
                      </center>
                    </div>
                  </div>
                </form>
              </div>
          </div>
        </div>
      </div>
    </div>
  </div>-->

