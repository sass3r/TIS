@extends('app')
@section('content')
  <div class="row"> 
    <div class="col l6 offset-l1">
      <br>
      <div class="card">
        <div class="card-content grey lighten-4 ">
          <div class="container"> 
            <br><br>
            <h5>Registrar &aacute;rea</h5>
              
            <form  id="form-areas" method="post" action="{{ url('areas/registrar') }}" >

              {{csrf_field()}}
                
              <div class="row">
                <div class="input-field col s12">
                  <input id="arName"  name="nombre" method="post" type="text" name="areaName" class="validate" data-length="250"/>
                  <label for="arName">Nombre *</label>
                </div>
              </div>

              <div class="row">
                <div class="col l12">
                  <div class="card">
                    <div class="card-content white-text">
                      <input type="checkbox"  method="post" class="filled-in" id="filled-in-box" name="esSubarea" checked="checked"/>
                      <label for="filled-in-box">&Eacute;sta es una sub&aacute;rea</label>
                    </div>
                
                    <div class="card-action">
                      <input id="areaOrigin"  method="post" type="text" name="originArea" class="validate">
                      <label for="areaOrigin">&Aacute;rea de origen</label>
                    </div>
                  </div>
                </div>
              </div>
                

              <div class="row">
                <div class="input-field col s12">
                  <textarea id="textarea1"  method="post" name="descripcion" class="materialize-textarea"></textarea>
                  <label for="textarea1">Descripci&oacute;n</label>
                  <p>* Campos requeridos</p> 
                </div>
              </div>
              

            </form>

            <br>

            <div class="row">
              <div class="col s6">
                <a class="waves-effect waves-red btn" type="submit" id="submit-areas" name="addArea" onsubmit="validateArea.js" href="/gestorDatos" method="post">Aceptar</a>
              </div>
  
              <div class="col2 ">
                <a class="waves-effect waves-red col5 btn" href="/gestorDatos">Cancelar</a>
              </div>
            </div>
            <br>

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

@stop
