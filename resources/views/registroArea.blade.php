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

            <div class="row"> 
              <div class="col l6 offset-l3 m12 s12">
              <br>
              <div class="card">
                <div class="card-content grey lighten-4">
                  <div class="container"> 
                    <br><br>
                    <h1 col s1>Registrar &aacute;rea</h1>

                    <form class="col s12" name="form-areas" id="form-areas" method="post" action="{{ url('areas/registrar') }}" >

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
                          <label for="textarea1">Descripci&oacute;n</label>
                          <p class="mensaje" id="mensaje-descripcion">Ingrese una descripci&oacute;n v&aacute;lida</p>
                        </div>
                        <div class="col s1">
                          <i class="material-icons cancel" id="verificar-descripcion">cancel</i> 
                        </div>
                      </div>

                       <div class="row">
                            <div class="card col s12">
                              <div class="card-content white-text">
                                  <input type="checkbox"  method="post" class="filled-in" id="filled-in-box" name="esSubarea"/>
                                  <label for="filled-in-box">&Eacute;sta es una sub&aacute;rea</label>
                              </div>
                              <div class="card-action" id="subarea" style="display:none;">
                                 <div class="chips chips-autocomplete"></div>

                                 <input id="id_area" type="number" method="post" name="area_id" style="display: none;"/>
                                 <!--<input id="areaOrigin"  method="post" type="text"  name="originArea" class="validate">--!>
                                 <label for="areaOrigin">&Aacute;rea de origen</label>   
                                 <i class="material-icons cancel" id="verificar-subarea">cancel</i> 
                                 <p class="mensaje" id="mensaje-subarea">Ingrese un area valida</p>
                              </div>
                            </div>
                        </div>
                     </form>

                      <br>

                      <div class="row">
                        <div class="col s8">

      <a id="submit-area" class="waves-effect waves-red btn">Aceptar</a>
                          <!--<a class="waves-effect waves-blue btn" type="submit" id="submit-areas" onsubmit="validateArea.js" name="addArea">A&ntilde;adir</a>--!>
                        </div>
                        <div class="col s4">

      <a class="waves-effect waves-blue btn" href="/">Cancelar</a>
                        </div>
                      </div>
                      <br>

                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div> 

    <script type="text/javascript" src="{{ asset('js/areas/registrar.js') }}"></script>
@stop
