@extends('app')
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
      <a href="/areas/registrar" class="modal-action modal-close waves-effect btn">Aceptar</a>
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
    <br>
    <div class="row">
      <div class="col l6 offset-l3 m12 s12">
        <div class="card">
          <div class="card-content grey lighten-5">
            <div class="container">
              <br>
              <h2>Registrar &aacute;rea</h2>
              <form class="col m12 s12" name="formulario-areas" id="formulario-areas" method="post" action="{{ url('areas/registrar') }}" >
              {{csrf_field()}}
                <div class="row">
                  <div class="input-field col s11">
                    <input id="arName"  name="nombre" method="post" type="text"  class="validate" data-length="250" spellcheck="true" onchange="correccionNombre()"/>
                    <label for="arName">Nombre</label>
                    <p class="mensaje" id="mensaje-nombre">Ingrese un nombre v&aacute;lido</p>
                  </div>
                  <div class="col s1">
                    <i class="material-icons cancel" id="verificar-nombre">cancel</i>
                  </div>
                </div>

                <div class="row">
                  <div class="input-field col s11">
                    <textarea id="textarea1"  method="post" name="descripcion" class="materialize-textarea validate" spellcheck="true" onchange="correccionDescripcion()"></textarea>
                    <label for="textarea1">Descripci&oacute;n (opcional)</label>
                    <p class="mensaje" id="mensaje-descripcion">Ingrese una descripci&oacute;n v&aacute;lida</p>
                  </div>
                  <div class="col s1">
                    <i class="material-icons cancel" id="verificar-descripcion">cancel</i>
                  </div>
                </div>

                <div class="row">
                  <div class="card col s12">
                    <div class="card-content white-text">
                      <input type="checkbox"  method="post" class="filled-in" id="verificacionSubarea" name="esSubarea"/>
                      <label for="verificacionSubarea">&Eacute;sta es una sub&aacute;rea</label>
                    </div>
                    <div class="card-action" id="subarea" style="display:none;">
                      <div class="chips chips-autocomplete"></div>

                      <input id="id_area" type="number" method="post" name="area_id" style="display: none;"/>
                      <!--<input id="areaOrigin"  method="post" type="text"  name="originArea" class="validate">-->
                      <label for="areaOrigin">&Aacute;rea de origen</label>
                      <i class="material-icons cancel" id="verificar-subarea">cancel</i>
                      <p class="mensaje" id="mensaje-subarea">Ingrese un &aacute;rea v&aacute;lida</p>
                    </div>
                  </div>
                </div>
              </form>

              <center>
                <div class="row">
                  <div class="col l6 m6 s6">
                    <a id="enviar-area" class="waves-effect waves-blue btn">Registrar</a>
                    <!--<a class="waves-effect waves-blue btn" type="submit" id="enviar-areas" onsubmit="validateArea.js" name="addArea">A&ntilde;adir</a>-->
                  </div>
                  <div class="col l6 m6 s6">
                    <a class="waves-effect waves-blue btn" href="/gestorDatos">Cancelar</a>
                  </div>
                </div>
              </center>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script type="text/javascript" src="{{ asset('js/areas/registrar.js') }}"></script>
@stop
