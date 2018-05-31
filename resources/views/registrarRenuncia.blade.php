@extends('app')
@section('head')
  <link href="{{ asset('css/validaciones.css') }}" rel="stylesheet">
@stop
@section('content')

<!--<div id="modal" class="modal">
    <div class="modal-content">
      <h4 id="titulo">Titulo</h4>
      <p id="mensaje">Mensaje</p>
    </div>
    <div class="modal-footer">
      <a href="/areas/registrar" class="modal-action modal-close waves-effect btn">Aceptar</a>
    </div>
  </div>

  <div id="block-div" style="height: 50px; display: none;">
      <div>
      <img src="{{asset('images/spin.png')}}" style="animation: fa-spin 1s infinite steps(12);"/>
      </div>
      <div>
      <strong>Cargando...</strong> 
      </div>
  </div>-->
  
  <div class="row">
    <div class="col l5 offset-l3 s12 m12"><br>
      <div class="card grey lighten-5">
        <div class="card-content">
          <div class="container"> 
            <br>
            <h2>Registrar renuncia</h2>
            <!--p>* Campos requeridos</p-->
              <div class="row">

                <form class="col m12 s12" name="form-prof" id="form-prof" method="post" autocomplete="on" action="{{ url('profesionales/renunciar') }}">
                  
                  {{csrf_field()}}
                  
                  <div class="row">
                    <div class="input-field col l12 m12 s12">
                      <i class="material-icons prefix">search</i>
                      <input id="idProy"  name="idProyecto" method="post" type="text" name="idProyecto" class="validate" data-length="100"/>
                      <label for="idProy">Proyecto *</label>
                    </div>
                    <!--
                    <div class="col s2 m2">
                      <a class="waves-effect col5 btn" id="botonBuscar">Buscar</a>
                    </div>
                    -->
                  </div>

                  <div class="row">
                    <div class="col s12">
                      <div class="row">
                        <div class="input-field col l12 m12 s12">
                          <i class="material-icons prefix">search</i>
                          <input type="text" name="profesional" id="autocomplete-profesional" onKeyDown="queryProfesional()" onchange="correccionProfesional()" class="autocomplete" autocomplete="off">
                          <label for="autocomplete-profesional">Profesional *</label>
                           <!--<i class="material-icons">add</i>-->
                          <p class="mensaje" id="mensaje-profesional">Ingrese un nombre de profesional valido</p>
                          <input id="id_profesional" type="number" name="profesional_id" style="display: none;"/>
                        </div>
                        <div class="col s1">
                          <i class="material-icons cancel" id="verificar-profesional">cancel</i> 
                        </div>
                      </div>
                    </div>
                  </div>
    
                  <div class="row">
                    <div class="input-field col l12 m12 s12">
                      <textarea id="textarea1" class="materialize-textarea" name="perfil"></textarea>
                      <label for="textarea1">Motivo *</label>
                       <p class="mensaje" id="msjVacio">El campo es obligatorio</p>
                    </div>
                    <div class="col s1">
                          <i class="material-icons cancel" id="verificar-motivo-">cancel</i> 
                    </div>
                  </div>

                  <div class="row">
                    <div class="col l6 m6 s6">
                      <center>
                        <a class="waves-effect waves-blue btn" id="submit-renuncia">Registrar</a>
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
    </div>
    
    <nav> <!-- navbar content here  --> </nav>
      <ul id="slide-out" class="sidenav">
        <li>
          <div class="user-view">
            <div class="background">
              <img src="images/office.jpg">
            </div>
            <a href="#user"><img class="circle" src="images/yuna.jpg"></a>
            <a href="#name"><span class="white-text name">John Doe</span></a>
            <a href="#email"><span class="white-text email">jdandturk@gmail.com</span></a>
          </div>
        </li>
        <li><a href="#!"><i class="material-icons">cloud</i>First Link With Icon</a></li>
        <li><a href="#!">Second Link</a></li>
        <li><div class="divider"></div></li>
        <li><a class="subheader">Subheader</a></li>
        <li><a class="waves-effect" href="#!">Third Link With Waves</a></li>
      </ul>
    <a href="#" data-target="slide-out" class="sidenav-trigger"><i class="material-icons">menu</i></a>
  </div>
  
  <!--<script type="text/javascript" src="{{ asset('js/profesionales/renunciar.js') }}"></script>-->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
    var elems = document.querySelectorAll('.autocomplete');
    var instances = M.Autocomplete.init(elems, options);
  });

  // Or with jQuery
  $(document).ready(function(){
    $('input.autocomplete').autocomplete({
      data: {
        "Apple": null,
      },
    });
  });
  </script>

<!--sidenav-->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
    var elems = document.querySelectorAll('.sidenav');
    var instances = M.Sidenav.init(elems, options);
    });

    // Initialize collapsible (uncomment the lines below if you use the dropdown variation)
    // var collapsibleElem = document.querySelector('.collapsible');
    // var collapsibleInstance = M.Collapsible.init(collapsibleElem, options);
    // Or with jQuery

    $(document).ready(function(){
      $('.sidenav').sidenav();
    });

  </script>

@stop
