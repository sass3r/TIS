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
    <a href="#" id="aceptarHref" class="modal-action modal-close waves-effect btn-flat">Aceptar</a>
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
    <div class="col l3"></div>
    <div class="col l8 s8 m8">
      {{csrf_field()}}<br><br>
      <h2>Profesionales propuestos</h2>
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

      <div class="card horizontal grey lighten-5">
        <div class="card-stacked">
          <div class="card-content">
            <table class="highlight">
              <div class="row">
                <div class="col l9 s12 m12">
                  <h3>Profesionales habilitados</h3>
                </div>
              </div>
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Profesional</th>
                  <th>&Aacute;reas de pertinencia</th>
                  <th>Proyectos asignados</th>
                  <th>Asignar</th>
                </tr>
              </thead>
              <tbody id="tBody"></tbody>
              <tbody id="tablaOferta"></tbody>

              <form name="formAsignacion">
                {{csrf_field()}}
                <input id="tribunalform" style="display: none;" name="tribunal_final" type="text">
                <input id="proyecto" style="display: none;" name="proyecto_id" type="number">
              </form>
              <table>
                <tr id="plantillaCarga">
                  <td></td>
                  <td></td>
                  <td>
                    <div id="tableLoad" style="height: 50px; display: none;">
                      <div>
                        <img src="{{asset('images/loading.gif')}}"/>
                      </div>
                    </div>
                  </td>
                </tr>
              </table>
            </table>
        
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

    <div class="col l4 m4 s4">
      <ul id="slide-out-r" class="side-nav fixed">
        <li>
          <div class="container"><br>
            <b><h3>Proyecto a designar:</h3></b>
            <p>{{ $nombreProy->titulo }}</p>
          </div>
        </li>
        <li><div class="divider"></div></li><br>
        <li>
          <div class="container">
            <b><h6>&Aacute;reas de pertinencia:</h6></b>
            <ul>
              @foreach ($nombreAreas as $nombre)
                <li>{{$nombre->indice}}</li>
              @endforeach
            </ul>
          </div>
        </li>

        <li><div class="divider"></div></li><br>
        <li>
          <div class="container">
            <b><h6>Estudiante:</h6></b>
            <div class=nav-div>
              <p id="estudiante">{{ $nombreEstudiante->nombre }} {{ $nombreEstudiante->apellido_paterno }} {{ $nombreEstudiante->apellido_materno }}</p>
            </div>
          </div>
        </li>

        <li><div class="divider"></div></li>

        <li>
          <div class="container">
            <b><h6>Tutor(es):</h6></b>
            <p id="tutor">{{ $nombreTutor->nombre . " " . $nombreTutor->apellido_paterno . " " . $nombreTutor->apellido_materno }}</p>
          </div>
        </li>
        
        <li><div class="divider"></div></li>

        <li>
          <div class="container" id="tribunal">
            <b><h6>Tribunal asignado</h6></b>
            <div class=".tribunales">
              @foreach ($nombresTribunal as $nombreTribunal)
                <div>
                  <p class="tribunalMember" idprof={{$nombreTribunal->id}}> {{$nombreTribunal->nombre}} {{$nombreTribunal->apellido_paterno}} {{$nombreTribunal->apellido_materno}}</p>
                </div>
              @endforeach
            </div>
          </div>
          <div class="container" id="tribunal">
            <button type="button" id="botonEnviar" name="button" class="btn" onclick="subirFormulario()">Registrar
            </button>
          </div>
        </li>

          <!--<li><div class="divider"></div></li><br>
          <li>
            <div class="container" >
              <h6>Proyectos sin asignaci&oacute;n:</h6>
            </div>
          </li>-->
      </ul>
    </div>
  </div>
</div>
<script type="text/javascript" src="{{ asset('js/tribunales/profesionales.js') }}"></script>
@stop
