@extends('app')
@section('content')
  <div class="row">
    <div class="col l6 offset-l3  s12 m12">
      <br>
      <div class="card">
        <div class="card-content">
          <div class="container">
          <br><br>
            <h5>Asignar &aacute;rea a profesional</h5>
            <form class="form" id="form-asignar"  method="post" action="{{ url('profesionales/asignar-area') }}" enctype="multipart/form-data">

              {{csrf_field()}}
		          <div class="row">
			          <div class="col s12">
          			  <div class="row">
  			            <div class="input-field col s12">
  			              <i class="material-icons prefix">search</i>
  			              <input type="text" name="profesional" id="autocomplete-profesional" onKeyDown="queryProfesional()" class="autocomplete" autocomplete="off">
  			              <label for="autocomplete-profesional">Buscar profesional</label>
  			              <input id="id_profesional" type="number" name="profesional_id" style="display: none;"/>
  			            </div>
  			          </div>
  			        </div>
  		        </div>

		          <div class="row">
  			        <div class="col s12">
  			          <div class="row">
  			            <div class="input-field col s12">
  			              <i class="material-icons prefix">search</i>
  			              <input type="text" name="area" id="autocomplete-area" onKeyDown="queryArea()" class="autocomplete" autocomplete="off">
  			              <label for="autocomplete-area">Buscar &aacute;rea</label>
  			              <input id="id_area" type="number" name="area_id" style="display: none;"/>
  			            </div>
  			          </div>
            		</div>
  		        </div>
              <br>   
              <br>
            </form>
          </div>
        </div>
              <div class="card-content grey lighten-4">
                <div class="row">
                  <div class="col s6 ">
                    <a class="waves-effect waves-red btn" type="submit" id="submit"  method="post" href="/gestorDatos" >Asignar</a>
                  </div>
                  <div class="col2 s6">
                    <a class="waves-effect waves-red btn-flat col2" href="/gestorDatos">Cancelar</a>
                  </div>
                </div>        
              </div> 
 

            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script type="text/javascript" src="{{ asset('js/profesionales/events.js') }}"></script>
@stop
