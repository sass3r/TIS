@extends('app')
@section('head')
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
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
    <div class="col l6 offset-l3 s12 m12"><br>
      <div class="card grey lighten-5">
        <div class="card-content">
          <div class="container"> 
            <br>
            <h2>Registrar culminaci&oacute;n de proyecto</h2>
            <!--p>* Campos requeridos</p-->
              <div class="row">
                <form class="col l11 m12 s12" name="form-CulmProy" id="form-CulmProy" method="post" autocomplete="on" action="{{ url('proyectos/culminar') }}">
                  {{csrf_field()}}

                  <div class="row">
                    <div class="input-field col l9 m12 s12">
                      <i class="material-icons prefix">search</i>
                      <input id="idProy"  name="idProyecto" method="post" type="text" name="idProyecto" class="validate" data-length="100"/>
                      <label for="idProy">Proyecto *</label>
                      <p class="mensaje" id="msjInvalido">Ingrese un nombre v&aacute;lido</p>
                      <p class="mensaje" id="msjVacio"></p>
                      <p class="mensaje" id="msjNoEncontrado"></p>
                    </div>
                    
                    <div class="col l2   s2 m2">
                      <a class="waves-effect col5 btn" id="botonBuscar">Buscar</a>
                    </div>
                    
                  </div>

                  <div class="row">
                    <div class="input-field col l12 m12 s12">
                      <input type="text" name="fechaDefensa" id="fechaDefensa" class="datepicker">
                      <label for="fechaDefensa">Fecha de defensa *</label>
                    </div>
                    <!--Registrar fecha del registro por debajo-->
                  </div><br><br>
                  
                  <div class="row">
                    <div class="col l6 m6 s6">
                      <center>
                        <a class="waves-effect waves-blue btn" id="submit-culminacion">Registrar</a>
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

              </div>
          </div> 
        </div>      
      </div>
    </div>
  </div>

  <!--<script type="text/javascript" src="{{ asset('js/proyectos/culminar.js') }}"></script>-->
  <script type="text/javascript" src="js/jquery.js"></script>      
  <script>
      var calendario = document.querySelectorAll('.datepicker');
      M.Datepicker.init(calendario, {
        format: 'dd-mm-yy',
        i18n:{
          meses ['Enero','Febrero','Marzo', 'Abril','Mayo','Junio','Julio', 'Agosto', 'Septiembre', 'Octubre','Noviembre', 'Diciembre'],
          weekdaysAbbrev  ['D','L','M','M','J','V','S'] 
        },
        autoClose: true,
      });
    
  </script>

@stop