@extends('app')
@section('content')
            <div class="row">
              <div class="col s6 offset-s3">
              <br>
              <div class="card">
                <div class="card-content">
                  <div class="container">
                    <br><br>
                    <h4>Asignar Area Profesional</h4>
                    <form class="form" id="form-asignar"  method="post" action="{{ url('profesionales/asignar-area') }}" enctype="multipart/form-data">

                      {{csrf_field()}}
		      <div class="row">
			<div class="col s12">
			  <div class="row">
			    <div class="input-field col s12">
			      <i class="material-icons prefix">textsms</i>
			      <input type="text" name="profesional" id="autocomplete-profesional" onKeyDown="queryProfesional()" class="autocomplete" autocomplete="off">
			      <label for="autocomplete-profesional">Profesional</label>
			      <input id="id_profesional" type="number" name="profesional_id" style="display: none;"/>
			    </div>
			  </div>
			</div>
		      </div>

		      <div class="row">
			<div class="col s12">
			  <div class="row">
			    <div class="input-field col s12">
			      <i class="material-icons prefix">textsms</i>
			      <input type="text" name="area" id="autocomplete-area" onKeyDown="queryArea()" class="autocomplete" autocomplete="off">
			      <label for="autocomplete-area">Area</label>
			      <input id="id_area" type="number" name="area_id" style="display: none;"/>
			    </div>
			  </div>
			</div>
		      </div>

                      <br>

                      <div class="row">
                        <div class="col s8">
                          <a id="submit" class="waves-effect waves-red btn-flat">Asignar</a>
                        </div>
                        <div class="col s4">
                          <a class="waves-effect waves-red btn-flat">Cancelar</a>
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
