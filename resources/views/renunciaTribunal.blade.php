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
    <div class="col l7 s7 m7">
      <br>
          <div class="card horizontal grey lighten-5">
            <div class="card-stacked">
              <div class="card-content">
				  <div class="row">
					<div class="col l2 s2 m2"></div>
					  <div class="col l8 s8 m8">
					  <h1>Registrar Renuncia</h1>
					  <br/>
					  <p>Profesional: {{$nombreTribRenuncia->nombre}}  {{$nombreTribRenuncia->apellido_paterno}} {{$nombreTribRenuncia->apellido_materno}}</p>
					  <br/>
                      <form id="defaultForm">
                        <div class="row">
                        <div class="col l7 s7 m7">
						<p>
						  <input type="checkbox" class="filled-in" id="salud"/>
						  <label for="salud">Renuncia por motivo de salud</label>
						</p>
						<p>
						  <input type="checkbox" class="filled-in" id="viaje"/>
						  <label for="viaje">Renuncia por motivo de viaje</label>
						</p>
						<p>
						  <input type="checkbox" class="filled-in" id="sobrecarga"/>
						  <label for="sobrecarga">Renuncia por motivo de sobrecarga laboral</label>
						</p>
						<p>
						  <input type="checkbox" class="filled-in" id="otros"/>
						  <label for="otros">Renuncia por otros motivos</label>
                        </p>
                        <p class="mensaje" id="mensaje-opcion">Marque una opcion</p>
                        </div>
                        <div class="col l1 s1 m1">
                            <i class="material-icons cancel" id="verificar-opcion">cancel</i>
                        </div>
                        </div>
						<div class="row" id="entradaTexto" style="display: none;">
						  <div class="input-field col l11 m11 s11">
							<input id="motivoEntrada"  method="post" type="text" name="motivo" onchange="correccionEntrada()" minlength="5" class="validate">
							<label for="motivoEntrada" data-error="wrong">Especificar motivo</label>
                            <p class="mensaje" id="mensaje-otro">Ingrese un motivo de renuncia</p>
						  </div>
                          <div class="col l1 s1 m1">
                            <i class="material-icons cancel" id="verificar-entrada">cancel</i>
                          </div>
						</div>
				<br/>
                <div class="row">
                  
                  <div class="col l6 m6 s6">
                    <center>
                      <button class="waves-effect waves-blue btn" id="enviar-renuncia">Registrar</button>
                    </center>
                  </div>
                  
                  <div class="col l6 m6 s6">
                    <center>
                      <a class="waves-effect waves-blue btn" href="/gestorDatos">Cancelar</a><!--cambiar a /proyectos-->
                    </center>
                  </div>
                
                </div>
					  </form>
					  </div>
				  </div>
                <form name="formRenuncia" style="display: none;">
                    {{csrf_field()}}
                    <input id="profId" name="profesional_id" type="number">
                    <input id="proyId" name="proyecto_id" type="number">
					
                    <input id="motivo" name="motivo_texto" type="text">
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
                </div>--!>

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
<script type="text/javascript" src="{{ asset('js/tribunales/renunciar.js') }}"></script>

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
