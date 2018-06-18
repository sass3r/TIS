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
    <a href="/profesionales/registrarRenuncia" class="modal-action modal-close waves-effect btn-flat">Aceptar</a>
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
        <div class="input-field col l11 s11 m11">
          <i class="material-icons prefix">search</i>
          <input type="text" name="profesional" id="idProf" class="autocomplete validate" onkeyup="queryProfesional()" onchange="setProfesional()" autocomplete="off" required>
          <label for="autocomplete-profesional">Buscar profesional</label>
          <input id="id_profesional" type="number" name="profesional_id" style="display: none;"/>
          <p class="mensaje" id="mensaje-profesional">Ingrese un nombre de profesional v&aacute;lido</p>
        </div>
        <div class="col s1">
          <i class="material-icons cancel" id="verificar-profesional">cancel</i>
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
                    <th>Renuncia</th>
                  </tr>
                </thead>
                <!--carlos considera js/tribunales/proyectos.js para ver como se agrega el boton-->
                <tbody id="tBody">
                </tbody>
              </table>
            </div> 

            <form name="formAsignacion" style="display: none;">
              {{csrf_field()}}
              <input id="profesional" name="profesional_id" type="number">
              <input id="proyecto" name="proyecto_id" type="number">
            </form>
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
              <center>
                <div class="col l12 m12 s12">
                  <ul class="pagination">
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
<script type="text/javascript" src="{{ asset('js/proyectos/registrarRenuncia.js')}}"></script>
@stop
