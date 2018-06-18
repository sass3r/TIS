@extends('app')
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
    <a href="#" id="modalAccion" class="modal-action modal-close waves-effect btn-flat">Aceptar</a>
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
    <div class="col l6 s6 m6">
      <br>
      <div class="card horizontal grey lighten-5">
        <div class="card-stacked">
          <div class="card-content">
            <div class="row">
              <div class="col l4 s4 m4"></div>
              <div class="col l8 s8 m8">
                <h1>Culminar Proyecto</h1>
                <br/>
                <form id="culminacionForm" name="formCulminacion">
                  {{csrf_field()}}
                  <div class="row">
                    <div class="input-field col l9 m9 s9">
                      <input type="number" id="proyId" name="idProyecto" style="display: none;">
                      <input type="text" name="fechaDefensa" class="datepicker validate" id="datepicker" required>
                      <label for="fechaDefensa">Fecha de defensa *</label>
                      <p class="mensaje" id="mensaje-subarea">Fecha inv&aacute;lida</p>
                    </div>
                  </div>
                  <br/>
                  <div class="row">  
                    <div class="col l6 m6 s6">
                      <button class="waves-effect waves-blue btn" id="enviar-culminacion">Registrar</button>
                    </div> 
                    <div class="col l6 m6 s6">
                      <a class="waves-effect waves-blue btn" href="/gestorDatos">Cancelar</a><!--cambiar a /proyectos-->
                    </div>
                  </div>
                </form>
                <!--/div>
                  </div-->
            </div>
          </div>
        </div>
      </div>


      <div class="col l3 s3 m3">

        <!--<ul id="slide-out-r" class="side-nav fixed right">-->
        <ul id="slide-out-r" class="side-nav fixed right">
          <li>
            <div class="container">
              <h3>Proyecto:</h3>
              <p>{{ $nombreProy->titulo }}</p>
            </div>
          </li>

          <li><div class="divider"></div></li>
          <br><!--hr-->
          <li>
            <div class="container">
              <h3>Areas de pertinencia:</h3>
              <ul>
                @foreach ($nombreAreas as $nombre)
                <li>{{$nombre->indice}}</li>
                @endforeach
              </ul>
            </div>
          </li>

          <li><div class="divider"></div></li>
          <br><!--hr-->

          <li>
            <div class="container">
              <h6>Estudiante(s):</h6>
              <div class=nav-div>
                <p id="estudiante">{{ $nombreEstudiante->nombre }} {{ $nombreEstudiante->apellido_paterno }} {{ $nombreEstudiante->apellido_materno }}</p>
              </div>
            </div>
          </li>

          <li><div class="divider"></div></li>

          <li>
            <div class="container">
              <h6>Tutor(es):</h6>
              <p id="tutor">{{ $nombreTutor->nombre . " " . $nombreTutor->apellido_paterno . " " . $nombreTutor->apellido_materno }}</p>
            </div>
          </li>
          <!--<li>
            <div class="container">
            <article>*Los tutores no estan habilitados para la designaci&oacute;n de tribunal</article>
            </div>
            </li>-->

            <li><div class="divider"></div></li>

            <li>
              <div class="container" id="tribunal">
                <br>
                <h6>Tribunal Asignado</h6>
                <div class=".tribunales">
                  @foreach ($nombresTribunal as $nombreTribunal)
                  <div>
                    <p class="tribunalMember" idprof={{$nombreTribunal->id}}> {{$nombreTribunal->nombre}} {{$nombreTribunal->apellido_paterno}} {{$nombreTribunal->apellido_materno}}</p>
                  </div>
                  @endforeach
                </div>
              </div>
            </li>



            <li><div class="divider"></div></li>
            <br>
            <li>
              <div class="container" >
                <h6>Proyectos sin asignaci&oacute;n:</h6>
              </div>
            </li>

            <!--<li><div class="divider"></div></li>
              <li><br>
              <div class="container">
              <a href="profPropuestos"><i class="material-icons">chevron_left</i></a>
              </div>
              </li>-->

        </ul>
      </div>
    </div>
  </div>
</div>
</div>

<script type="text/javascript" src="{{ asset('js/moment.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/jquery-ui.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/proyectos/registrarCulminacion.js') }}"></script>
@stop
