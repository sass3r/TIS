@extends('app1')
@section('head')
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
            <table class="highlight responsive-table">
              <div class="row">
                <div class="col l9 s12 m12">
                  <h3>Profesionales habilitados</h3>
                </div>

                <!--<div class="col l3 s12 m12">
                  <div class="row">
                  <a href="#" data-activates="slide-out-r">
                  <h2>Ver detalles <i class="material-icons">chevron_right</i></h2>
                  </a>
                  </div>
                  </div>-->
              </div>
              <thead>
                <tr>
                  <th>ID profesional</th>
                  <th>Nombre</th>
                  <th>Areas</th>
                  <th>Nro. Proyectos</th>
                  <th>Asignar</th>
                </tr>
              </thead>
              <tbody id="tBody">
              </tbody>
              <tbody id="tablaOferta">
                <!--@foreach ($oferta as $profecional)
                  <tr>
                  <td>{{$profecional->id}}</td>
                  <td>{{ $profecional->nombre . " " . $profecional->apellido_paterno . " " . $profecional->apellido_materno}}</td>
                  <td>
                  <button class="asigna btn" profId={{$profecional->id}} proyId={{$idProy}} profNombre={{$profecional->apellido_paterno."_".$profecional->apellido_materno."_".$profecional->nombre}}>Asignar</button>
                  </td>
                  </tr>
                  @endforeach-->

              </tbody>
              <!--tbody>
                <td>
                <h2>Orden Alfabetico</h2>
                </td>
                @foreach ($oferta2 as $profecional)
                <tr>
                <td>{{$profecional->id}}</td>
                <td>{{ $profecional->nombre . " " . $profecional->apellido_paterno . " " . $profecional->apellido_materno}}</td>
                <td>
                <button class="asigna btn" profId={{$profecional->id}} proyId={{$idProy}} profNombre={{$profecional->apellido_paterno."_".$profecional->apellido_materno."_".$profecional->nombre}}>Asignar</button>
                </td>
                </tr>
                @endforeach

                </tbody-->
            </table>

            <form name="formAsignacion"style="display: none;">
              {{csrf_field()}}
              <input id="tribunalform" name="tribunal_final" type="text">
              <input id="proyecto" name="proyecto_id" type="number">
            </form>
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

            <div class="row">
              <center>
                <div class="col l12 m12 s12">
                  <ul class="pagination">
                    <!--li class="disabled"><a href="#!"><i class="material-icons">chevron_left</i></a></li-->
                    <!--{!! $oferta2->render() !!}-->
                    <!--li class="active"><a href="#!">1</a></li>
                      <li class="waves-effect"><a href="#!">2</a></li>
                      <li class="waves-effect"><a href="#!">3</a></li-->
                      <!--<li class="waves-effect"><a href="#!">4</a></li>
                        <li class="waves-effect"><a href="#!">5</a></li>-->
                        <!--li class="waves-effect"><a href="#!"><i class="material-icons">chevron_right</i></a></li-->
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
              </div>--!>

              </div>
              </div>
              </div>
              </div>


              <!--<ul id="slide-out-r" class="side-nav fixed right">-->
              <div class="col l4 s3 m3">
                <ul id="slide-out-r" class="side-nav fixed">
                  <li>
                    <div class="container"><br>
                      <h3>Proyecto a designar:</h3>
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

                  <li><div class="divider"></div></li><br>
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
                        <h6>Tribunal Asignado</h6>
                        <div class=".tribunales">
                          @foreach ($nombresTribunal as $nombreTribunal)
                          <div>
                            <p class="tribunalMember" idprof={{$nombreTribunal->id}}> {{$nombreTribunal->nombre}} {{$nombreTribunal->apellido_paterno}} {{$nombreTribunal->apellido_materno}}</p>
                          </div>
                          @endforeach
                        </div>
                      </div>
                      <div class="container" id="tribunal">
                        <button type="button" id="botonEnviar" name="button" class="btn" onclick="subirFormulario()">Registrar</button>
                      </div>
                    </li>

                    <li><div class="divider"></div></li><br>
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
</div>
<script type="text/javascript" src="{{ asset('js/tribunales/profesionales.js') }}"></script>
<!--<script>
  $(document).ready(function(){
    // Initialize collapse button
    $(".button-collapse").sideNav();

// Initialize collapsible (uncomment the line below if you use the dropdown variation)
//$('.collapsible').collapsible();
    $('.button-collapse').sideNav({
    menuWidth: 300, // Default is 300
        edge: 'right', // Choose the horizontal origin
        closeOnClick: true, // Closes side-nav on <a> clicks, useful for Angular/Meteor
        draggable: true, // Choose whether you can drag to open on touch screens,
        onOpen: function(el) { /* Do Stuff* / }, // A function to be called when sideNav is opened*/
        onClose: function(el) { /* Do Stuff* / }, // A function to be called when sideNav is closed*/
      }
    );

// Show sideNav
    $('.button-collapse').sideNav('show');
// Hide sideNav
    $('.button-collapse').sideNav('hide');
// Destroy sideNav
    $('.button-collapse').sideNav('destroy');

  });
</script>
<script>
  var activada;
var desactivada;
$(function() {
    activada=$("[data-activates=slide-out-l]").sideNav();
    desactivada=$("[data-activates=slide-out-r]").sideNav({
    edge: 'right'
    });
  });
</script>-->
@stop
