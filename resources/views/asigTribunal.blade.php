@extends('app1')
@section('content')
	<div class="row">
    <div class="col l8 offset-l2 s12 m12">
      <form class="" id="form-areas" method="post" action="{{ url('areas/registrar') }}" >
        <br>
      	{{csrf_field()}}

        <div class="row">

          <h1>Asignaci&oacute;n de tribunal</h1>

          <div class="input-field col s10 m10">
            <i class="material-icons prefix">search</i>
            <input id="idProy"  name="idProyecto" method="post" type="text" name="idProyecto" class="validate" data-length="100"/>
            <label for="idProy">Inserte el nombre del proyecto o nombre del estudiante a buscar</label>
          </div>
          <div class="col s2 m2">
            <a class="waves-effect col5 btn" id="botonBuscar">Buscar</a>
          </div>
      
          <div class="col s12 m12">
            <div class="card horizontal grey lighten-5">
              <div class="card-stacked">
                <div class="card-content s12 m12">
                  <h2>Proyectos encontrados</h2>
                  <table class="highlight responsive-table" id="tablaProyectos">
                    <thead>
                      <tr>
                          <th>ID</th>
                          <th>Proyecto</th>
                          <th>Estudiante</th>
                          <th>Asignar</th>
                      </tr>
                    </thead>

                    <tbody id="tBody">

                    </tbody>
                  </table>
                </div>

                <div class="row">
                  <div class="col l12 s12 m12">
                    <ul class="pagination">
                      <li class="disabled"><a href="#!"><i class="material-icons">chevron_left</i></a></li>
                      <li class="active"><a href="#!">1</a></li>
                      <li class="waves-effect"><a href="#!">2</a></li>
                      <li class="waves-effect"><a href="#!">3</a></li>
                      <!--<li class="waves-effect"><a href="#!">4</a></li>
                      <li class="waves-effect"><a href="#!">5</a></li>-->
                      <li class="waves-effect"><a href="#!"><i class="material-icons">chevron_right</i></a></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
        
  <script type="text/javascript" src="{{ asset('js/tribunales/proyectos.js') }}"></script>
@stop
