@extends('app1')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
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
        <h2>Proyectos asignados a profesional</h2>

  	    <div class="row">
  	      <div class="input-field col l9 s10 m10">
  	        <i class="material-icons prefix">search</i>
  	        <input type="text" name="profesional" id="idProf" class="autocomplete" onkeydown="queryProfesional()" onchange="correccionProfesional()" autocomplete="off">
  	        <label for="autocomplete-profesional">Buscar profesional</label>
  	        <input id="id_profesional" type="number" name="profesional_id" style="display: none;"/>
  	      </div>
  	      <div class="col s2 m2">
  	        <a class="waves-effect col5 btn" id="botonBuscar">Buscar</a>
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
                      <th>ID proyecto</th>
                      <th>Proyecto</th>
                      <th>Periodo</th>
                      <th>Renuncia</th>
                    </tr>
                  </thead>
                  <!--carlos considera js/tribunales/proyectos.js para ver como se agrega el boton-->
                  <tbody id="tBody">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><a href="#" data-target="slide-out" class="sidenav-trigger btn">Renunciar<i class="material-icons">chevron_right</i></a></td>
                  </tbody>
                </table>
              </div> 

              <form name="formAsignacion"style="display: none;">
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
          <li><h3>Registrar renuncia</h3></li>
          <li><div class="divider"></div></li><br>
          <li><a href="#!">Profesional</a></li>
          <li>$nombProf</li><br>
          <li><a href="#!">Proyecto</a></li>
          <li>Elija un proyecto de la lista</li><br>
          <li><div class="divider"></div></li><br>
          <!--toAssignTrib-->
          <!--li><a href="#!">&Aacute;reas</a></li>
          <li>$listaAreas</li-->
          <li class="row">
          {{csrf_field()}}
            <form class="col s12">
              <select id="option" onchange="cambio();correccionSelect()">
                <option value="" disabled selected><a>Motivo de renuncia</a></option>
                <option value="motivo1"><a>Academico</a></option>
                <option value="motivo2"><a>motivo2</a></option>
                <option value="motivo3"><a>motivo3</a></option>
              </select>
              <!--<p class="mensaje" id="mensaje-categoria">Seleccione una categoría de migración</p>-->
                <!--<div class="col s1 m1">
                <i class="material-icons check" id="verificar-categoria">check</i>
              </div>-->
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
          </li>
        </ul>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript" src="{{ asset('js/proyectos/proyectos.js')}}"></script>
<script>
  // Initialize collapsible (uncomment the lines below if you use the dropdown variation)
  // var collapsibleElem = document.querySelector('.collapsible');
  // var collapsibleInstance = M.Collapsible.init(collapsibleElem, options);
  // Or with jQuery

  $(document).ready(function(){
    $('.sidenav').sidenav();
    // Initialize collapse button
    //$(".button-collapse").sideNav();
    // Initialize collapsible (uncomment the line below if you use the dropdown variation)
    //$('.collapsible').collapsible();     

    $('.button-collapse').sideNav({
        menuWidth: 300, // Default is 240
        edge: 'leftt', // Choose the horizontal origin
        closeOnClick: true // Closes side-nav on <a> clicks, useful for Angular/Meteor
        draggable : true,
        preventScrolling: true
        
      }
    );      
    // Show sideNav
    $('.button-collapse').sideNav('show');
    // Hide sideNav
    $('.button-collapse').sideNav('hide');
  });
</script>
<script>
  $(document).ready(function(){
    $('select').material_select();
  });
</script>
@stop
