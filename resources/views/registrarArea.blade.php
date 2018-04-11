@extends('app')
@section('content')
            <div class="row"> 
              <div class="col s6 offset-s3">
              <br>
              <div class="card">
                <div class="card-content grey lighten-4 ">
                  <div class="container"> 
                    <br><br>
                    <h4 col s1>Registrar &aacute;rea</h4>
                    
                    <form class="col s12" id="form-areas" method="post" action="{{ url('areas/registrar') }}" >

                      {{csrf_field()}}
                      
                      <div class="row">
                        <div class="input-field col s12">
                          <input id="arName"  name="nombre" method="post" type="text" name="areaName" class="validate" data-length="250"/>
                          <label for="arName">Nombre</label>
                        </div>
                      </div>
                      

                       <!--<div class="row">
                          <div class="col s12">
                            <div class="card col s12">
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
                      </div>-->
                      

                      <div class="row">
                        <div class="input-field col s12">
                          <textarea id="textarea1"  method="post" name="descripcion" class="materialize-textarea"></textarea>
                          <label for="textarea1">Descripci&oacute;n</label>
                        </div>
                      </div></form>

                      <br>

                      <div class="row">
                        <div class="col s8">
                          <a class="waves-effect waves-red btn-flat" type="submit" id="submit-areas" onsubmit="validateArea.js" name="addArea">A&ntilde;adir</a>
                        </div>
                        <div class="col s4">
                          <a class="waves-effect waves-red btn-flat" href="main.php"> Cancelar</a>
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

@stop
