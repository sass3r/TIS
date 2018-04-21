@extends('app')
@section('content')
	<div class="row"> 
              <div class="col s6 offset-s3">
              <br>
              <div class="card">
                <div class="card-content grey lighten-4 ">
                  <div class="container"> 
                    <br><br><br>
                    
                    
                    <form class="col s12" id="form-areas" method="post" action="{{ url('areas/registrar') }}" >

                    	<h5 col s1>Asignaci&oacute;n de tribunal</h5><br>

                    	{{csrf_field()}}
                      
	                    <div class="row">
	                        <div class="input-field col s12">
	                          <input id="idProy"  name="idProyecto" method="post" type="text" name="idProyecto" class="validate" data-length="100"/>
	                          <label for="idProy">Insertar ID del proyecto</label>
	                        </div>
	                    </div>
	                    <br>
	                </form>

                      <br>

                      <div class="row">
                        <div class="col s6">
                          <a class="waves-effect waves-red btn" type="submit" id="submit-idp" name="submit-idp" onsubmit="validateAsigTrib.js" href="/profPropuestos" method="post">Asignar</a>
                        </div>
                        <div class="col2 ">
                          <a class="waves-effect waves-red col5 btn" href="/">Cancelar</a>
                        </div>
                      </div>
                      <br>
                    
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div> 
@stop