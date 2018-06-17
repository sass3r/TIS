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
      <a href="#" class="modal-action modal-close waves-effect waves-green btn-flat">Aceptar</a>
    </div>
  </div>

	<div class="row">
    <div class="col l7 offset-l2 s12 m12">
        <div class="row"><br>
          <h2>&nbsp;&nbsp;&nbsp;Culminaci&oacute;n de proyecto</h2>
          <div class="input-field col s10 m10">
            <i class="material-icons prefix">search</i>
            <input id="idProy"  name="idProyecto" method="post" type="text" name="idProyecto" class="validate" required="Ingrese el nombre del proyecto"/>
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
                          <th>Culminar</th>
                          <th></th>
                          <th></th>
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
                </div>

                <div class="row">
                  <div class="col l12 s12 m12">
                    <ul class="pagination">
                    </ul>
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
<script type="text/javascript" src="{{ asset('js/proyectos/culminar.js') }}"></script>
@stop
