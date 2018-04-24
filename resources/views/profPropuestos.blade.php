@extends('app')
@section('content')
	
	<div class="row">
    <div class="col l10 offset-l1 s12 m12">
      <br><br>
      
      {{csrf_field()}}
      <div class="container">
        <h5>Profesionales propuestos</h5>
        <div class="row">
          <div class="input-field col s12">
            <input type="text" name="profesional" id="autocomplete-profesional" onKeyDown="queryProfesional()" class="autocomplete" autocomplete="off">
            <label for="autocomplete-profesional">Buscar profesional</label>
            <input id="id_profesional" type="number" name="profesional_id" style="display: none;"/>
          </div>
        </div>
      </div>

      <div class="card l8">
        <div class="card-content">
          <div class="container">
            <form class="form" id="form-asignar"  method="post" action="{{ url('profesionales/asignar-area') }}" enctype="multipart/form-data">
        		  <div>
                <table class="highlight responsive-table">
                  <h5>Profesionales habilitados</h5>
                  <thead>
                    <tr>
                        <th>ID profesional</th>
                        <th>Nombre</th>
                        <th>N° Proyectos asignados</th>
                        <th>Asignar</th>
                    </tr>
                  </thead>

                  <tbody>
                    <tr>
                      <td>$idProf</td>
                      <td>$nombProf</td>
                      <td>$nAsig</td>
                      <td>
                        <p>
                          <center>
                            <input type="checkbox" class="filled-in" id="filled-in-box" checked="checked" />
                            <label for="filled-in-box"></label>
                          </center>
                        </p>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <br><br><br><br>

            <div class="row">
              <div class="col s6">
                <a class="waves-effect waves-red btn" type="submit" id="submit" href="/" method="post">Asignar</a>
              </div>
              <div class="col2">
                <a class="waves-effect waves-red  btn" href="/">Cancelar</a>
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