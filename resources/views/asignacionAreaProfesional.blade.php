@extends('app')
@section('head')
<link href="{{ asset('css/validaciones.css') }}" rel="stylesheet">
@stop
@section('content')
  <div id="modal" class="modal">
    <div class="modal-content">
      <h4 id="titulo">Titulo</h4>
      <p id="mensaje">Mensaje</p>
    </div>
    <div class="modal-footer">
      <a href="/profesionales/asignar-area" class="modal-action modal-close waves-effect waves-green btn-flat">Aceptar</a>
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

  <div class="row">
    <div class="col l6 offset-l3  s12 m12">
      <br><br><br><br>
      <div class="card">
        <div class="card-content grey lighten-4">
          <div class="container">
          <br><br>
            <h5>Asignar &aacute;rea a profesional</h5><br>
            <form class="form" id="form-asignar" name="form-asignacion"  method="post" action="{{ url('profesionales/asignar-area') }}" enctype="multipart/form-data">

              {{csrf_field()}}
		          <div class="row">
			          <div class="col s12">
                          <div class="row">
                            <div class="input-field col s11">
                              <i class="material-icons prefix">search</i>
                              <input type="text" name="profesional" id="autocomplete-profesional" onKeyDown="queryProfesional()" onchange="correccionProfesional()" class="autocomplete" autocomplete="off">
                              <label for="autocomplete-profesional">Buscar profesional</label>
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
  			        <div class="col s12">
  			          <div class="row">
  			            <div class="input-field col s11">
  			              <i class="material-icons prefix">search</i>
  			              <input type="text" name="area" id="autocomplete-area" onKeyDown="queryArea()" onchange="correccionArea()" class="autocomplete" autocomplete="off">
  			              <label for="autocomplete-area">Buscar &aacute;rea</label>
                          <p class="mensaje" id="mensaje-area">Ingrese un nombre de area valida</p>
  			              <input id="id_area" type="number" name="area_id" style="display: none;"/>
  			            </div>
                        <div class="col s1">
                          <i class="material-icons cancel" id="verificar-area">cancel</i> 
                        </div>
  			          </div>
            		</div>
  		        </div>
              
              <div class="row">
                <div class="card-content">
                  <div class="col l6 m6 s6">
                    <center>
                      <a class="waves-effect waves-blue btn" type="submit" id="submit"  method="post">Asignar</a>
                    </center>
                  </div>
                  <div class="col l6 m6 s6">
                    <center>
                      <a class="waves-effect waves-blue btn col2" href="/gestorDatos">Cancelar</a>
                    </center>
                  </div>
                </div>    
              </div> 
            </form>
          </div>
        </div>
        </div>
        <br><br><br><br><br>
        </div>
      </div>
    </div>
  </div>

  <script type="text/javascript" src="{{ asset('js/profesionales/events.js') }}"></script>
@stop
