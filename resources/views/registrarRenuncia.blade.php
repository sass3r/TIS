@extends('app1')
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
    <div class="col l6 offset-l3 s12 m12"><br>
      <div class="card grey lighten-5">
        <div class="card-content">
          <div class="container"> 
            <br>
            <h5>Registrar renuncia</h5>
            <!--p>* Campos requeridos</p-->
              <div class="row">

                <form class="col m12 s12" name="form-prof" id="form-prof" method="post" autocomplete="on" action="{{ url('profesionales/renunciar') }}">
                  
                  {{csrf_field()}}
                  
                  <div class="row">
                    <div class="input-field col s12">
                      <input id="firstName" name="nomProf" method="post" type="text" class="validate" autocomplete="on" data-length="50" maxlength="50" spellcheck="true" onchange="validateProf()">
                      <label for="firstName">Proyecto *</label>
                      <p class="mensaje" id="msjInvalido">Ingrese un nombre v&aacute;lido</p>
                      <p class="mensaje" id="msjVacio">Este campo es obligatorio</p>
                    </div>
                    <div class="col s1">
                      <i class="material-icons cancel" id="verificar-proyecto">cancel</i> 
                    </div>
                  </div>
      
                  <div class="row">
                    <div class="input-field col s6">
                      <input id="patLastname" method="post" type="text" class="validate" name="apellido_paterno" autocomplete="on" data-length="25" maxlength="25" spellcheck="true" onchange="validarRenuncia()" >
                      <label for="patLastname">Profesional *</label>
                      <p class="mensaje" id="msjVacio">Este campo es obligatorio</p>
                    </div>
                    <div class="col s1">
                      <i class="material-icons cancel" id="verificar-profesional">cancel</i> 
                    </div>
                  </div>
              
                  <div class="row">
                    <div class="input-field col s10">
                      <textarea id="textarea1" class="materialize-textarea" name="perfil"></textarea>
                      <label for="textarea1">Motivo *</label>
                       <p class="mensaje" id="msjVacio">Este campo es obligatorio</p>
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
  </div>
  <!--<script type="text/javascript" src="{{ asset('js/profesionales/renunciar.js') }}"></script>-->

@stop
